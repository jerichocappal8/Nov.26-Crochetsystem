<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Models\City;
use App\Models\Barangay;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Return cities/municipalities of a province.
     * @param  int  $provinceId
     */
    public function cities($provinceId): JsonResponse
    {
        // return minimal fields only to keep response small
        $cities = City::where('province_id', (int)$provinceId)
            ->orderBy('name')
            ->get(['id','name']);

        return response()->json($cities);
    }

    /**
     * Return barangays of a city/municipality.
     * @param  int  $cityId
     */
    public function barangays($cityId): JsonResponse
    {
        $barangays = Barangay::where('city_id', (int)$cityId)
            ->orderBy('name')
            ->get(['id','name']);

        return response()->json($barangays);
    }
}
