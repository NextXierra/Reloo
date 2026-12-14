import INDONESIA_REGIONS from '../../database/data/indonesia_regions.json';

const stripCityPrefix = (value) =>
    String(value || '')
        .toLowerCase()
        .trim()
        .replace(/^(kota|kabupaten|kab\.?)\s+/i, '');

const ALL_CITIES = INDONESIA_REGIONS.flatMap((province) =>
    (province.cities || []).map((city) => {
        const nameLower = city.name.toLowerCase();
        return {
            code: city.code,
            name: city.name,
            nameLower,
            strippedLower: stripCityPrefix(nameLower),
            province_code: province.code,
            province_name: province.name,
            provinceLower: province.name.toLowerCase(),
            aliases: (province.aliases || []).map((a) => String(a).toLowerCase()),
        };
    })
);

const POPULAR_CITY_NAMES = [
    'Jakarta Selatan',
    'Jakarta Pusat',
    'Jakarta Barat',
    'Kota Bandung',
    'Kota Surabaya',
    'Kota Medan',
    'Kota Semarang',
    'Kota Yogyakarta',
    'Kota Makassar',
    'Kota Denpasar',
];

const POPULAR_CITIES = POPULAR_CITY_NAMES
    .map((name) => ALL_CITIES.find((c) => c.name === name))
    .filter(Boolean);

export function createLocationPicker(config = {}) {
    const districtCache = new Map();
    const postalCache = new Map();
    let quickTimer = null;
    let quickAbort = null;
    let internalSync = false;

    return {
        provinceName: config.provinceName ?? '',
        cityName: config.cityName ?? '',
        districtName: config.districtName ?? '',
        postalCode: config.postalCode ?? '',

        quickQuery: '',
        quickOpen: false,
        quickLoading: false,
        quickResults: [],
        quickIndex: 0,
        selectedSummary: '',

        provinceOpen: false,
        provinceIndex: 0,
        selectedProvinceCode: null,

        cityOpen: false,
        cityIndex: 0,
        selectedCityCode: null,

        districtOpen: false,
        districtIndex: 0,
        districts: [],
        districtsLoading: false,
        loadedDistrictCityCode: null,

        postalOpen: false,
        postalIndex: 0,
        postalCodes: [],

        init() {
            this.syncCodesFromValues();

            this.$watch('provinceName', (val) => {
                if (internalSync) return;
                if (!String(val || '').trim() && !String(this.cityName || '').trim()) {
                    this.resetPickerMeta();
                    return;
                }
                const matchedProv = this.findProvinceByName(val);
                this.selectedProvinceCode = matchedProv ? matchedProv.code : null;
            });

            this.$watch('cityName', (val) => {
                if (internalSync) return;
                if (!String(val || '').trim() && !String(this.provinceName || '').trim()) {
                    this.resetPickerMeta();
                    return;
                }
                const matchedCity = this.findCityObj(val, this.provinceName);
                this.selectedCityCode = matchedCity ? matchedCity.code : null;
            });
        },

        resetPickerMeta() {
            this.quickQuery = '';
            this.quickOpen = false;
            this.quickLoading = false;
            this.quickResults = [];
            this.selectedSummary = '';
            this.selectedProvinceCode = null;
            this.selectedCityCode = null;
            this.districts = [];
            this.loadedDistrictCityCode = null;
            this.postalCodes = [];
            this.provinceOpen = false;
            this.cityOpen = false;
            this.districtOpen = false;
            this.postalOpen = false;
        },

        syncCodesFromValues() {
            const prov = this.findProvinceByName(this.provinceName);
            this.selectedProvinceCode = prov ? prov.code : null;

            const city = this.findCityObj(this.cityName, this.provinceName);
            this.selectedCityCode = city ? city.code : null;

            if (this.selectedCityCode) {
                this.loadDistricts(this.selectedCityCode);
            }
        },

        findProvinceByName(name) {
            const needle = String(name || '').trim().toLowerCase();
            if (!needle) return null;

            return (
                INDONESIA_REGIONS.find((p) => p.name.toLowerCase() === needle) ||
                INDONESIA_REGIONS.find((p) =>
                    (p.aliases || []).some((a) => String(a).toLowerCase() === needle)
                ) ||
                null
            );
        },

        findCityObj(cityName, provinceName = '') {
            const needle = String(cityName || '').trim().toLowerCase();
            if (!needle) return null;
            const stripped = stripCityPrefix(needle);
            const prov = this.findProvinceByName(provinceName);

            if (prov) {
                const inProv =
                    ALL_CITIES.find((c) => c.province_code === prov.code && c.nameLower === needle) ||
                    ALL_CITIES.find((c) => c.province_code === prov.code && c.strippedLower === stripped);
                if (inProv) return inProv;
            }

            return (
                ALL_CITIES.find((c) => c.nameLower === needle) ||
                ALL_CITIES.find((c) => c.strippedLower === stripped) ||
                null
            );
        },

        localQuickMatches(query, limit = 8) {
            const needle = String(query || '').trim().toLowerCase();
            if (!needle) return [];

            const scored = [];
            for (const city of ALL_CITIES) {
                let score = 0;
                if (city.nameLower === needle || city.strippedLower === needle) {
                    score = 95;
                } else if (city.nameLower.startsWith(needle) || city.strippedLower.startsWith(needle)) {
                    score = 85;
                } else if (city.nameLower.includes(needle)) {
                    score = 70;
                } else if (
                    city.provinceLower.includes(needle) ||
                    city.aliases.some((alias) => alias.includes(needle))
                ) {
                    score = 60;
                }

                if (score > 0) {
                    scored.push({
                        score,
                        city,
                        item: {
                            type: 'city',
                            destination_id: null,
                            city_code: city.code,
                            province_code: city.province_code,
                            label: `${city.name}, ${city.province_name}`,
                            sublabel: city.province_name,
                            province_name: city.province_name,
                            city_name: city.name,
                            district_name: '',
                            postal_code: '',
                        },
                    });
                }
            }

            scored.sort((a, b) => {
                if (b.score !== a.score) return b.score - a.score;
                if (a.city.strippedLower !== b.city.strippedLower) {
                    return a.city.strippedLower.localeCompare(b.city.strippedLower, 'id');
                }
                const aKota = a.city.nameLower.startsWith('kota ');
                const bKota = b.city.nameLower.startsWith('kota ');
                if (aKota !== bKota) return aKota ? -1 : 1;
                return a.item.label.localeCompare(b.item.label, 'id');
            });

            return scored.slice(0, limit).map((entry) => entry.item);
        },

        onQuickInput() {
            const query = String(this.quickQuery || '').trim();
            clearTimeout(quickTimer);

            if (quickAbort) {
                quickAbort.abort();
                quickAbort = null;
            }

            if (query.length < 1) {
                this.quickResults = [];
                this.quickOpen = false;
                this.quickLoading = false;
                return;
            }

            const local = this.localQuickMatches(query, 8);
            this.quickResults = local;
            this.quickIndex = 0;
            this.quickOpen = true;

            if (query.length < 3 || !config.searchUrl) {
                this.quickLoading = false;
                return;
            }

            this.quickLoading = true;
            quickTimer = setTimeout(async () => {
                const controller = new AbortController();
                quickAbort = controller;

                try {
                    const url = `${config.searchUrl}?search=${encodeURIComponent(query)}&limit=10`;
                    const response = await fetch(url, {
                        headers: { Accept: 'application/json' },
                        signal: controller.signal,
                    });

                    if (!response.ok) {
                        this.quickLoading = false;
                        return;
                    }

                    const payload = await response.json();
                    const remote = Array.isArray(payload?.data) ? payload.data : [];

                    if (String(this.quickQuery || '').trim() === query) {
                        this.quickResults = remote.length > 0 ? remote : local;
                        this.quickIndex = 0;
                        this.quickOpen = true;
                    }
                } catch (err) {
                    if (err?.name !== 'AbortError') {
                        this.quickResults = local;
                    }
                } finally {
                    if (quickAbort === controller) {
                        quickAbort = null;
                        this.quickLoading = false;
                    }
                }
            }, 250);
        },

        selectQuickItem(item) {
            if (!item) return;

            const prevCity = String(this.cityName || '').trim().toLowerCase();
            const nextCity = String(item.city_name || '').trim();
            const cityChanged = prevCity !== nextCity.toLowerCase();

            internalSync = true;
            this.provinceName = item.province_name || '';
            this.cityName = nextCity;

            if (item.district_name) {
                this.districtName = item.district_name;
            } else if (cityChanged) {
                this.districtName = '';
            }

            if (item.postal_code) {
                this.postalCode = item.postal_code;
            } else if (cityChanged) {
                this.postalCode = '';
            }

            const prov = this.findProvinceByName(this.provinceName);
            this.selectedProvinceCode = item.province_code || (prov ? prov.code : null);

            const cityObj = this.findCityObj(nextCity, this.provinceName);
            const resolvedCityCode = item.city_code || (cityObj ? cityObj.code : null);
            this.selectedCityCode = resolvedCityCode;
            internalSync = false;

            const summaryParts = [
                item.district_name || null,
                nextCity || null,
                this.provinceName || null,
            ].filter(Boolean);
            this.selectedSummary =
                summaryParts.join(', ') + (item.postal_code ? ` (${item.postal_code})` : '');

            this.quickQuery = '';
            this.quickOpen = false;
            this.quickLoading = false;

            if (resolvedCityCode) {
                this.loadDistricts(resolvedCityCode);
            }

            if (!item.district_name) {
                this.$nextTick(() => {
                    this.$refs.districtInput?.focus();
                });
            }
        },

        clearQuickSummary() {
            this.selectedSummary = '';
            this.quickQuery = '';
            this.$nextTick(() => {
                this.$refs.quickInput?.focus();
            });
        },

        filteredProvinces() {
            const needle = String(this.provinceName || '').trim().toLowerCase();
            if (!needle) {
                return INDONESIA_REGIONS;
            }

            const scored = [];
            for (const prov of INDONESIA_REGIONS) {
                const nameLower = prov.name.toLowerCase();
                const aliases = (prov.aliases || []).map((a) => String(a).toLowerCase());
                let score = 0;

                if (nameLower === needle || aliases.includes(needle)) {
                    score = 100;
                } else if (
                    nameLower.startsWith(needle) ||
                    aliases.some((a) => a.startsWith(needle))
                ) {
                    score = 90;
                } else if (nameLower.includes(` ${needle}`)) {
                    score = 75;
                } else if (
                    nameLower.includes(needle) ||
                    aliases.some((a) => a.includes(needle))
                ) {
                    score = 60;
                }

                if (score > 0) {
                    scored.push({ score, prov });
                }
            }

            scored.sort((a, b) => {
                if (b.score !== a.score) return b.score - a.score;
                return a.prov.name.localeCompare(b.prov.name, 'id');
            });

            return scored.map((entry) => entry.prov);
        },

        selectProvince(prov) {
            if (!prov) return;

            internalSync = true;
            this.provinceName = prov.name;
            this.selectedProvinceCode = prov.code;
            this.provinceOpen = false;

            const currentCityLower = String(this.cityName || '').trim().toLowerCase();
            const cityBelongs = (prov.cities || []).some(
                (c) =>
                    c.name.toLowerCase() === currentCityLower ||
                    stripCityPrefix(c.name) === stripCityPrefix(currentCityLower)
            );

            if (!cityBelongs) {
                this.cityName = '';
                this.districtName = '';
                this.postalCode = '';
                this.selectedCityCode = null;
                this.districts = [];
                this.loadedDistrictCityCode = null;
                this.postalCodes = [];
                this.selectedSummary = '';
            }
            internalSync = false;

            this.$nextTick(() => {
                this.$refs.cityInput?.focus();
                this.cityIndex = 0;
                this.cityOpen = true;
            });
        },

        filteredCities() {
            const needle = String(this.cityName || '').trim().toLowerCase();
            const prov =
                INDONESIA_REGIONS.find((p) => p.code === this.selectedProvinceCode) ||
                this.findProvinceByName(this.provinceName);

            const scoreList = (pool, limit = null) => {
                if (!needle) {
                    return limit ? pool.slice(0, limit) : pool;
                }
                const scored = [];
                for (const city of pool) {
                    let score = 0;
                    if (city.nameLower === needle || city.strippedLower === needle) {
                        score = 100;
                    } else if (
                        city.nameLower.startsWith(needle) ||
                        city.strippedLower.startsWith(needle)
                    ) {
                        score = 85;
                    } else if (city.nameLower.includes(needle)) {
                        score = 65;
                    }
                    if (score > 0) {
                        scored.push({ score, city });
                    }
                }
                scored.sort((a, b) => {
                    if (b.score !== a.score) return b.score - a.score;
                    if (a.city.strippedLower !== b.city.strippedLower) {
                        return a.city.strippedLower.localeCompare(b.city.strippedLower, 'id');
                    }
                    const aKota = a.city.nameLower.startsWith('kota ');
                    const bKota = b.city.nameLower.startsWith('kota ');
                    if (aKota !== bKota) return aKota ? -1 : 1;
                    return a.city.name.localeCompare(b.city.name, 'id');
                });
                const mapped = scored.map((entry) => entry.city);
                return limit ? mapped.slice(0, limit) : mapped;
            };

            if (prov) {
                const provCities = ALL_CITIES.filter((c) => c.province_code === prov.code);
                if (!needle) {
                    return provCities;
                }
                const inProvince = scoreList(provCities);
                if (inProvince.length > 0) {
                    return inProvince;
                }
                return scoreList(ALL_CITIES, 12);
            }

            if (!needle) {
                return POPULAR_CITIES;
            }

            return scoreList(ALL_CITIES, 12);
        },

        selectCity(city) {
            if (!city) return;

            const prevLower = String(this.cityName || '').trim().toLowerCase();
            const cityChanged = prevLower !== city.name.toLowerCase();

            internalSync = true;
            this.cityName = city.name;
            this.selectedCityCode = city.code;
            this.provinceName = city.province_name;
            this.selectedProvinceCode = city.province_code;
            this.cityOpen = false;

            if (cityChanged) {
                this.districtName = '';
                this.postalCode = '';
                this.postalCodes = [];
                this.selectedSummary = '';
            }
            internalSync = false;

            this.loadDistricts(city.code);

            this.$nextTick(() => {
                this.$refs.districtInput?.focus();
            });
        },

        async loadDistricts(cityCode) {
            if (!cityCode || !config.districtsUrl) return;

            if (districtCache.has(cityCode)) {
                this.districts = districtCache.get(cityCode);
                this.loadedDistrictCityCode = cityCode;
                return;
            }

            this.districtsLoading = true;
            try {
                const url = `${config.districtsUrl}?city_code=${encodeURIComponent(cityCode)}`;
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                });
                if (!response.ok) return;

                const payload = await response.json();
                const list = Array.isArray(payload?.data) ? payload.data : [];
                if (list.length > 0) {
                    districtCache.set(cityCode, list);
                }
                this.districts = list;
                this.loadedDistrictCityCode = cityCode;
            } catch {
                // Keep manual entry usable offline
            } finally {
                this.districtsLoading = false;
            }
        },

        onDistrictFocus() {
            this.districtIndex = 0;
            this.districtOpen = true;

            const cityCode =
                this.selectedCityCode ||
                this.findCityObj(this.cityName, this.provinceName)?.code ||
                null;

            if (cityCode && this.loadedDistrictCityCode !== cityCode) {
                this.loadDistricts(cityCode);
            }
        },

        filteredDistricts() {
            const needle = String(this.districtName || '').trim().toLowerCase();
            if (!needle) {
                return this.districts.slice(0, 15);
            }

            const scored = [];
            for (const dist of this.districts) {
                const nameLower = dist.name.toLowerCase();
                let score = 0;
                if (nameLower === needle) {
                    score = 100;
                } else if (nameLower.startsWith(needle)) {
                    score = 85;
                } else if (nameLower.includes(needle)) {
                    score = 65;
                }
                if (score > 0) {
                    scored.push({ score, dist });
                }
            }

            scored.sort((a, b) => {
                if (b.score !== a.score) return b.score - a.score;
                return a.dist.name.localeCompare(b.dist.name, 'id');
            });

            return scored.slice(0, 15).map((entry) => entry.dist);
        },

        selectDistrict(dist) {
            if (!dist) return;

            const changed =
                String(this.districtName || '').trim().toLowerCase() !== dist.name.toLowerCase();
            this.districtName = dist.name;
            this.districtOpen = false;

            this.loadPostalCodes(dist.name, this.cityName, changed);
        },

        async loadPostalCodes(districtName, cityName, shouldAutoFill = false) {
            const cleanDistrict = String(districtName || '').trim();
            const cleanCity = String(cityName || '').trim();
            if (!cleanDistrict || !config.postalCodesUrl) return;

            const cacheKey = `${cleanDistrict.toLowerCase()}|${cleanCity.toLowerCase()}`;
            if (postalCache.has(cacheKey)) {
                const cached = postalCache.get(cacheKey);
                this.postalCodes = cached;
                if (cached.length > 0 && (shouldAutoFill || !String(this.postalCode || '').trim())) {
                    this.postalCode = cached[0].postal_code;
                }
                return;
            }

            try {
                const url = `${config.postalCodesUrl}?district=${encodeURIComponent(cleanDistrict)}&city=${encodeURIComponent(cleanCity)}`;
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                });
                if (!response.ok) return;

                const payload = await response.json();
                const list = Array.isArray(payload?.data) ? payload.data : [];
                if (list.length > 0) {
                    postalCache.set(cacheKey, list);
                }
                this.postalCodes = list;

                if (list.length > 0 && (shouldAutoFill || !String(this.postalCode || '').trim())) {
                    this.postalCode = list[0].postal_code;
                }
            } catch {
                // Keep manual postal code input working
            }
        },

        selectPostalCode(item) {
            if (!item) return;
            this.postalCode = item.postal_code;
            this.postalOpen = false;
        },

        handleListKeydown(event, items, openProp, indexProp, onSelect) {
            if (event.key === 'Escape') {
                this[openProp] = false;
                return;
            }

            if (!this[openProp] || !Array.isArray(items) || items.length === 0) {
                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                this[indexProp] = (this[indexProp] + 1) % items.length;
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                this[indexProp] = (this[indexProp] - 1 + items.length) % items.length;
            } else if (event.key === 'Enter') {
                const chosen = items[this[indexProp]] ?? items[0];
                if (chosen) {
                    event.preventDefault();
                    onSelect.call(this, chosen);
                }
            }
        },
    };
}

const registerLocationPicker = () => {
    if (window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('relooLocationPicker', createLocationPicker);
    }
};

window.relooLocationPicker = createLocationPicker;
document.addEventListener('alpine:init', registerLocationPicker);
registerLocationPicker();
