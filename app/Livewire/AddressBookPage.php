<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Unified customer profile & address book management page (1:1 to Reloo v1 Profil dan alamat).
 */
#[Layout('layouts.store')]
#[Title('Profil dan Alamat')]
class AddressBookPage extends Component
{
    public string $profileName = '';

    public string $profilePhone = '';

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPasswordConfirmation = '';

    public ?string $profileFeedback = null;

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

    public function mount(): void
    {
        $user = Auth::user();
        $this->profileName = $user->name;
        $this->profilePhone = (string) ($user->phone ?? '');
    }

    public function updateProfile(): void
    {
        $this->profileFeedback = null;

        $rules = [
            'profileName' => ['required', 'string', 'max:255'],
            'profilePhone' => ['nullable', 'string', 'max:30'],
        ];

        $changingPassword = trim($this->newPassword) !== '' || trim($this->currentPassword) !== '';
        if ($changingPassword) {
            $rules['currentPassword'] = ['required', 'current_password'];
            $rules['newPassword'] = ['required', 'string', Password::defaults(), 'same:newPasswordConfirmation'];
        }

        $validated = $this->validate($rules, [], [
            'profileName' => 'Nama lengkap',
            'profilePhone' => 'Nomor WhatsApp',
            'currentPassword' => 'Kata sandi saat ini',
            'newPassword' => 'Kata sandi baru',
            'newPasswordConfirmation' => 'Ulangi kata sandi baru',
        ]);

        $user = Auth::user();
        $payload = [
            'name' => $validated['profileName'],
            'phone' => trim((string) ($validated['profilePhone'] ?? '')) !== '' ? $validated['profilePhone'] : null,
        ];

        if ($changingPassword) {
            $payload['password'] = Hash::make($validated['newPassword']);
        }

        $user->update($payload);

        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
        $this->profileFeedback = 'Profil berhasil diperbarui';
    }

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
        $this->districtName = (string) $address->district_name;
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
            'districtName' => ['nullable', 'string', 'max:100'],
            'cityName' => ['required', 'string', 'max:100'],
            'provinceName' => ['required', 'string', 'max:100'],
            'postalCode' => ['required', 'string', 'max:12'],
            'isDefault' => ['boolean'],
        ], [], [
            'recipientName' => 'Nama penerima',
            'phoneNumber' => 'Nomor telepon penerima',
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
                'district_name' => (string) ($validated['districtName'] ?? ''),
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
        $user = Auth::user();
        $addresses = $user->addresses()
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();

        return view('livewire.address-book-page', [
            'user' => $user,
            'addresses' => $addresses,
        ]);
    }
}
