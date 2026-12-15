<?php

namespace App\Livewire;

use App\Contracts\PaymentGateway;
use App\Contracts\ShippingProvider;
use App\Models\CartItem;
use App\Models\UserAddress;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use RuntimeException;

/**
 * Authenticated checkout page for address, shipping service, payment method, and order submission.
 */
#[Layout('layouts.store')]
#[Title('Checkout')]
class CheckoutPage extends Component
{
    public ?int $selectedAddressId = null;

    public string $selectedShippingKey = '';

    public string $paymentMethod = 'qris';

    public string $customerNote = '';

    public bool $showAddressForm = false;

    public string $recipientName = '';

    public string $phoneNumber = '';

    public string $addressLine = '';

    public string $districtName = '';

    public string $cityName = '';

    public string $provinceName = '';

    public string $postalCode = '';

    public ?string $errorMessage = null;

    public function mount(CartService $cart, PaymentGateway $paymentGateway): void
    {
        if ($cart->count() === 0) {
            $this->redirectRoute('cart', navigate: true);

            return;
        }

        $addresses = Auth::user()->addresses()
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get();

        if ($addresses->isNotEmpty()) {
            $this->selectedAddressId = $addresses->first()->id;
        } else {
            $this->showAddressForm = true;
            $this->recipientName = Auth::user()->name;
            $this->phoneNumber = (string) (Auth::user()->phone ?? '');
        }

        $methods = array_keys($paymentGateway->supportedMethods());
        if ($methods !== []) {
            $this->paymentMethod = $methods[0];
        }
    }

    public function selectAddress(int $addressId): void
    {
        $exists = Auth::user()->addresses()->whereKey($addressId)->exists();
        if ($exists) {
            $this->selectedAddressId = $addressId;
            $this->selectedShippingKey = '';
            $this->showAddressForm = false;
            $this->errorMessage = null;
        }
    }

    public function openAddressForm(): void
    {
        $this->showAddressForm = true;
        if ($this->recipientName === '') {
            $this->recipientName = Auth::user()->name;
        }
        if ($this->phoneNumber === '') {
            $this->phoneNumber = (string) (Auth::user()->phone ?? '');
        }
    }

    public function saveInlineAddress(): void
    {
        $validated = $this->validate([
            'recipientName' => ['required', 'string', 'max:120'],
            'phoneNumber' => ['required', 'string', 'max:30'],
            'addressLine' => ['required', 'string', 'max:255'],
            'districtName' => ['nullable', 'string', 'max:100'],
            'cityName' => ['required', 'string', 'max:100'],
            'provinceName' => ['required', 'string', 'max:100'],
            'postalCode' => ['required', 'string', 'max:12'],
        ], [], [
            'recipientName' => 'Nama penerima',
            'phoneNumber' => 'Nomor telepon',
            'addressLine' => 'Alamat lengkap',
            'districtName' => 'Kecamatan',
            'cityName' => 'Kota atau kabupaten',
            'provinceName' => 'Provinsi',
            'postalCode' => 'Kode pos',
        ]);

        $user = Auth::user();
        $address = DB::transaction(function () use ($user, $validated): UserAddress {
            $hasDefault = $user->addresses()->where('is_default', true)->exists();

            return $user->addresses()->create([
                'recipient_name' => $validated['recipientName'],
                'phone_number' => $validated['phoneNumber'],
                'address_line' => $validated['addressLine'],
                'district_name' => (string) ($validated['districtName'] ?? ''),
                'city_name' => $validated['cityName'],
                'province_name' => $validated['provinceName'],
                'postal_code' => $validated['postalCode'],
                'is_default' => ! $hasDefault,
            ]);
        });

        $this->selectedAddressId = $address->id;
        $this->selectedShippingKey = '';
        $this->showAddressForm = false;
        $this->reset(['recipientName', 'phoneNumber', 'addressLine', 'districtName', 'cityName', 'provinceName', 'postalCode']);
        $this->errorMessage = null;
    }

    public function removeUnavailableItems(CartService $cart): void
    {
        $this->errorMessage = null;
        $cart->removeUnavailableItems();
        $this->dispatch('cart-updated');

        if ($cart->count() === 0) {
            $this->redirectRoute('cart', navigate: true);
        }
    }

    public function syncStockQuantities(CartService $cart): void
    {
        $this->errorMessage = null;
        $cart->syncQuantitiesToAvailableStock();
        $this->dispatch('cart-updated');
    }

    public function placeOrder(
        CartService $cart,
        ShippingProvider $shippingProvider,
        PaymentGateway $paymentGateway,
        CheckoutService $checkoutService
    ): void {
        $this->errorMessage = null;

        if ($cart->count() === 0) {
            $this->redirectRoute('cart', navigate: true);

            return;
        }

        $address = Auth::user()->addresses()->whereKey($this->selectedAddressId)->first();
        if (! $address) {
            $this->errorMessage = 'Pilih atau simpan alamat pengiriman terlebih dahulu';

            return;
        }

        $rates = $this->resolveShippingRates(
            $shippingProvider,
            $cart->totalWeightGrams(),
            $address->city_name,
            $address->postal_code,
            $address->district_name
        );
        $selectedRate = $this->selectedShippingKey !== ''
            ? collect($rates)->firstWhere('key', $this->selectedShippingKey)
            : ($rates[0] ?? null);

        if (! $selectedRate) {
            $this->errorMessage = $this->selectedShippingKey !== ''
                ? 'Layanan pengiriman yang dipilih tidak lagi tersedia, silakan pilih ulang'
                : 'Pilih layanan pengiriman yang tersedia';

            return;
        }

        $supportedMethods = array_keys($paymentGateway->supportedMethods());
        if (! in_array($this->paymentMethod, $supportedMethods, true)) {
            $this->errorMessage = 'Pilih metode pembayaran yang valid';

            return;
        }

        try {
            $order = $checkoutService->placeOrder(
                Auth::user(),
                $address,
                [
                    'courier_code' => $selectedRate['courier_code'],
                    'courier_service' => $selectedRate['courier_service'],
                    'cost' => (int) $selectedRate['cost'],
                ],
                $this->paymentMethod,
                trim($this->customerNote) !== '' ? trim($this->customerNote) : null,
            );

            $this->dispatch('cart-updated');
            $this->redirectRoute('payment.show', $order, navigate: true);
        } catch (RuntimeException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    /**
     * @return list<array{key: string, courier_code: string, courier_service: string, label: string, cost: int, etd: string, formatted_cost: string}>
     */
    private function resolveShippingRates(
        ShippingProvider $shippingProvider,
        int $weightGrams,
        string $cityName,
        ?string $postalCode = null,
        ?string $districtName = null
    ): array {
        return array_map(
            fn (array $rate): array => [
                ...$rate,
                'key' => $rate['courier_code'].':'.$rate['courier_service'],
            ],
            $shippingProvider->getRates($weightGrams, $cityName, $postalCode, $districtName)
        );
    }

    public function render(CartService $cart, ShippingProvider $shippingProvider, PaymentGateway $paymentGateway)
    {
        $items = $cart->items();
        $unavailableItems = $items->filter(fn (CartItem $item): bool => $item->isUnavailable());
        $insufficientItems = $items->filter(
            fn (CartItem $item): bool => $item->availabilityStatus() === CartItem::STATUS_INSUFFICIENT_STOCK
        );
        $hasStockIssues = $unavailableItems->isNotEmpty() || $insufficientItems->isNotEmpty();

        $addresses = Auth::user()->addresses()
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get();

        $selectedAddress = $addresses->firstWhere('id', $this->selectedAddressId) ?? $addresses->first();
        if ($selectedAddress && $this->selectedAddressId !== $selectedAddress->id) {
            $this->selectedAddressId = $selectedAddress->id;
        }

        $totalWeightGrams = (int) $items->sum(
            fn ($item): int => ($item->product?->weight_grams ?? 0) * $item->quantity
        );
        $subtotal = (int) $items->sum(
            fn ($item): int => ($item->product?->price ?? 0) * $item->quantity
        );

        $rates = $this->resolveShippingRates(
            $shippingProvider,
            $totalWeightGrams,
            $selectedAddress?->city_name ?? 'Jakarta Selatan',
            $selectedAddress?->postal_code,
            $selectedAddress?->district_name
        );

        $availableKeys = array_column($rates, 'key');
        if (($this->selectedShippingKey === '' || ! in_array($this->selectedShippingKey, $availableKeys, true)) && $rates !== []) {
            $this->selectedShippingKey = $rates[0]['key'];
        }

        $activeRate = collect($rates)->firstWhere('key', $this->selectedShippingKey) ?? ($rates[0] ?? null);
        $shippingCost = (int) ($activeRate['cost'] ?? 0);

        return view('livewire.checkout-page', [
            'items' => $items,
            'unavailableItems' => $unavailableItems,
            'insufficientItems' => $insufficientItems,
            'hasStockIssues' => $hasStockIssues,
            'addresses' => $addresses,
            'rates' => $rates,
            'paymentMethods' => $paymentGateway->supportedMethods(),
            'subtotal' => $subtotal,
            'shippingCost' => $shippingCost,
            'totalAmount' => $subtotal + $shippingCost,
            'totalWeightGrams' => $totalWeightGrams,
        ]);
    }
}
