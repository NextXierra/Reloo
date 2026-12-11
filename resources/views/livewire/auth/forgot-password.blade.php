<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] #[Title('Lupa Kata Sandi')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', 'Tautan atur ulang kata sandi akan dikirim jika akun email terdaftar.');
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex flex-col items-center gap-2 text-center">
        <div class="pb-2 select-none">
            <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto object-contain" />
        </div>
        <h1 class="font-serif text-[28px] leading-[32px] tracking-[-0.4px] text-[#1F1B16]">
            Lupa kata sandi
        </h1>
        <p class="text-[13px] leading-[20px] text-[#7B7266]">
            Masukkan alamat email Anda untuk menerima tautan atur ulang kata sandi
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-4">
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

        <button type="submit" class="u-btn u-btn-warm-primary h-11 w-full text-[14px]">
            Kirim tautan reset kata sandi
        </button>
    </form>

    <div class="flex items-center justify-center gap-1.5 text-[13px] leading-[20px]">
        <span class="text-[#7B7266]">Sudah ingat kata sandi?</span>
        <a href="{{ route('login') }}" wire:navigate class="font-medium text-[#5B21E6] underline hover:text-[#4C1AC4] u-transition">
            Kembali masuk
        </a>
    </div>
</div>
