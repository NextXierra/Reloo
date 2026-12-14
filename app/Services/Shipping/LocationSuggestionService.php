<?php

namespace App\Services\Shipping;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class LocationSuggestionService
{
    /** @var list<array{code: string, name: string, aliases: list<string>, cities: list<array{code: string, name: string}>}>|null */
    private static ?array $cachedRegions = null;

    public function __construct(
        private readonly RajaOngkirRateService $rajaOngkir,
    ) {}

    /**
     * Format ALL-CAPS location strings (e.g. from RajaOngkir) to clean Indonesian Title Case.
     */
    public static function formatName(string $raw): string
    {
        $clean = trim($raw);
        if ($clean === '' || $clean === '-') {
            return '';
        }

        if (mb_strtoupper($clean, 'UTF-8') === $clean && mb_strtolower($clean, 'UTF-8') !== $clean) {
            $titled = mb_convert_case($clean, MB_CASE_TITLE, 'UTF-8');
            foreach (['DKI', 'DI', 'NTB', 'NTT', 'NAD', 'II', 'III'] as $acronym) {
                $pattern = '/\b'.preg_quote(mb_convert_case($acronym, MB_CASE_TITLE, 'UTF-8'), '/').'\b/u';
                $titled = (string) preg_replace($pattern, $acronym, $titled);
            }

            return $titled;
        }

        return $clean;
    }

    /**
     * Load bundled Indonesian provinces and cities from database/data/indonesia_regions.json.
     *
     * @return list<array{code: string, name: string, aliases: list<string>, cities: list<array{code: string, name: string}>}>
     */
    public function regions(): array
    {
        if (self::$cachedRegions !== null) {
            return self::$cachedRegions;
        }

        $path = database_path('data/indonesia_regions.json');
        if (! is_file($path)) {
            return self::$cachedRegions = [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        self::$cachedRegions = is_array($decoded) ? array_values($decoded) : [];

        return self::$cachedRegions;
    }

    /**
     * Resolve Kemendagri city code (e.g. "31.74") from a city name and optional province name.
     */
    public function findCityCode(?string $cityName, ?string $provinceName = null): ?string
    {
        $cleanCity = Str::lower(trim((string) $cityName));
        if ($cleanCity === '') {
            return null;
        }

        $strippedCity = self::stripCityPrefix($cleanCity);
        $cleanProvince = Str::lower(trim((string) $provinceName));
        $regions = $this->regions();

        $searchGroups = [];
        if ($cleanProvince !== '') {
            $matchingProvinces = array_values(array_filter($regions, function (array $province) use ($cleanProvince): bool {
                if (Str::lower($province['name']) === $cleanProvince || str_contains(Str::lower($province['name']), $cleanProvince)) {
                    return true;
                }

                foreach ($province['aliases'] ?? [] as $alias) {
                    if (Str::lower((string) $alias) === $cleanProvince) {
                        return true;
                    }
                }

                return false;
            }));

            if ($matchingProvinces !== []) {
                $searchGroups[] = $matchingProvinces;
            }
        }
        $searchGroups[] = $regions;

        foreach ($searchGroups as $group) {
            foreach ($group as $province) {
                foreach ($province['cities'] ?? [] as $city) {
                    if (Str::lower($city['name']) === $cleanCity) {
                        return $city['code'];
                    }
                }
            }

            foreach ($group as $province) {
                foreach ($province['cities'] ?? [] as $city) {
                    if (self::stripCityPrefix(Str::lower($city['name'])) === $strippedCity) {
                        return $city['code'];
                    }
                }
            }

            $substringMatches = [];
            foreach ($group as $province) {
                foreach ($province['cities'] ?? [] as $city) {
                    $nameLower = Str::lower($city['name']);
                    if (str_contains($nameLower, $strippedCity) || str_contains($strippedCity, self::stripCityPrefix($nameLower))) {
                        $substringMatches[] = $city['code'];
                    }
                }
            }

            if (count($substringMatches) === 1) {
                return $substringMatches[0];
            }
        }

        return null;
    }

    /**
     * Search Indonesian cities/provinces (1+ chars locally) merged with RajaOngkir destinations (3+ chars).
     *
     * @return list<array{
     *     type: string,
     *     destination_id: int|null,
     *     city_code: string|null,
     *     province_code: string|null,
     *     label: string,
     *     sublabel: string,
     *     province_name: string,
     *     city_name: string,
     *     district_name: string,
     *     postal_code: string
     * }>
     */
    public function searchLocations(string $query, int $limit = 10): array
    {
        $clean = trim($query);
        if (mb_strlen($clean) < 1) {
            return [];
        }

        $needle = Str::lower($clean);
        $isNumeric = ctype_digit($clean);
        $candidates = [];

        foreach ($this->regions() as $province) {
            $provName = $province['name'];
            $provLower = Str::lower($provName);
            $aliases = array_map(fn (string $a): string => Str::lower($a), $province['aliases'] ?? []);

            $provMatches = str_contains($provLower, $needle)
                || collect($aliases)->contains(fn (string $alias): bool => str_contains($alias, $needle));

            foreach ($province['cities'] ?? [] as $city) {
                $cityName = $city['name'];
                $cityLower = Str::lower($cityName);
                $strippedLower = self::stripCityPrefix($cityLower);

                $score = null;
                if ($cityLower === $needle || $strippedLower === $needle) {
                    $score = 95;
                } elseif (str_starts_with($cityLower, $needle) || str_starts_with($strippedLower, $needle)) {
                    $score = 85;
                } elseif (str_contains($cityLower, $needle) || $provMatches) {
                    $score = 60;
                }

                if ($score !== null) {
                    $candidates[] = [
                        'score' => $score,
                        'item' => [
                            'type' => 'city',
                            'destination_id' => null,
                            'city_code' => $city['code'],
                            'province_code' => $province['code'],
                            'label' => "{$cityName}, {$provName}",
                            'sublabel' => $provName,
                            'province_name' => $provName,
                            'city_name' => $cityName,
                            'district_name' => '',
                            'postal_code' => '',
                        ],
                    ];
                }
            }
        }

        if (mb_strlen($clean) >= 3 && $this->rajaOngkir->isConfigured()) {
            $remoteItems = $this->rajaOngkir->searchDestinations($clean, $limit);
            foreach ($remoteItems as $remote) {
                $provName = self::formatName((string) ($remote['province_name'] ?? ''));
                $cityName = self::formatName((string) ($remote['city_name'] ?? ''));
                $districtName = self::formatName((string) ($remote['district_name'] ?? ''));
                $subdistrictName = self::formatName((string) ($remote['subdistrict_name'] ?? ''));
                $postalCode = trim((string) ($remote['zip_code'] ?? ($remote['postal_code'] ?? '')));

                $effectiveDistrict = $districtName !== '' ? $districtName : $subdistrictName;
                if ($cityName === '' && $effectiveDistrict === '') {
                    continue;
                }

                $labelParts = array_values(array_unique(array_filter([
                    $subdistrictName !== '' && Str::lower($subdistrictName) !== Str::lower($effectiveDistrict) ? $subdistrictName : null,
                    $effectiveDistrict !== '' ? $effectiveDistrict : null,
                    $cityName !== '' ? $cityName : null,
                ])));

                $label = $labelParts !== []
                    ? implode(', ', $labelParts)
                    : self::formatName((string) ($remote['label'] ?? ''));
                $sublabel = trim($provName.($postalCode !== '' ? " · {$postalCode}" : ''));

                $districtLower = Str::lower($effectiveDistrict);
                $subdistrictLower = Str::lower($subdistrictName);
                $cityLower = Str::lower($cityName);
                $strippedCityLower = self::stripCityPrefix($cityLower);

                if ($isNumeric && $postalCode !== '' && str_starts_with($postalCode, $clean)) {
                    $score = 100;
                } elseif (
                    ($districtLower !== '' && str_starts_with($districtLower, $needle))
                    || ($subdistrictLower !== '' && str_starts_with($subdistrictLower, $needle))
                    || ($cityLower !== '' && (str_starts_with($cityLower, $needle) || str_starts_with($strippedCityLower, $needle)))
                ) {
                    $score = 90;
                } else {
                    $score = 70;
                }

                $destId = (int) ($remote['id'] ?? 0);

                $candidates[] = [
                    'score' => $score,
                    'item' => [
                        'type' => 'destination',
                        'destination_id' => $destId > 0 ? $destId : null,
                        'city_code' => $this->findCityCode($cityName, $provName),
                        'province_code' => null,
                        'label' => $label,
                        'sublabel' => $sublabel,
                        'province_name' => $provName,
                        'city_name' => $cityName,
                        'district_name' => $effectiveDistrict,
                        'postal_code' => $postalCode,
                    ],
                ];
            }
        }

        usort($candidates, function (array $a, array $b): int {
            if ($a['score'] !== $b['score']) {
                return $b['score'] <=> $a['score'];
            }

            $strippedA = self::stripCityPrefix(Str::lower($a['item']['city_name']));
            $strippedB = self::stripCityPrefix(Str::lower($b['item']['city_name']));
            if ($strippedA !== $strippedB) {
                return strcmp($strippedA, $strippedB);
            }

            $isKotaA = str_starts_with(Str::lower($a['item']['city_name']), 'kota ');
            $isKotaB = str_starts_with(Str::lower($b['item']['city_name']), 'kota ');
            if ($isKotaA !== $isKotaB) {
                return $isKotaA ? -1 : 1;
            }

            return strcmp($a['item']['label'], $b['item']['label']);
        });

        $results = [];
        $seen = [];
        foreach ($candidates as $candidate) {
            $item = $candidate['item'];
            $dedupKey = Str::lower(implode('|', [
                $item['province_name'],
                $item['city_name'],
                $item['district_name'],
                $item['postal_code'],
            ]));

            if (isset($seen[$dedupKey])) {
                continue;
            }
            $seen[$dedupKey] = true;
            $results[] = $item;

            if (count($results) >= $limit) {
                break;
            }
        }

        return $results;
    }

    /**
     * Fetch districts (kecamatan) for a city via wilayah.id, cached for 30 days.
     *
     * @return list<array{code: string, name: string}>
     */
    public function getDistricts(?string $cityCode = null, ?string $cityName = null, ?string $provinceName = null): array
    {
        $resolvedCode = trim((string) $cityCode);
        if (! preg_match('/^\d{2}\.\d{2}$/', $resolvedCode)) {
            $resolvedCode = (string) ($this->findCityCode($cityName, $provinceName) ?? '');
        }

        if (! preg_match('/^\d{2}\.\d{2}$/', $resolvedCode)) {
            return [];
        }

        $cacheKey = 'wilayah_districts_v1_'.$resolvedCode;
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        try {
            $response = Http::acceptJson()
                ->timeout(8)
                ->withOptions([
                    'verify' => (bool) config('services.rajaongkir.verify_ssl', true),
                ])
                ->get("https://wilayah.id/api/districts/{$resolvedCode}.json");

            if ($response->successful()) {
                $raw = $response->json('data');
                if (is_array($raw)) {
                    $districts = [];
                    foreach ($raw as $item) {
                        $code = trim((string) ($item['code'] ?? ''));
                        $name = trim((string) ($item['name'] ?? ''));
                        if ($code !== '' && $name !== '') {
                            $districts[] = [
                                'code' => $code,
                                'name' => $name,
                            ];
                        }
                    }

                    usort($districts, fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

                    if ($districts !== []) {
                        Cache::put($cacheKey, $districts, now()->addDays(30));
                    }

                    return $districts;
                }
            }

            Log::warning('Wilayah.id districts lookup returned non-success', [
                'status' => $response->status(),
                'city_code' => $resolvedCode,
            ]);
        } catch (Throwable $e) {
            Log::warning('Wilayah.id districts lookup failed: '.$e->getMessage(), [
                'city_code' => $resolvedCode,
            ]);
        }

        return [];
    }

    /**
     * Lookup optional postal codes for a district via RajaOngkir destination search.
     *
     * @return list<array{postal_code: string, subdistrict_name: string}>
     */
    public function getPostalCodes(string $districtName, ?string $cityName = null): array
    {
        $cleanDistrict = trim($districtName);
        $cleanCity = trim((string) $cityName);
        if ($cleanDistrict === '' || ! $this->rajaOngkir->isConfigured()) {
            return [];
        }

        $query = trim("{$cleanDistrict} {$cleanCity}");
        $results = $this->rajaOngkir->searchDestinations($query, 10);
        if ($results === []) {
            return [];
        }

        $unique = [];
        foreach ($results as $item) {
            $postal = trim((string) ($item['zip_code'] ?? ($item['postal_code'] ?? '')));
            if ($postal === '') {
                continue;
            }

            $subdistrict = self::formatName((string) ($item['subdistrict_name'] ?? ''));
            $district = self::formatName((string) ($item['district_name'] ?? ''));
            $label = $subdistrict !== '' ? $subdistrict : $district;

            if (! isset($unique[$postal])) {
                $unique[$postal] = [
                    'postal_code' => $postal,
                    'subdistrict_name' => $label,
                ];
            }
        }

        return array_values($unique);
    }

    private static function stripCityPrefix(string $lowercaseName): string
    {
        return trim((string) preg_replace('/^(kota|kabupaten|kab\.?)\s+/u', '', $lowercaseName));
    }
}
