@extends('admin::layouts.admin')

@section('title', 'Produk')

@section('topbar_actions')
    <form action="{{ route('admin.products.index') }}" method="GET" class="flex items-center gap-2">
        <div class="relative flex items-center">
            <span class="absolute left-3 text-[#737373] pointer-events-none">
                <x-unslop-icon name="search" />
            </span>
            <input
                id="admin-product-search"
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari produk atau SKU"
                class="w-64 h-9 pl-9 pr-10 text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] placeholder:text-[#737373] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
            >
            <span class="u-keycap absolute right-2 pointer-events-none bg-[#FFFFFF] border-[#D4D4D8] text-[#737373]">/</span>
        </div>
        @if(request('q'))
            <a href="{{ route('admin.products.index') }}" class="u-btn u-btn-graphite-ghost h-9 px-3 text-[12px]">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.products.create') }}" class="u-btn u-btn-graphite-primary h-9 px-4">
        <x-unslop-icon name="plus" class="text-white" />
        <span>Tambah produk</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Products Table -->
    <section class="u-card-graphite overflow-hidden">
        <div class="px-6 py-5 border-b border-[#E5E5E7] flex items-center justify-between gap-4">
            <div class="space-y-1">
                <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Inventaris katalog</h2>
                <p class="text-[12px] leading-[16px] text-[#737373] tnum">
                    {{ $products->total() }} produk terdaftar
                </p>
            </div>
            <span class="text-[12px] leading-[16px] text-[#737373]">Urutkan: Terbaru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F4F4F5] border-b border-[#E5E5E7] text-[12px] leading-[16px] font-medium text-[#737373]">
                        <th class="py-3 px-6 font-medium w-16">Foto</th>
                        <th class="py-3 px-6 font-medium">Produk</th>
                        <th class="py-3 px-6 font-medium">Kategori</th>
                        <th class="py-3 px-6 font-medium">Grade</th>
                        <th class="py-3 px-6 font-medium">Harga</th>
                        <th class="py-3 px-6 font-medium">Stok</th>
                        <th class="py-3 px-6 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5E7]">
                    @forelse($products as $product)
                        <tr class="hover:bg-[#FAFAFA] u-transition">
                            <td class="py-4 px-6">
                                <div class="w-10 h-10 rounded-[8px] bg-[#F4F4F5] border border-[#E5E5E7] overflow-hidden">
                                    @if($product->primaryImage)
                                        <img src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6 max-w-[300px]">
                                <span class="text-[13px] leading-[20px] font-medium text-[#171717] block truncate">{{ $product->name }}</span>
                                <span class="font-mono text-[11px] leading-[16px] text-[#737373]">{{ $product->sku }}</span>
                            </td>
                            <td class="py-4 px-6 text-[13px] leading-[20px] text-[#525252] whitespace-nowrap">
                                {{ $product->category ? $product->category->name : '-' }}
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <x-grade-seal :condition="$product->condition" />
                            </td>
                            <td class="py-4 px-6 font-mono text-[12px] leading-[16px] font-medium text-[#171717] whitespace-nowrap tnum">
                                {{ $product->formatted_price }}
                            </td>
                            <td class="py-4 px-6 font-mono text-[12px] leading-[16px] font-medium whitespace-nowrap tnum">
                                @if($product->stock > 1)
                                    <span class="text-[#16A34A]">{{ $product->stock }} unit</span>
                                @elseif($product->stock === 1)
                                    <span class="text-[#DC2626]">1 unit</span>
                                @else
                                    <span class="text-[#DC2626]">Habis</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="u-btn u-btn-graphite-secondary h-8 px-3 text-[12px]">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus produk" aria-label="Hapus {{ $product->name }}" class="w-8 h-8 rounded-[8px] border border-[#E5E5E7] bg-[#FFFFFF] text-[#DC2626] hover:bg-[#FEF2F2] hover:border-[#FECACA] inline-flex items-center justify-center u-transition cursor-pointer">
                                            <x-unslop-icon name="trash" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-6 text-center text-[13px] leading-[20px] text-[#737373]">
                                Tidak ada produk ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-[#E5E5E7]">
            {{ $products->links('admin::partials.pagination-graphite', ['itemLabel' => 'produk']) }}
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('keydown', function (e) {
        if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
            const el = document.getElementById('admin-product-search');
            if (el) {
                e.preventDefault();
                el.focus();
            }
        }
    });
</script>
@endpush
