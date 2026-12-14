@props([
    'prefix' => 'addr',
    'focusBorder' => 'focus:border-[#5B21E6]',
    'required' => true,
])

<div
    x-data="relooLocationPicker({
        provinceName: $wire.entangle('provinceName'),
        cityName: $wire.entangle('cityName'),
        districtName: $wire.entangle('districtName'),
        postalCode: $wire.entangle('postalCode'),
        searchUrl: @js(route('api.locations.search')),
        districtsUrl: @js(route('api.locations.districts')),
        postalCodesUrl: @js(route('api.locations.postal-codes')),
    })"
    class="space-y-4"
>
    <!-- Quick Location Search -->
    <div class="relative" @click.outside="quickOpen = false">
        <label for="{{ $prefix }}-quick-location" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
            Cari lokasi
        </label>
        <div class="relative">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[#7B7266]">
                <x-unslop-icon name="search" size="15" />
            </span>
            <input
                type="text"
                id="{{ $prefix }}-quick-location"
                x-ref="quickInput"
                x-model="quickQuery"
                @input="onQuickInput()"
                @focus="if ((quickQuery || '').trim().length >= 1) quickOpen = true"
                @keydown="handleListKeydown($event, quickResults, 'quickOpen', 'quickIndex', selectQuickItem)"
                autocomplete="off"
                placeholder="Ketik kota, kecamatan, atau kode pos"
                class="w-full h-10 pl-9 pr-20 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] {{ $focusBorder }} focus:outline-none u-transition"
            />
            <span
                x-show="quickLoading"
                x-cloak
                class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-mono text-[#7B7266]"
            >
                Mencari...
            </span>
        </div>

        <div
            x-show="quickOpen"
            x-cloak
            class="absolute z-30 left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] shadow-[0_4px_12px_rgba(31,27,22,0.08)] divide-y divide-[#E6E0D6]"
        >
            <template x-for="(item, idx) in quickResults" :key="`${item.type}-${item.city_code || ''}-${item.destination_id || ''}-${item.postal_code || ''}-${idx}`">
                <button
                    type="button"
                    @mousedown.prevent="selectQuickItem(item)"
                    @mouseenter="quickIndex = idx"
                    :class="quickIndex === idx ? 'bg-[#EFE9DF]' : 'hover:bg-[#EFE9DF]'"
                    class="w-full text-left px-3 py-2.5 cursor-pointer u-transition block"
                >
                    <div class="text-[13px] leading-[18px] font-medium text-[#1F1B16]" x-text="item.label"></div>
                    <div class="font-mono text-[11px] leading-[16px] text-[#7B7266]" x-text="item.sublabel"></div>
                </button>
            </template>

            <div
                x-show="quickResults.length === 0 && !quickLoading"
                class="px-3 py-2.5 text-[12px] text-[#7B7266]"
            >
                Lokasi tidak ditemukan. Anda dapat mengisi kolom di bawah secara manual
            </div>
        </div>

        <div
            x-show="selectedSummary"
            x-cloak
            class="mt-2 px-3 py-2 rounded-[8px] bg-[#ECF7F0] border border-[#CFE5D5] text-[12px] leading-[18px] text-[#15803D] flex items-center justify-between gap-2"
        >
            <span>Lokasi terpilih: <span class="font-medium" x-text="selectedSummary"></span></span>
            <button
                type="button"
                @click="clearQuickSummary()"
                class="text-[#B91C1C] hover:underline font-medium text-[12px] shrink-0 cursor-pointer"
            >
                Ubah
            </button>
        </div>
    </div>

    <!-- Provinsi & Kota/Kabupaten -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="relative" @click.outside="provinceOpen = false">
            <label for="{{ $prefix }}-province" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                Provinsi
            </label>
            <div class="relative">
                <input
                    type="text"
                    id="{{ $prefix }}-province"
                    x-ref="provinceInput"
                    x-model="provinceName"
                    @focus="provinceIndex = 0; provinceOpen = true"
                    @input="provinceIndex = 0; provinceOpen = true; selectedProvinceCode = null"
                    @keydown="handleListKeydown($event, filteredProvinces(), 'provinceOpen', 'provinceIndex', selectProvince)"
                    @if($required) required @endif
                    autocomplete="off"
                    placeholder="Pilih atau ketik provinsi"
                    class="w-full h-10 pl-3 pr-8 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] {{ $focusBorder }} focus:outline-none u-transition @error('provinceName') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                />
                <button
                    type="button"
                    tabindex="-1"
                    @mousedown.prevent="provinceOpen = !provinceOpen; if (provinceOpen) $refs.provinceInput.focus()"
                    aria-label="Tampilkan daftar provinsi"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#7B7266] hover:text-[#1F1B16] cursor-pointer"
                >
                    <x-unslop-icon name="chevron_down" size="14" />
                </button>
            </div>
            @error('provinceName')
                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
            @enderror

            <div
                x-show="provinceOpen"
                x-cloak
                class="absolute z-30 left-0 right-0 mt-1 max-h-52 overflow-y-auto bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] shadow-[0_4px_12px_rgba(31,27,22,0.08)] divide-y divide-[#E6E0D6]"
            >
                <template x-for="(prov, idx) in filteredProvinces()" :key="prov.code">
                    <button
                        type="button"
                        @mousedown.prevent="selectProvince(prov)"
                        @mouseenter="provinceIndex = idx"
                        :class="provinceIndex === idx ? 'bg-[#EFE9DF]' : 'hover:bg-[#EFE9DF]'"
                        class="w-full text-left px-3 py-2 cursor-pointer u-transition flex items-center justify-between gap-2"
                    >
                        <span class="text-[13px] leading-[18px] text-[#1F1B16]" x-text="prov.name"></span>
                        <span class="font-mono text-[11px] text-[#7B7266] shrink-0" x-text="`${prov.cities.length} wilayah`"></span>
                    </button>
                </template>
                <div
                    x-show="filteredProvinces().length === 0"
                    class="px-3 py-2 text-[12px] text-[#7B7266]"
                >
                    Provinsi tidak ditemukan
                </div>
            </div>
        </div>

        <div class="relative" @click.outside="cityOpen = false">
            <label for="{{ $prefix }}-city" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                Kota atau kabupaten
            </label>
            <div class="relative">
                <input
                    type="text"
                    id="{{ $prefix }}-city"
                    x-ref="cityInput"
                    x-model="cityName"
                    @focus="cityIndex = 0; cityOpen = true"
                    @input="cityIndex = 0; cityOpen = true; selectedCityCode = null"
                    @keydown="handleListKeydown($event, filteredCities(), 'cityOpen', 'cityIndex', selectCity)"
                    @if($required) required @endif
                    autocomplete="off"
                    placeholder="Pilih atau ketik kota atau kabupaten"
                    class="w-full h-10 pl-3 pr-8 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] {{ $focusBorder }} focus:outline-none u-transition @error('cityName') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                />
                <button
                    type="button"
                    tabindex="-1"
                    @mousedown.prevent="cityOpen = !cityOpen; if (cityOpen) $refs.cityInput.focus()"
                    aria-label="Tampilkan daftar kota atau kabupaten"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#7B7266] hover:text-[#1F1B16] cursor-pointer"
                >
                    <x-unslop-icon name="chevron_down" size="14" />
                </button>
            </div>
            @error('cityName')
                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
            @enderror

            <div
                x-show="cityOpen"
                x-cloak
                class="absolute z-30 left-0 right-0 mt-1 max-h-52 overflow-y-auto bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] shadow-[0_4px_12px_rgba(31,27,22,0.08)] divide-y divide-[#E6E0D6]"
            >
                <div
                    x-show="!selectedProvinceCode && !findProvinceByName(provinceName) && !(cityName || '').trim()"
                    class="px-3 py-1.5 text-[11px] font-mono text-[#7B7266] bg-[#F7F4EE]"
                >
                    Kota populer — ketik untuk mencari lainnya
                </div>
                <template x-for="(city, idx) in filteredCities()" :key="city.code">
                    <button
                        type="button"
                        @mousedown.prevent="selectCity(city)"
                        @mouseenter="cityIndex = idx"
                        :class="cityIndex === idx ? 'bg-[#EFE9DF]' : 'hover:bg-[#EFE9DF]'"
                        class="w-full text-left px-3 py-2 cursor-pointer u-transition block"
                    >
                        <div class="text-[13px] leading-[18px] font-medium text-[#1F1B16]" x-text="city.name"></div>
                        <div class="font-mono text-[11px] leading-[16px] text-[#7B7266]" x-text="city.province_name"></div>
                    </button>
                </template>
                <div
                    x-show="filteredCities().length === 0"
                    class="px-3 py-2 text-[12px] text-[#7B7266]"
                >
                    Kota atau kabupaten tidak ditemukan
                </div>
            </div>
        </div>
    </div>

    <!-- Kecamatan & Kode Pos -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="relative" @click.outside="districtOpen = false">
            <label for="{{ $prefix }}-district" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                Kecamatan (opsional)
            </label>
            <div class="relative">
                <input
                    type="text"
                    id="{{ $prefix }}-district"
                    x-ref="districtInput"
                    x-model="districtName"
                    @focus="onDistrictFocus()"
                    @input="districtIndex = 0; districtOpen = true"
                    @keydown="handleListKeydown($event, filteredDistricts(), 'districtOpen', 'districtIndex', selectDistrict)"
                    autocomplete="off"
                    placeholder="Pilih atau ketik kecamatan"
                    class="w-full h-10 pl-3 pr-16 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] {{ $focusBorder }} focus:outline-none u-transition @error('districtName') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                />
                <span
                    x-show="districtsLoading"
                    x-cloak
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-mono text-[#7B7266]"
                >
                    Memuat...
                </span>
            </div>
            @error('districtName')
                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
            @enderror

            <div
                x-show="districtOpen && (filteredDistricts().length > 0 || districtsLoading)"
                x-cloak
                class="absolute z-30 left-0 right-0 mt-1 max-h-48 overflow-y-auto bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] shadow-[0_4px_12px_rgba(31,27,22,0.08)] divide-y divide-[#E6E0D6]"
            >
                <div x-show="districtsLoading" class="px-3 py-2 text-[12px] text-[#7B7266]">
                    Memuat kecamatan...
                </div>
                <template x-for="(dist, idx) in filteredDistricts()" :key="dist.code">
                    <button
                        type="button"
                        @mousedown.prevent="selectDistrict(dist)"
                        @mouseenter="districtIndex = idx"
                        :class="districtIndex === idx ? 'bg-[#EFE9DF]' : 'hover:bg-[#EFE9DF]'"
                        class="w-full text-left px-3 py-2 cursor-pointer u-transition block text-[13px] leading-[18px] text-[#1F1B16]"
                        x-text="dist.name"
                    ></button>
                </template>
            </div>
        </div>

        <div class="relative" @click.outside="postalOpen = false">
            <label for="{{ $prefix }}-postal" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                Kode pos
            </label>
            <input
                type="text"
                id="{{ $prefix }}-postal"
                x-ref="postalInput"
                x-model="postalCode"
                @focus="if (postalCodes.length > 1) { postalIndex = 0; postalOpen = true; }"
                @keydown="handleListKeydown($event, postalCodes, 'postalOpen', 'postalIndex', selectPostalCode)"
                @if($required) required @endif
                autocomplete="off"
                placeholder="12190"
                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] font-mono text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] {{ $focusBorder }} focus:outline-none u-transition @error('postalCode') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
            />
            @error('postalCode')
                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
            @enderror

            <div
                x-show="postalOpen && postalCodes.length > 1"
                x-cloak
                class="absolute z-30 left-0 right-0 mt-1 max-h-44 overflow-y-auto bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] shadow-[0_4px_12px_rgba(31,27,22,0.08)] divide-y divide-[#E6E0D6]"
            >
                <template x-for="(item, idx) in postalCodes" :key="item.postal_code">
                    <button
                        type="button"
                        @mousedown.prevent="selectPostalCode(item)"
                        @mouseenter="postalIndex = idx"
                        :class="postalIndex === idx ? 'bg-[#EFE9DF]' : 'hover:bg-[#EFE9DF]'"
                        class="w-full text-left px-3 py-2 cursor-pointer u-transition flex items-center justify-between gap-2"
                    >
                        <span class="font-mono text-[13px] font-medium text-[#1F1B16]" x-text="item.postal_code"></span>
                        <span class="text-[12px] text-[#7B7266] truncate" x-text="item.subdistrict_name"></span>
                    </button>
                </template>
            </div>
        </div>
    </div>
</div>
