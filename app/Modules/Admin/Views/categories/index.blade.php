@extends('admin::layouts.admin')

@section('title', 'Kategori produk')

@section('topbar_actions')
    <span class="font-mono text-[12px] leading-[16px] text-[#737373] tnum">
        {{ $categories->count() }} kategori aktif
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Add Category Card -->
    <section class="u-card-graphite p-6 space-y-4">
        <div class="space-y-1">
            <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Tambah kategori baru</h2>
            <p class="text-[13px] leading-[20px] text-[#737373]">
                Kelompokkan produk ke dalam kategori etalase seperti Sepatu, Tas, atau Jam Tangan
            </p>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-[1fr_1fr_auto] gap-3 items-end">
            @csrf
            <div class="space-y-2">
                <label for="category-name" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Nama kategori</label>
                <input
                    id="category-name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: Aksesoris"
                    class="w-full h-10 px-3 text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] placeholder:text-[#737373] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                >
            </div>

            <div class="space-y-2">
                <label for="category-image" class="block text-[12px] leading-[16px] font-medium text-[#525252]">URL foto</label>
                <input
                    id="category-image"
                    type="url"
                    name="image_path"
                    value="{{ old('image_path') }}"
                    placeholder="https://images.unsplash.com/..."
                    class="w-full h-10 px-3 font-mono text-[12px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] placeholder:text-[#737373] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                >
            </div>

            <button type="submit" class="u-btn u-btn-graphite-primary h-10 px-4">
                <x-unslop-icon name="plus" class="text-white" />
                <span>Tambah kategori</span>
            </button>
        </form>
    </section>

    <!-- Categories Table -->
    <section class="u-card-graphite overflow-hidden">
        <div class="px-6 py-5 border-b border-[#E5E5E7] flex items-center justify-between gap-4">
            <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Daftar kategori</h2>
            <span class="font-mono text-[12px] leading-[16px] text-[#737373] tnum">{{ $categories->count() }} terdaftar</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F4F4F5] border-b border-[#E5E5E7] text-[12px] leading-[16px] font-medium text-[#737373]">
                        <th class="py-3 px-6 font-medium w-20">Foto</th>
                        <th class="py-3 px-6 font-medium">Nama kategori</th>
                        <th class="py-3 px-6 font-medium">Slug</th>
                        <th class="py-3 px-6 font-medium">Jumlah produk</th>
                        <th class="py-3 px-6 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5E7]">
                    @forelse($categories as $category)
                        <tr class="hover:bg-[#FAFAFA] u-transition">
                            <td class="py-4 px-6">
                                <div class="w-10 h-10 rounded-[8px] bg-[#F4F4F5] border border-[#E5E5E7] overflow-hidden flex items-center justify-center">
                                    @if($category->image_path)
                                        <img src="{{ $category->image_path }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-mono text-[11px] text-[#737373]">{{ substr($category->name, 0, 2) }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6 text-[13px] leading-[20px] font-medium text-[#171717]">
                                {{ $category->name }}
                            </td>
                            <td class="py-4 px-6 font-mono text-[12px] leading-[16px] text-[#525252]">
                                {{ $category->slug }}
                            </td>
                            <td class="py-4 px-6 text-[13px] leading-[20px] text-[#525252] tnum">
                                {{ $category->products_count }} produk
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if($category->products_count === 0)
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus kategori" aria-label="Hapus kategori {{ $category->name }}" class="w-8 h-8 rounded-[8px] border border-[#E5E5E7] bg-[#FFFFFF] text-[#DC2626] hover:bg-[#FEF2F2] hover:border-[#FECACA] inline-flex items-center justify-center u-transition cursor-pointer">
                                            <x-unslop-icon name="trash" />
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[12px] leading-[16px] text-[#737373]">Terikat produk</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center text-[13px] leading-[20px] text-[#737373]">
                                Belum ada kategori yang dibuat
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
