<?php

namespace App\Http\Controllers;

use App\Services\Shipping\LocationSuggestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationSuggestionController extends Controller
{
    public function search(Request $request, LocationSuggestionService $locations): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        if (mb_strlen($search) < 1) {
            return response()->json(['data' => []]);
        }

        $limit = max(1, min(20, (int) $request->query('limit', 10)));

        return response()->json([
            'data' => $locations->searchLocations($search, $limit),
        ]);
    }

    public function districts(Request $request, LocationSuggestionService $locations): JsonResponse
    {
        $cityCode = $request->query('city_code');
        $city = $request->query('city');
        $province = $request->query('province');

        return response()->json([
            'data' => $locations->getDistricts(
                is_string($cityCode) ? $cityCode : null,
                is_string($city) ? $city : null,
                is_string($province) ? $province : null,
            ),
        ]);
    }

    public function postalCodes(Request $request, LocationSuggestionService $locations): JsonResponse
    {
        $district = trim((string) $request->query('district', ''));
        if ($district === '') {
            return response()->json(['data' => []]);
        }

        $city = $request->query('city');

        return response()->json([
            'data' => $locations->getPostalCodes(
                $district,
                is_string($city) ? $city : null,
            ),
        ]);
    }
}
