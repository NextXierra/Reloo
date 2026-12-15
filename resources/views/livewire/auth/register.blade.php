<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Spatie\Permission\Models\Role;

new #[Layout('components.layouts.auth')] #[Title('Buat Akun Reloo')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau masuk ke akun Anda.',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        if (($validated['phone'] ?? '') === '') {
            unset($validated['phone']);
        }

        event(new Registered(($user = User::create($validated))));

        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
        $user->assignRole('customer');

        Auth::login($user);

        $this->redirect(route('home', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col items-center gap-2 text-center">
        <div class="pb-2 select-none">
            <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto object-contain" />
        </div>
        <h1 class="font-serif text-[28px] leading-[32px] tracking-[-0.4px] text-[#1F1B16]">
            Buat akun Reloo
        </h1>
        <p class="text-[13px] leading-[20px] text-[#7B7266]">
            Simpan alamat pengiriman dan pantau pesanan Anda
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-4">
        <div>
            <label for="name" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                Nama lengkap
            </label>
            <input
                type="text"
                id="name"
                wire:model="name"
                name="name"
                required
                autofocus
                autocomplete="name"
                placeholder="Budi Santoso"
                class="w-full h-11 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('name') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
            />
            @error('name')
                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                Alamat email
            </label>
            <input
                type="email"
                id="email"
                wire:model="email"
                name="email"
                required
                autocomplete="email"
                placeholder="nama@domain.com"
                class="w-full h-11 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('email') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
            />
            @error('email')
                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                Nomor WhatsApp (opsional)
            </label>
            <input
                type="tel"
                id="phone"
                wire:model="phone"
                name="phone"
                autocomplete="tel"
                placeholder="08123456789"
                class="w-full h-11 px-3 bg-[#EFE9DF] border rounded-[8px] font-mono text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('phone') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
            />
            @error('phone')
                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                Kata sandi (minimal 8 karakter)
            </label>
            <div x-data="{ show: false }" class="relative">
                <input
                    type="password"
                    :type="show ? 'text' : 'password'"
                    data-password-input
                    id="password"
                    wire:model="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                    class="w-full h-11 pl-3 pr-10 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('password') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                />
                <button
                    type="button"
                    @click="show = !show"
                    :aria-label="show ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                    :aria-pressed="show.toString()"
                    class="absolute inset-y-0 right-0 flex items-center justify-center w-10 text-[#7B7266] hover:text-[#1F1B16] focus:outline-none focus-visible:text-[#5B21E6] cursor-pointer u-transition"
                >
                    <span x-show="!show" class="flex items-center">
                        <x-unslop-icon name="eye" :size="16" />
                    </span>
                    <span x-show="show" x-cloak style="display: none;" class="flex items-center">
                        <x-unslop-icon name="eye_off" :size="16" />
                    </span>
                </button>
            </div>
            @error('password')
                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                Konfirmasi kata sandi
            </label>
            <div x-data="{ show: false }" class="relative">
                <input
                    type="password"
                    :type="show ? 'text' : 'password'"
                    data-password-input
                    id="password_confirmation"
                    wire:model="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                    class="w-full h-11 pl-3 pr-10 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition"
                />
                <button
                    type="button"
                    @click="show = !show"
                    :aria-label="show ? 'Sembunyikan konfirmasi kata sandi' : 'Lihat konfirmasi kata sandi'"
                    :aria-pressed="show.toString()"
                    class="absolute inset-y-0 right-0 flex items-center justify-center w-10 text-[#7B7266] hover:text-[#1F1B16] focus:outline-none focus-visible:text-[#5B21E6] cursor-pointer u-transition"
                >
                    <span x-show="!show" class="flex items-center">
                        <x-unslop-icon name="eye" :size="16" />
                    </span>
                    <span x-show="show" x-cloak style="display: none;" class="flex items-center">
                        <x-unslop-icon name="eye_off" :size="16" />
                    </span>
                </button>
            </div>
        </div>

        <button type="submit" class="u-btn u-btn-warm-primary h-11 w-full text-[14px]">
            Buat akun
        </button>
    </form>

    <div class="flex items-center justify-center gap-1.5 text-[13px] leading-[20px]">
        <span class="text-[#7B7266]">Sudah punya akun?</span>
        <a href="{{ route('login') }}" wire:navigate class="font-medium text-[#5B21E6] underline hover:text-[#4C1AC4] u-transition">
            Masuk
        </a>
    </div>
</div>
