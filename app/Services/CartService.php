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

        if (! $product->is_active || $product->stock < 1) {
            throw new RuntimeException('Produk sedang tidak tersedia');
        }

        $owner = Auth::check()
            ? ['user_id' => Auth::id(), 'session_id' => null]
            : ['user_id' => null, 'session_id' => $this->guestCartId(create: true)];

        $attempt = function () use ($product, $qty, $owner): CartItem {
            return DB::transaction(function () use ($product, $qty, $owner): CartItem {
                $lockedProduct = Product::query()->whereKey($product->id)->lockForUpdate()->first();
                if (! $lockedProduct || ! $lockedProduct->is_active || $lockedProduct->stock < 1) {
                    throw new RuntimeException('Produk sedang tidak tersedia');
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
        $item = $this->scopedQuery()->with('product')->whereKey($cartItemId)->first();
        if (! $item) {
            return;
        }

        if ($qty <= 0) {
            $item->delete();

            return;
        }

        if (! $item->product || ! $item->product->is_active) {
            throw new RuntimeException('Produk sedang tidak tersedia');
        }

        if ($qty > $item->product->stock) {
            throw new RuntimeException("Stok tersedia hanya {$item->product->stock} unit");
        }

        $item->update(['quantity' => $qty]);
    }

    public function remove(int $cartItemId): void
    {
        $this->scopedQuery()->whereKey($cartItemId)->delete();
    }

    public function clear(): void
    {
        $this->scopedQuery()->delete();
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
            if (! $product || ! $product->is_active || $product->stock < 1) {
                $guestItem->delete();

                continue;
            }

            $userItem = CartItem::query()
                ->where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->first();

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
