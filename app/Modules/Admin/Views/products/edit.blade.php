@extends('admin::layouts.admin')

@section('title', 'Edit produk')

@section('topbar_actions')
    <span class="px-2 py-1 rounded-[6px] bg-[#F4F4F5] border border-[#E5E5E7] font-mono text-[12px] leading-[16px] text-[#737373]">
        {{ $product->sku }}
    </span>
    <a href="{{ route('admin.products.index') }}" class="u-btn u-btn-graphite-ghost h-9 px-3">
        <x-unslop-icon name="arrow_left" class="text-[#737373]" />
        <span>Kembali</span>
    </a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="u-card-graphite p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div class="pb-4 border-b border-[#E5E5E7] flex items-center justify-between gap-4">
            <div class="space-y-1">
                <h2 class="text-[16px] leading-[24px] font-medium text-[#171717]">Perbarui detail produk</h2>
                <p class="font-mono text-[12px] leading-[16px] text-[#737373]">
                    ID #{{ $product->id }} · {{ $product->sku }} · {{ $product->category?->name ?? '-' }}
                </p>
            </div>
            <x-grade-seal :condition="$product->condition" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Name -->
            <div class="md:col-span-2 space-y-2">
                <label for="product-name" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Nama produk</label>
                <input
                    id="product-name"
                    type="text"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    required
                    class="w-full h-10 px-3 text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                >
            </div>

            <!-- SKU -->
            <div class="space-y-2">
                <label for="product-sku" class="block text-[12px] leading-[16px] font-medium text-[#525252]">SKU</label>
                <input
                    id="product-sku"
                    type="text"
                    name="sku"
                    value="{{ old('sku', $product->sku) }}"
                    required
                    class="w-full h-10 px-3 font-mono text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                >
            </div>

            <!-- Category -->
            <div class="space-y-2">
                <label for="product-category" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Kategori produk</label>
                <select
                    id="product-category"
                    name="category_id"
                    required
                    class="w-full h-10 px-3 text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                >
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Condition -->
            <div class="space-y-2">
                <label for="product-condition" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Kondisi barang</label>
                <select
                    id="product-condition"
                    name="condition"
                    required
                    class="w-full h-10 px-3 text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                >
                    <option value="new" {{ old('condition', $product->condition) === 'new' ? 'selected' : '' }}>Grade S · Baru</option>
                    <option value="like_new" {{ old('condition', $product->condition) === 'like_new' ? 'selected' : '' }}>Grade A · Seperti baru</option>
                    <option value="good" {{ old('condition', $product->condition) === 'good' ? 'selected' : '' }}>Grade B+ · Bagus</option>
                    <option value="fair" {{ old('condition', $product->condition) === 'fair' ? 'selected' : '' }}>Grade B · Cukup</option>
                </select>
            </div>

            <!-- Stock -->
            <div class="space-y-2">
                <label for="product-stock" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Jumlah stok</label>
                <input
                    id="product-stock"
                    type="number"
                    name="stock"
                    value="{{ old('stock', $product->stock) }}"
                    min="0"
                    required
                    class="w-full h-10 px-3 font-mono text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition tnum"
                >
            </div>

            <!-- Price -->
            <div class="space-y-2">
                <label for="product-price" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Harga jual (Rp)</label>
                <input
                    id="product-price"
                    type="number"
                    name="price"
                    value="{{ old('price', $product->price) }}"
                    min="0"
                    required
                    class="w-full h-10 px-3 font-mono text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition tnum"
                >
            </div>

            <!-- Original Price -->
            <div class="space-y-2">
                <label for="product-original-price" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Harga ritel awal (Rp, opsional)</label>
                <input
                    id="product-original-price"
                    type="number"
                    name="original_price"
                    value="{{ old('original_price', $product->original_price) }}"
                    min="0"
                    class="w-full h-10 px-3 font-mono text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition tnum"
                >
            </div>

            <!-- Weight -->
            <div class="space-y-2">
                <label for="product-weight" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Berat barang (gram)</label>
                <input
                    id="product-weight"
                    type="number"
                    name="weight_grams"
                    value="{{ old('weight_grams', $product->weight_grams) }}"
                    min="1"
                    required
                    class="w-full h-10 px-3 font-mono text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition tnum"
                >
            </div>

            <!-- Image File Upload -->
            <div class="space-y-2">
                <label for="product-image" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Tambah foto baru</label>
                <div class="h-10 px-2 flex items-center bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px]">
                    <input
                        id="product-image"
                        type="file"
                        name="image"
                        accept="image/*"
                        class="w-full text-[12px] leading-[16px] text-[#737373] file:mr-3 file:py-1 file:px-3 file:rounded-[6px] file:border file:border-[#E5E5E7] file:text-[12px] file:font-medium file:bg-[#FFFFFF] file:text-[#171717] hover:file:bg-[#FAFAFA] file:cursor-pointer cursor-pointer"
                    >
                </div>
            </div>

            <!-- Image URL -->
            <div class="md:col-span-2 space-y-2">
                <label for="product-image-url" class="block text-[12px] leading-[16px] font-medium text-[#525252]">URL foto eksternal (opsional)</label>
                <input
                    id="product-image-url"
                    type="url"
                    name="image_url"
                    value="{{ old('image_url') }}"
                    placeholder="https://images.unsplash.com/..."
                    class="w-full h-10 px-3 font-mono text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] placeholder:text-[#737373] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                >
            </div>

            <!-- Description -->
            <div class="md:col-span-2 space-y-2">
                <label for="product-description" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Deskripsi dan kelengkapan</label>
                <textarea
                    id="product-description"
                    name="description"
                    rows="4"
                    required
                    class="w-full px-3 py-2.5 text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                >{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <div class="pt-5 border-t border-[#E5E5E7] flex items-center justify-end gap-3">
            <a href="{{ route('admin.products.index') }}" class="u-btn u-btn-graphite-secondary h-10 px-4">
                Batal
            </a>
            <button type="submit" class="u-btn u-btn-graphite-primary h-10 px-5">
                Simpan perubahan
            </button>
        </div>
    </form>

</div>
@endsection
