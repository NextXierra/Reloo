<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CartService
{
    public const SESSION_KEY = 'reloo_guest_cart_id';

    /**
     * @return Collection<int, CartItem>
     */
    public function items(): Collection
    {
        return $this->scopedQuery()
            ->with(['product.category', 'product.media'])
            ->orderBy('id')
            ->get();
    }

    public function count(): int
    {
        return (int) $this->scopedQuery()->sum('quantity');
    }

    public function subtotal(): int
    {
        return (int) $this->items()->sum(
            fn (CartItem $item): int => ($item->product?->price ?? 0) * $item->quantity
        );
    }

    public function totalWeightGrams(): int
    {
        return (int) $this->items()->sum(
            fn (CartItem $item): int => ($item->product?->weight_grams ?? 0) * $item->quantity
        );
    }

    public function add(Product $product, int $qty = 1): CartItem
    {
        $qty = max(1, $qty);

        if (! $product->is_active) {
            throw new RuntimeException('Produk sedang tidak tersedia');
        }

        if ($product->stock < 1) {
            throw new RuntimeException('Stok produk sudah habis');
        }

        $owner = Auth::check()
            ? ['user_id' => Auth::id(), 'session_id' => null]
            : ['user_id' => null, 'session_id' => $this->guestCartId(create: true)];

        $attempt = function () use ($product, $qty, $owner): CartItem {
            return DB::transaction(function () use ($product, $qty, $owner): CartItem {
                $lockedProduct = Product::query()->whereKey($product->id)->lockForUpdate()->first();
                if (! $lockedProduct || ! $lockedProduct->is_active) {
                    throw new RuntimeException('Produk sedang tidak tersedia');
                }

                if ($lockedProduct->stock < 1) {
                    throw new RuntimeException('Stok produk sudah habis');
                }

                $existing = $this->scopedQuery()
                    ->where('product_id', $lockedProduct->id)
                    ->lockForUpdate()
                    ->first();

                $targetQty = ($existing?->quantity ?? 0) + $qty;

                if ($targetQty > $lockedProduct->stock) {
                    throw new RuntimeException("Stok tersedia hanya {$lockedProduct->stock} unit");
                }

                if ($existing) {
                    $existing->update(['quantity' => $targetQty]);

                    return $existing->fresh('product');
                }

                return CartItem::create([
                    ...$owner,
                    'product_id' => $lockedProduct->id,
                    'quantity' => $targetQty,
                ]);
            });
        };

        try {
            return $attempt();
        } catch (QueryException $e) {
            if ($this->isUniqueConstraintViolation($e)) {
                return $attempt();
            }

            throw $e;
        }
    }

    public function updateQuantity(int $cartItemId, int $qty): void
    {
        $item = $this->scopedQuery()->whereKey($cartItemId)->first();
        if (! $item) {
            return;
        }

        if ($qty <= 0) {
            $item->delete();

            return;
        }

        DB::transaction(function () use ($item, $qty): void {
            $lockedProduct = Product::query()->whereKey($item->product_id)->lockForUpdate()->first();

            if (! $lockedProduct || ! $lockedProduct->is_active) {
                throw new RuntimeException('Produk sedang tidak tersedia');
            }

            if ($lockedProduct->stock < 1) {
                throw new RuntimeException('Stok produk sudah habis');
            }

            if ($qty > $lockedProduct->stock) {
                throw new RuntimeException("Stok tersedia hanya {$lockedProduct->stock} unit");
            }

            $item->update(['quantity' => $qty]);
        });
    }

    public function remove(int $cartItemId): void
    {
        $this->scopedQuery()->whereKey($cartItemId)->delete();
    }

    public function clear(): void
    {
        $this->scopedQuery()->delete();
    }

    public function issueCount(): int
    {
        return (int) $this->scopedQuery()
            ->whereDoesntHave('product', function (Builder $query): void {
                $query->where('is_active', true)
                    ->where('products.stock', '>', 0)
                    ->whereColumn('products.stock', '>=', 'cart_items.quantity');
            })
            ->count();
    }

    public function removeUnavailableItems(): int
    {
        $removed = 0;

        foreach ($this->items() as $item) {
            if ($item->isUnavailable()) {
                $item->delete();
                $removed++;
            }
        }

        return $removed;
    }

    public function adjustQuantityToStock(int $cartItemId): void
    {
        $item = $this->scopedQuery()->with('product')->whereKey($cartItemId)->first();
        if (! $item) {
            return;
        }

        $product = $item->product;
        if (! $product || ! $product->is_active || $product->stock < 1) {
            $item->delete();

            return;
        }

        $item->update([
            'quantity' => min($item->quantity, $product->stock),
        ]);
    }

    public function syncQuantitiesToAvailableStock(): int
    {
        $adjusted = 0;

        foreach ($this->items() as $item) {
            if ($item->availabilityStatus() === CartItem::STATUS_INSUFFICIENT_STOCK && $item->product) {
                $item->update(['quantity' => $item->product->stock]);
                $adjusted++;
            }
        }

        return $adjusted;
    }

    public function mergeGuestCartToUser(User $user, ?string $guestCartId = null): void
    {
        $guestId = $guestCartId ?? session(self::SESSION_KEY);
        if (! $guestId) {
            return;
        }

        $guestItems = CartItem::query()
            ->whereNull('user_id')
            ->where('session_id', $guestId)
            ->with('product')
            ->get();

        foreach ($guestItems as $guestItem) {
            $product = $guestItem->product;
            if (! $product) {
                $guestItem->delete();

                continue;
            }

            $userItem = CartItem::query()
                ->where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->first();

            if (! $product->is_active || $product->stock < 1) {
                if ($userItem) {
                    $guestItem->delete();
                } else {
                    $guestItem->update([
                        'user_id' => $user->id,
                        'session_id' => null,
                    ]);
                }

                continue;
            }

            $mergedQty = min($product->stock, ($userItem?->quantity ?? 0) + $guestItem->quantity);

            if ($userItem) {
                $userItem->update(['quantity' => $mergedQty]);
                $guestItem->delete();
            } else {
                $guestItem->update([
                    'user_id' => $user->id,
                    'session_id' => null,
                    'quantity' => $mergedQty,
                ]);
            }
        }

        if ($guestCartId === null && app()->bound('session')) {
            session()->forget(self::SESSION_KEY);
        }
    }

    private function scopedQuery(): Builder
    {
        if (Auth::check()) {
            return CartItem::query()->where('user_id', Auth::id());
        }

        $guestId = $this->guestCartId();

        return $guestId
            ? CartItem::query()->whereNull('user_id')->where('session_id', $guestId)
            : CartItem::query()->whereRaw('1 = 0');
    }

    private function guestCartId(bool $create = false): ?string
    {
        if (! app()->bound('session')) {
            return null;
        }

        $id = session(self::SESSION_KEY);

        if (! $id && $create) {
            $id = (string) Str::uuid();
            session([self::SESSION_KEY => $id]);
        }

        return $id;
    }

    private function isUniqueConstraintViolation(QueryException $e): bool
    {
        $sqlState = (string) ($e->errorInfo[0] ?? $e->getCode());

        return in_array($sqlState, ['23000', '23505'], true);
    }
}
