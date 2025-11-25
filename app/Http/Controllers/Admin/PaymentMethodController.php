<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\PaymentMethod;

class PaymentMethodController extends Controller
{
    // REMOVE the constructor completely

    /**
     * Show edit page for a payment method by key (e.g. 'gcash').
     */
    public function edit($key)
    {
        $method = PaymentMethod::where('key', $key)->firstOrFail();
        return view('admin.payment_methods.edit', compact('method'));
    }

    /**
     * Update payment method (name/qr/active).
     */
    public function update(Request $request, $key)
    {
        $method = PaymentMethod::where('key', $key)->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'qr_image' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
            'active' => ['nullable', Rule::in(['0','1'])],
        ]);

        $method->name = $request->input('name', $method->name);
        $method->active = $request->has('active') ? (bool) $request->active : $method->active;

        if ($request->hasFile('qr_image')) {
            if ($method->qr_path && Storage::disk('public')->exists($method->qr_path)) {
                Storage::disk('public')->delete($method->qr_path);
            }
            $path = $request->file('qr_image')->store('payment_qr', 'public');
            $method->qr_path = $path;
        }

        $method->save();

        return back()->with('success', 'Payment method updated successfully.');
    }
}
