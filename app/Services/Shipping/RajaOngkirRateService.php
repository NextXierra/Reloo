<?php

namespace App\Services\Shipping;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class RajaOngkirRateService
{
    private string $apiKey;

    private string $baseUrl;

    private int $originId;

    private int $timeout;

    private bool $verifySsl;

    public function __construct()
    {
        $this->apiKey = trim((string) config('services.rajaongkir.api_key', ''));
        $this->baseUrl = rtrim((string) config('services.rajaongkir.base_url', 'https://rajaongkir.komerce.id/api/v1'), '/');
        $this->originId = (int) config('services.rajaongkir.origin_id', 17473);
        $this->timeout = (int) config('services.rajaongkir.timeout', 10);
        $this->verifySsl = (bool) config('services.rajaongkir.verify_ssl', true);
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function searchDestinations(string $query, int $limit = 10): array
    {
        $cleanQuery = trim($query);
        if (! $this->isConfigured() || mb_strlen($cleanQuery) < 3) {
            return [];
        }

        $cacheKey = 'ro_dest_v2_'.md5(Str::lower($cleanQuery)."_{$limit}");
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        try {
            $response = $this->client()->get("{$this->baseUrl}/destination/domestic-destination", [
                'search' => $cleanQuery,
                'limit' => $limit,
                'offset' => 0,
            ]);

            if ($response->successful()) {
                $data = $response->json('data');
                if (is_array($data) && $data !== []) {
                    Cache::put($cacheKey, array_values($data), now()->addHours(24));

                    return array_values($data);
                }
            }

            Log::warning('RajaOngkir destination search returned non-success', [
                'status' => $response->status(),
                'query' => $cleanQuery,
            ]);
        } catch (Throwable $e) {
            Log::warning('RajaOngkir destination search failed: '.$e->getMessage(), [
                'query' => $cleanQuery,
            ]);
        }

        return [];
    }

    public function resolveDestinationId(?string $postalCode, ?string $districtName, string $cityName): ?int
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $postal = preg_replace('/\D+/', '', (string) $postalCode);
        $district = trim((string) $districtName);
        $city = trim($cityName);

        $lookupKey = 'ro_resolve_dest_'.md5("{$postal}|".Str::lower($district).'|'.Str::lower($city));
        $cachedId = Cache::get($lookupKey);
        if (is_int($cachedId) && $cachedId > 0) {
            return $cachedId;
        }

        $candidates = array_values(array_filter(array_unique([
            strlen($postal) === 5 ? $postal : null,
            trim("{$district} {$city}") !== '' ? trim("{$district} {$city}") : null,
            $city !== '' ? $city : null,
        ])));

        foreach ($candidates as $query) {
            $results = $this->searchDestinations($query, 5);
            if ($results !== []) {
                $id = (int) ($results[0]['id'] ?? 0);
                if ($id > 0) {
                    Cache::put($lookupKey, $id, now()->addHours(24));

                    return $id;
                }
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $couriers
     * @return list<array{
     *     courier_code: string,
     *     courier_service: string,
     *     label: string,
     *     cost: int,
     *     etd: string,
     *     formatted_cost: string,
     *     is_live: bool
     * }>
     */
    public function calculateDomesticRates(
        int $destinationId,
        int $weightGrams,
        array $couriers = ['jne', 'sicepat', 'jnt']
    ): array {
        if (! $this->isConfigured() || $destinationId <= 0) {
            return [];
        }

        $weight = max(1, $weightGrams);
        $normalizedCouriers = array_values(array_unique(array_map(
            fn (string $code): string => Str::lower(trim($code)),
            $couriers
        )));

        $cacheKey = 'ro_rates_v2_'.md5("{$this->originId}_{$destinationId}_{$weight}_".implode(',', $normalizedCouriers));
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        $priorityOrder = ['REG', 'EZ', 'SIUNT', 'CTC', 'BEST', 'YES'];
        $collected = [];
        $seenKeys = [];

        $responses = Http::pool(function (Pool $pool) use ($normalizedCouriers, $destinationId, $weight): array {
            return array_map(
                fn (string $courierCode) => $pool->as($courierCode)
                    ->withHeaders([
                        'key' => $this->apiKey,
                        'Accept' => 'application/json',
                    ])
                    ->timeout($this->timeout)
                    ->withOptions([
                        'verify' => $this->verifySsl,
                    ])
                    ->asForm()
                    ->post("{$this->baseUrl}/calculate/domestic-cost", [
                        'origin' => $this->originId,
                        'destination' => $destinationId,
                        'weight' => $weight,
                        'courier' => $courierCode,
                    ]),
                $normalizedCouriers
            );
        });

        foreach ($normalizedCouriers as $courierCode) {
            $response = $responses[$courierCode] ?? null;

            if ($response instanceof Throwable) {
                Log::warning('RajaOngkir domestic cost failed: '.$response->getMessage(), [
                    'courier' => $courierCode,
                    'destination_id' => $destinationId,
                ]);

                continue;
            }

            if (! $response instanceof Response || ! $response->successful()) {
                Log::warning('RajaOngkir domestic cost returned non-success', [
                    'status' => $response instanceof Response ? $response->status() : null,
                    'courier' => $courierCode,
                    'destination_id' => $destinationId,
                ]);

                continue;
            }

            $items = $response->json('data');
            if (! is_array($items) || $items === []) {
                continue;
            }

            $courierRates = [];
            foreach ($items as $item) {
                $serviceCode = strtoupper(trim((string) ($item['service'] ?? 'REG')));
                $cost = (int) round((float) ($item['cost'] ?? 0));
                if ($serviceCode === '' || $cost <= 0) {
                    continue;
                }

                $dedupKey = $courierCode.':'.$serviceCode;
                if (isset($seenKeys[$dedupKey])) {
                    continue;
                }
                $seenKeys[$dedupKey] = true;

                $courierLabel = $this->courierDisplayName($courierCode, (string) ($item['name'] ?? ''));

                $courierRates[] = [
                    'courier_code' => $courierCode,
                    'courier_service' => $serviceCode,
                    'label' => trim("{$courierLabel} {$serviceCode}"),
                    'cost' => $cost,
                    'etd' => $this->formatEtd((string) ($item['etd'] ?? '')),
                    'formatted_cost' => 'Rp '.number_format($cost, 0, ',', '.'),
                    'is_live' => true,
                ];
            }

            usort($courierRates, function (array $a, array $b) use ($priorityOrder): int {
                $idxA = array_search($a['courier_service'], $priorityOrder, true);
                $idxB = array_search($b['courier_service'], $priorityOrder, true);
                $rankA = $idxA === false ? 99 : $idxA;
                $rankB = $idxB === false ? 99 : $idxB;

                return $rankA !== $rankB ? $rankA <=> $rankB : $a['cost'] <=> $b['cost'];
            });

            foreach (array_slice($courierRates, 0, 2) as $picked) {
                $collected[] = $picked;
            }
        }

        usort($collected, fn (array $a, array $b): int => $a['cost'] <=> $b['cost']);

        if ($collected !== []) {
            Cache::put($cacheKey, $collected, now()->addMinutes(60));
        }

        return $collected;
    }

    private function client(): PendingRequest
    {
        return Http::withHeaders([
            'key' => $this->apiKey,
            'Accept' => 'application/json',
        ])
            ->timeout($this->timeout)
            ->withOptions([
                'verify' => $this->verifySsl,
            ]);
    }

    private function courierDisplayName(string $code, string $apiName): string
    {
        return match ($code) {
            'jne' => 'JNE',
            'sicepat' => 'SiCepat',
            'jnt' => 'J&T',
            'anteraja' => 'AnterAja',
            default => $apiName !== '' ? $apiName : strtoupper($code),
        };
    }

    private function formatEtd(string $etd): string
    {
        $clean = trim($etd);
        if ($clean === '') {
            return '2–3 hari';
        }

        $normalized = str_ireplace(['days', 'day'], 'hari', $clean);
        $normalized = str_replace('-', '–', $normalized);

        if (! Str::contains(Str::lower($normalized), ['hari', 'jam'])) {
            $normalized .= ' hari';
        }

        return $normalized;
    }
}
