@component('layouts.store', ['title' => 'Halaman Tidak Ditemukan'])
    <div class="max-w-[640px] mx-auto px-4 sm:px-8 py-24">
        <div class="u-card-warm p-10 text-center space-y-5">
            <span class="inline-flex items-center px-3 py-1 rounded-[6px] bg-[#EFE9DF] border border-[#E6E0D6] font-mono text-[12px] font-medium text-[#7B7266] tabular-nums">
                404
            </span>
            <h1 class="font-serif text-[32px] leading-[36px] tracking-[-0.5px] text-[#1F1B16]">
                Halaman tidak ditemukan
            </h1>
            <p class="text-[14px] leading-[22px] text-[#5E554A]">
                Tautan yang Anda buka mungkin telah dipindahkan, kedaluwarsa, atau produk sudah tidak tersedia di etalase.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('home') }}" class="u-btn u-btn-warm-primary h-10 px-5 text-[13px]">
                    Kembali ke beranda
                </a>
                <a href="{{ route('catalog') }}" class="u-btn u-btn-warm-secondary h-10 px-5 text-[13px]">
                    Jelajahi katalog
                </a>
            </div>
        </div>
    </div>
@endcomponent
