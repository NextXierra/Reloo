<div class="flex flex-col gap-8 md:flex-row md:items-start">
    <nav class="w-full md:w-[220px] shrink-0 flex flex-row flex-wrap md:flex-col gap-1.5" aria-label="Navigasi pengaturan">
        <a
            href="{{ route('settings.profile') }}"
            wire:navigate
            @class([
                'u-transition inline-flex min-h-[42px] items-center rounded-[8px] px-3.5 text-[13px] font-medium',
                'bg-[#EFE9DF] text-[#1F1B16]' => request()->routeIs('settings.profile'),
                'text-[#5E554A] hover:bg-[#EFE9DF]/60 hover:text-[#1F1B16]' => ! request()->routeIs('settings.profile'),
            ])
        >
            Profil
        </a>
        <a
            href="{{ route('settings.password') }}"
            wire:navigate
            @class([
                'u-transition inline-flex min-h-[42px] items-center rounded-[8px] px-3.5 text-[13px] font-medium',
                'bg-[#EFE9DF] text-[#1F1B16]' => request()->routeIs('settings.password'),
                'text-[#5E554A] hover:bg-[#EFE9DF]/60 hover:text-[#1F1B16]' => ! request()->routeIs('settings.password'),
            ])
        >
            Kata sandi
        </a>
        <a
            href="{{ route('settings.appearance') }}"
            wire:navigate
            @class([
                'u-transition inline-flex min-h-[42px] items-center rounded-[8px] px-3.5 text-[13px] font-medium',
                'bg-[#EFE9DF] text-[#1F1B16]' => request()->routeIs('settings.appearance'),
                'text-[#5E554A] hover:bg-[#EFE9DF]/60 hover:text-[#1F1B16]' => ! request()->routeIs('settings.appearance'),
            ])
        >
            Tampilan
        </a>
        <a
            href="{{ route('settings.addresses') }}"
            wire:navigate
            @class([
                'u-transition inline-flex min-h-[42px] items-center rounded-[8px] px-3.5 text-[13px] font-medium',
                'bg-[#EFE9DF] text-[#1F1B16]' => request()->routeIs('settings.addresses'),
                'text-[#5E554A] hover:bg-[#EFE9DF]/60 hover:text-[#1F1B16]' => ! request()->routeIs('settings.addresses'),
            ])
        >
            Alamat
        </a>
    </nav>

    <div class="flex-1 min-w-0 u-card-warm p-6">
        <div class="border-b border-[#E6E0D6] pb-4 mb-5">
            <h2 class="font-serif text-[24px] leading-[30px] text-[#1F1B16]">{{ $heading ?? '' }}</h2>
            @if(! empty($subheading))
                <p class="mt-1 text-[13px] text-[#5E554A]">{{ $subheading }}</p>
            @endif
        </div>

        <div class="w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
