<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 space-y-8">
    {{-- Page Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E6E0D6] pb-6">
        <div>
            <nav class="flex items-center gap-2 text-[12px] text-[#7B7266] mb-2" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Beranda</a>
                <span class="text-[#D5CEC2]">/</span>
                <span class="text-[#1F1B16] font-medium">Ringkasan akun</span>
            </nav>
            <h1 class="font-serif text-[34px] leading-[40px] text-[#1F1B16]">Ringkasan akun</h1>
            <p class="mt-1 text-[13px] text-[#5E554A]">{{ $user->name }} · <span class="font-mono text-[12px]">{{ $user->email }}</span></p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('catalog') }}" wire:navigate class="u-btn u-btn-warm-secondary min-h-[44px] px-4">
                <span>Jelajahi katalog</span>
            </a>
            <a href="{{ route('cart') }}" wire:navigate class="u-btn u-btn-warm-primary min-h-[44px] px-4">
                <x-unslop-icon name="bag" size="15" />
                <span>Keranjang belanja</span>
            </a>
        </div>
    </div>

    {{-- Admin Shortcut (Only for Admin Role) --}}
    @if($isAdmin)
        <div class="rounded-[16px] border border-[#232326] bg-[#0F0F10] p-5 text-[#EDEDED] flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1">
                <span class="inline-flex items-center gap-2 text-[12px] font-medium text-[#85858B]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#5B21E6]"></span>
                    <span>Akses Admin Studio</span>
                </span>
                <p class="text-[14px] font-medium text-[#EDEDED]">Kelola produk, verifikasi pembayaran, pengiriman, dan statistik omset</p>
            </div>

            <a href="{{ url('/admin') }}" class="u-btn u-btn-accent min-h-[44px] px-4 shrink-0">
                <span>Buka /admin</span>
                <x-unslop-icon name="external_link" size="15" />
            </a>
        </div>
    @endif

    {{-- 3 Warm Linen KPI Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="u-card-warm p-5 space-y-2">
            <p class="text-[13px] text-[#7B7266]">Total pesanan</p>
            <p class="font-mono tnum text-[28px] leading-[36px] font-medium text-[#1F1B16]">
                {{ number_format($totalOrders, 0, ',', '.') }}
            </p>
            <a href="{{ route('orders.index') }}" wire:navigate class="inline-flex items-center gap-1 text-[12px] font-medium text-[#5B21E6] hover:underline">
                <span>Lihat riwayat</span>
                <x-unslop-icon name="arrow_right" size="13" />
            </a>
        </div>

        <div class="u-card-warm p-5 space-y-2">
            <p class="text-[13px] text-[#7B7266]">Menunggu pembayaran</p>
            <p class="font-mono tnum text-[28px] leading-[36px] font-medium text-[#1F1B16]">
                {{ number_format($pendingOrders, 0, ',', '.') }}
            </p>
            <p class="text-[12px] {{ $pendingOrders > 0 ? 'text-[#A16207] font-medium' : 'text-[#7B7266]' }}">
                {{ $pendingOrders > 0 ? 'Perlu diselesaikan agar pesanan diproses' : 'Semua pesanan sudah diproses' }}
            </p>
        </div>

        <div class="u-card-warm p-5 space-y-2">
            <p class="text-[13px] text-[#7B7266]">Alamat tersimpan</p>
            <p class="font-mono tnum text-[28px] leading-[36px] font-medium text-[#1F1B16]">
                {{ number_format($savedAddresses, 0, ',', '.') }}
            </p>
            <a href="{{ route('settings.addresses') }}" wire:navigate class="inline-flex items-center gap-1 text-[12px] font-medium text-[#5B21E6] hover:underline">
                <span>Kelola buku alamat</span>
                <x-unslop-icon name="arrow_right" size="13" />
            </a>
        </div>
    </div>

    {{-- Main 2-Column Overview: Recent Orders + Default Address & Quick Links --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 items-start">
        {{-- Left 8 cols: Recent Orders --}}
        <section class="lg:col-span-8 u-card-warm overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-[#E6E0D6] px-6 py-4">
                <div>
                    <h2 class="font-serif text-[22px] leading-[28px] text-[#1F1B16]">Pesanan terbaru saya</h2>
                    <p class="text-[12px] text-[#7B7266]">5 transaksi terakhir akun Anda</p>
                </div>
                <a href="{{ route('orders.index') }}" wire:navigate class="u-btn u-btn-warm-ghost min-h-[40px] px-3">
                    <span>Semua pesanan</span>
                    <x-unslop-icon name="arrow_right" size="14" />
                </a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="p-10 text-center space-y-3">
                    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-[12px] border border-[#E6E0D6] bg-[#EFE9DF] text-[#7B7266]">
                        <x-unslop-icon name="clipboard" size="20" />
                    </div>
                    <p class="font-serif text-[20px] text-[#1F1B16]">Belum ada pesanan</p>
                    <p class="text-[13px] text-[#5E554A]">Mulai jelajahi barang preloved pilihan dengan Grade Seal transparan</p>
                    <div class="pt-1">
                        <a href="{{ route('catalog') }}" wire:navigate class="u-btn u-btn-warm-primary min-h-[44px] px-4">
                            Buka katalog
                        </a>
                    </div>
                </div>
            @else
                <div class="divide-y divide-[#E6E0D6]">
                    @foreach($recentOrders as $order)
                        <div class="p-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="space-y-1.5 min-w-0">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="font-mono text-[13px] font-medium text-[#1F1B16]">{{ $order->order_number }}</span>
                                    <x-status-dot :meta="$order->status->statusMeta()" :tag="true" />
                                </div>
                                <p class="text-[13px] text-[#5E554A] truncate">
                                    {{ $order->items->first()?->product_name ?? 'Produk Reloo' }}
                                    @if($order->items->count() > 1)
                                        <span class="text-[#7B7266]">dan {{ $order->items->count() - 1 }} item lainnya</span>
                                    @endif
                                </p>
                                <p class="font-mono text-[12px] text-[#1F1B16] font-medium">
                                    {{ $order->formattedTotal() }}
                                    <span class="text-[#7B7266] font-normal">· {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y') }}</span>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                @if($order->status === \App\Enums\OrderStatus::PendingPayment)
                                    <a href="{{ route('payment.show', $order) }}" wire:navigate class="u-btn u-btn-accent min-h-[40px] px-3.5 text-[12px]">
                                        Bayar sekarang
                                    </a>
                                @endif
                                <a href="{{ route('orders.show', $order) }}" wire:navigate class="u-btn u-btn-warm-secondary min-h-[40px] px-3.5 text-[12px]">
                                    Rincian
                                </a>
                                <a href="{{ route('orders.invoice', $order) }}" class="u-btn u-btn-warm-ghost min-h-[40px] px-3 border border-[#E6E0D6] text-[12px]">
                                    Invoice PDF
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Right 4 cols: Default Address & Quick Actions --}}
        <aside class="lg:col-span-4 space-y-4">
            <div class="u-card-warm p-5 space-y-3">
                <div class="flex items-center justify-between gap-2 border-b border-[#E6E0D6] pb-3">
                    <h2 class="font-serif text-[20px] text-[#1F1B16]">Alamat pengiriman utama</h2>
                    @if($defaultAddress?->is_default)
                        <span class="rounded-[6px] border border-[#CFE5D5] bg-[#ECF7F0] px-2 py-0.5 text-[11px] font-medium text-[#15803D]">
                            Utama
                        </span>
                    @endif
                </div>

                @if($defaultAddress)
                    <div class="space-y-1">
                        <p class="text-[14px] font-medium text-[#1F1B16]">{{ $defaultAddress->recipient_name }}</p>
                        <p class="font-mono text-[12px] text-[#5E554A]">{{ $defaultAddress->phone_number }}</p>
                        <p class="text-[13px] leading-relaxed text-[#5E554A]">
                            {{ $defaultAddress->address_line }}, {{ $defaultAddress->district_name }}, {{ $defaultAddress->city_name }}, {{ $defaultAddress->province_name }} {{ $defaultAddress->postal_code }}
                        </p>
                    </div>
                @else
                    <p class="text-[13px] text-[#5E554A]">Belum ada alamat pengiriman tersimpan</p>
                @endif

                <div class="pt-1">
                    <a href="{{ route('settings.addresses') }}" wire:navigate class="u-btn u-btn-warm-secondary w-full min-h-[42px]">
                        <x-unslop-icon name="map" size="15" />
                        <span>Atur buku alamat</span>
                    </a>
                </div>
            </div>

            <div class="u-card-warm p-5 space-y-2">
                <h2 class="text-[13px] font-medium text-[#1F1B16] mb-2">Pintasan akun</h2>
                <a href="{{ route('settings.profile') }}" wire:navigate class="u-transition flex items-center justify-between rounded-[8px] px-3 py-2.5 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]">
                    <span>Pengaturan profil</span>
                    <x-unslop-icon name="chevron_right" size="14" />
                </a>
                <a href="{{ route('settings.password') }}" wire:navigate class="u-transition flex items-center justify-between rounded-[8px] px-3 py-2.5 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]">
                    <span>Ubah kata sandi</span>
                    <x-unslop-icon name="chevron_right" size="14" />
                </a>
                <a href="{{ route('orders.index') }}" wire:navigate class="u-transition flex items-center justify-between rounded-[8px] px-3 py-2.5 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]">
                    <span>Semua riwayat pesanan</span>
                    <x-unslop-icon name="chevron_right" size="14" />
                </a>
            </div>
        </aside>
    </div>
</div>
