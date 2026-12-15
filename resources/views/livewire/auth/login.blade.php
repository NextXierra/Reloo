<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] #[Title('Masuk ke Reloo')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed', locale: 'id'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $default = Auth::user()->hasRole('admin') ? '/admin' : route('home', absolute: false);

        $this->redirectIntended(default: $default, navigate: false);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ], locale: 'id'),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col items-center gap-2 text-center">
        <div class="pb-2 select-none">
            <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto object-contain" />
        </div>
        <h1 class="font-serif text-[28px] leading-[32px] tracking-[-0.4px] text-[#1F1B16]">
            Masuk ke Reloo
        </h1>
        <p class="text-[13px] leading-[20px] text-[#7B7266]">
            Akses riwayat pesanan, keranjang, dan buku alamat Anda
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="login" class="flex flex-col gap-4">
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
                autofocus
                autocomplete="email"
                placeholder="nama@domain.com"
                class="w-full h-11 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('email') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
            />
            @error('email')
                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-[12px] leading-[16px] font-medium text-[#5E554A]">
                    Kata sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" wire:navigate class="text-[11px] leading-[16px] text-[#5B21E6] hover:underline">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div x-data="{ show: false }" class="relative">
                <input
                    type="password"
                    :type="show ? 'text' : 'password'"
                    data-password-input
                    id="password"
                    wire:model="password"
                    name="password"
                    required
                    autocomplete="current-password"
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

        <label class="inline-flex items-center gap-2 cursor-pointer text-[13px] leading-[20px] text-[#5E554A]">
            <input type="checkbox" wire:model="remember" name="remember" class="w-4 h-4 rounded-[4px] border border-[#D5CEC2] accent-[#5B21E6]" />
            <span>Ingat sesi saya</span>
        </label>

        <button type="submit" class="u-btn u-btn-warm-primary h-11 w-full text-[14px]">
            Masuk
        </button>
    </form>

    <div class="flex items-center justify-center gap-1.5 text-[13px] leading-[20px]">
        <span class="text-[#7B7266]">Belum punya akun?</span>
        <a href="{{ route('register') }}" wire:navigate class="font-medium text-[#5B21E6] underline hover:text-[#4C1AC4] u-transition">
            Daftar
        </a>
    </div>
</div>
