<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class CustomerAuthController extends Controller
{
    protected array $allowedPangasinanCities = [
        'Binalonan',
        'Laoac',
        'Manaoag',
        'Pozorrubio',
        'Urdaneta City',
        'Villasis',
        'Asingan',
        'Rosales',
    ];

    public function showRegisterForm()
    {
        $provinces = Province::orderBy('name')->get();

        // For convenience we pass the filtered Pangasinan cities too (optional)
        $pangasinan = Province::where('name', 'Pangasinan')->first();
        $cities = collect();
        if ($pangasinan) {
            $cities = City::where('province_id', $pangasinan->id)
                          ->whereIn('name', $this->allowedPangasinanCities)
                          ->orderBy('name')->get(['id','name']);
        }

        return view('auth.register', compact('provinces', 'cities'));
    }

    public function getCities($provinceId): JsonResponse
    {
        $province = Province::find($provinceId);
        if (! $province) return response()->json([], 200);

        if (strtolower($province->name) === 'pangasinan') {
            $cities = City::where('province_id', $province->id)
                          ->whereIn('name', $this->allowedPangasinanCities)
                          ->orderBy('name')->get(['id','name']);
        } else {
            $cities = City::where('province_id', $province->id)
                          ->orderBy('name')->get(['id','name']);
        }

        return response()->json($cities);
    }

    public function getBarangays($cityId): JsonResponse
    {
        $city = City::find($cityId);
        if (! $city) return response()->json([], 200);

        $barangays = Barangay::where('city_id', $city->id)
                             ->orderBy('name')
                             ->get(['id','name']);

        return response()->json($barangays);
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name'   => 'required|string|max:255',
            'middle_name'  => 'nullable|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|string|email|unique:customers,email',
            'password'     => 'required|string|confirmed|min:6',
            'province_id'  => 'nullable|exists:provinces,id',
            'city_id'      => 'nullable|exists:cities,id',
            'barangay_id'  => 'nullable|exists:barangays,id',
            'house_number' => 'nullable|string|max:100',
            'street'       => 'nullable|string|max:255',
            'postal_code'  => 'nullable|string|max:20',
        ]);

        // Server-side enforcement for Pangasinan
        if (! empty($data['province_id'])) {
            $province = Province::find($data['province_id']);
            if ($province && strtolower($province->name) === 'pangasinan') {
                if (! empty($data['city_id'])) {
                    $city = City::find($data['city_id']);
                    if (! $city || ! in_array($city->name, $this->allowedPangasinanCities, true)) {
                        $data['city_id'] = null;
                        $data['barangay_id'] = null;
                    }
                }
            }
        }

        $fullName = trim(
            $data['first_name'] . ' ' .
            (!empty($data['middle_name']) ? $data['middle_name'] . ' ' : '') .
            $data['last_name']
        );

        $customer = Customer::create([
            'name' => $fullName,
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'] ?? null,
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'province_id' => $data['province_id'] ?? null,
            'city_id' => $data['city_id'] ?? null,
            'barangay_id' => $data['barangay_id'] ?? null,
            'house_number' => $data['house_number'] ?? null,
            'street' => $data['street'] ?? null,
            'postal_code' => $data['postal_code'] ?? null,
        ]);

        Auth::login($customer);

        return redirect('/home');
    }
}
