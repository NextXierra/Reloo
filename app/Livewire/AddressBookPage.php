<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Customer address book CRUD and default address management.
 */
#[Layout('layouts.store')]
#[Title('Buku Alamat')]
class AddressBookPage extends Component
{
    public ?int $editingId = null;

    public bool $showForm = false;

    public string $recipientName = '';

    public string $phoneNumber = '';

    public string $addressLine = '';

    public string $districtName = '';

    public string $cityName = '';

    public string $provinceName = '';

    public string $postalCode = '';

    public bool $isDefault = false;

    public ?string $feedback = null;

    public function openCreateForm(): void
    {
        $this->resetForm();
        $this->recipientName = Auth::user()->name;
        $this->phoneNumber = (string) (Auth::user()->phone ?? '');
        $this->isDefault = Auth::user()->addresses()->count() === 0;
        $this->showForm = true;
        $this->feedback = null;
    }

    public function editAddress(int $addressId): void
    {
        $address = Auth::user()->addresses()->whereKey($addressId)->firstOrFail();

        $this->editingId = $address->id;
        $this->recipientName = $address->recipient_name;
        $this->phoneNumber = $address->phone_number;
        $this->addressLine = $address->address_line;
        $this->districtName = $address->district_name;
        $this->cityName = $address->city_name;
        $this->provinceName = $address->province_name;
        $this->postalCode = $address->postal_code;
        $this->isDefault = $address->is_default;
        $this->showForm = true;
        $this->feedback = null;
    }

    public function cancelForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    public function saveAddress(): void
    {
        $validated = $this->validate([
            'recipientName' => ['required', 'string', 'max:120'],
            'phoneNumber' => ['required', 'string', 'max:30'],
            'addressLine' => ['required', 'string', 'max:255'],
            'districtName' => ['required', 'string', 'max:100'],
            'cityName' => ['required', 'string', 'max:100'],
            'provinceName' => ['required', 'string', 'max:100'],
            'postalCode' => ['required', 'string', 'max:12'],
            'isDefault' => ['boolean'],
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

        DB::transaction(function () use ($user, $validated): void {
            $shouldDefault = $validated['isDefault'] || ! $user->addresses()->where('is_default', true)->exists();

            if ($shouldDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $payload = [
                'recipient_name' => $validated['recipientName'],
                'phone_number' => $validated['phoneNumber'],
                'address_line' => $validated['addressLine'],
                'district_name' => $validated['districtName'],
                'city_name' => $validated['cityName'],
                'province_name' => $validated['provinceName'],
                'postal_code' => $validated['postalCode'],
                'is_default' => $shouldDefault,
            ];

            if ($this->editingId) {
                $address = $user->addresses()->whereKey($this->editingId)->firstOrFail();
                $address->update($payload);
            } else {
                $user->addresses()->create($payload);
            }
        });

        $this->feedback = $this->editingId ? 'Alamat berhasil diperbarui' : 'Alamat baru berhasil disimpan';
        $this->resetForm();
        $this->showForm = false;
    }

    public function setDefault(int $addressId): void
    {
        $user = Auth::user();

        DB::transaction(function () use ($user, $addressId): void {
            $target = $user->addresses()->whereKey($addressId)->firstOrFail();
            $user->addresses()->update(['is_default' => false]);
            $target->update(['is_default' => true]);
        });

        $this->feedback = 'Alamat utama berhasil diperbarui';
    }

    public function deleteAddress(int $addressId): void
    {
        $user = Auth::user();

        DB::transaction(function () use ($user, $addressId): void {
            $target = $user->addresses()->whereKey($addressId)->firstOrFail();
            $wasDefault = $target->is_default;
            $target->delete();

            if ($wasDefault) {
                $fallback = $user->addresses()->latest('id')->first();
                $fallback?->update(['is_default' => true]);
            }
        });

        if ($this->editingId === $addressId) {
            $this->cancelForm();
        }

        $this->feedback = 'Alamat berhasil dihapus';
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId',
            'recipientName',
            'phoneNumber',
            'addressLine',
            'districtName',
            'cityName',
            'provinceName',
            'postalCode',
            'isDefault',
        ]);
        $this->resetValidation();
    }

    public function render()
    {
        $addresses = Auth::user()->addresses()
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();

        return view('livewire.address-book-page', [
            'addresses' => $addresses,
        ]);
    }
}
