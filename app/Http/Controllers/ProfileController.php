<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;

class ProfileController extends Controller
{
    protected function getAuthUser()
    {
        return auth()->user();
    }

    /**
     * Show profile page
     */
    public function show()
    {
        $user = $this->getAuthUser();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your profile.');
        }

        // refresh user from DB to ensure the latest saved IDs / names are present
        $user = $user->fresh();

        // Load provinces
        $provinces = Province::orderBy('name')->get(['id', 'name']);

        // Determine province id: prefer saved id, else look up by saved name
        $provinceId = $user->province_id ?? ($user->province ? Province::where('name', $user->province)->value('id') : null);

        // Load cities for province (if any)
        $cities = $provinceId
            ? City::where('province_id', $provinceId)->orderBy('name')->get(['id','name'])
            : collect();

        // Determine city id: prefer saved id, else match by name within the province
        $cityId = $user->city_id ?? ($user->city && $provinceId ? City::where('name', $user->city)->where('province_id', $provinceId)->value('id') : null);

        // Load barangays for the (resolved) city id
        $barangays = $cityId
            ? Barangay::where('city_id', $cityId)->orderBy('name')->get(['id','name'])
            : collect();

        return view('profile', compact('user','provinces','cities','barangays'));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        $user = $this->getAuthUser();

        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to update your profile.');
        }

        $validated = $request->validate([
            'name'         => ['required','string','max:255'],
            'email'        => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'phone'        => ['nullable','string','max:40'],

            'house_number' => ['nullable','string','max:255'],
            'street'       => ['nullable','string','max:255'],
            'postal_code'  => ['nullable','string','max:20'],

            'province_id'  => ['nullable','integer','exists:provinces,id'],
            'city_id'      => ['nullable','integer','exists:cities,id'],
            'barangay_id'  => ['nullable','integer','exists:barangays,id'],

            'province'     => ['nullable','string','max:255'],
            'city'         => ['nullable','string','max:255'],
            'barangay'     => ['nullable','string','max:255'],

            'password'     => ['nullable','string','min:6','confirmed'],
        ]);

        // Basic fields
        $user->name  = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        $user->house_number = $validated['house_number'] ?? null;
        $user->street       = $validated['street'] ?? null;
        $user->postal_code  = $validated['postal_code'] ?? null;

        // Save IDs (these are authoritative)
        $user->province_id = $validated['province_id'] ?? null;
        $user->city_id     = $validated['city_id'] ?? null;
        $user->barangay_id = $validated['barangay_id'] ?? null;

        // Save textual fallbacks, preferring DB lookups when we have IDs
        if ($user->province_id) {
            $prov = Province::find($user->province_id);
            $user->province = $prov ? $prov->name : ($validated['province'] ?? null);
        } else {
            $user->province = $validated['province'] ?? null;
        }

        if ($user->city_id) {
            $ct = City::find($user->city_id);
            $user->city = $ct ? $ct->name : ($validated['city'] ?? null);
        } else {
            $user->city = $validated['city'] ?? null;
        }

        if ($user->barangay_id) {
            $bg = Barangay::find($user->barangay_id);
            $user->barangay = $bg ? $bg->name : ($validated['barangay'] ?? null);
        } else {
            $user->barangay = $validated['barangay'] ?? null;
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // redirect to home (requested), with success message
        return redirect()->route('home')->with('success', 'Profile updated successfully.');
    }
}
