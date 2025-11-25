<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;

class CustomersController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->get('q', ''));

        $customers = Customer::query()
            ->when($q, fn($qq) => $qq->where(fn($w) =>
                $w->where('name', 'like', "%$q%")
                  ->orWhere('email', 'like', "%$q%")
            ))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'q'));
    }

    public function show(Customer $customer)
    {
        // Fetch recent orders with payment relationship
        $orders = Order::with('payment')
            ->where('customer_id', $customer->id)
            ->latest()
            ->take(20)
            ->get();

        $ordersCount = $orders->count();
        $totalSpent  = $this->sumCustomerSpent($customer->id);

        // Build address from split fields first
        $parts = [
            $customer->house_number,
            $customer->street,
            $customer->barangay,
            $customer->city,
            $customer->province,
            $customer->postal_code,
        ];

        $parts = array_filter(array_map(fn($p) => trim((string)$p), $parts));
        $address = $parts ? implode(', ', $parts) : null;

        // fallback to profile address or last order shipping address
        $address = $address
            ?? $customer->address
            ?? Order::where('customer_id', $customer->id)->latest()->value('shipping_address');

        return view('admin.customers.show', compact(
            'customer', 'orders', 'ordersCount', 'totalSpent', 'address'
        ));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $r, Customer $customer)
    {
        $data = $r->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customer->id)],
            'password'     => ['nullable', 'string', 'min:6'],
            'phone'        => ['nullable', 'string', 'max:40'],
            'address'      => ['nullable', 'string', 'max:500'],
            'house_number' => ['nullable', 'string', 'max:255'],
            'street'       => ['nullable', 'string', 'max:255'],
            'barangay'     => ['nullable', 'string', 'max:255'],
            'city'         => ['nullable', 'string', 'max:255'],
            'province'     => ['nullable', 'string', 'max:255'],
            'postal_code'  => ['nullable', 'string', 'max:20'],
        ]);

        // Update fields
        $customer->name         = $data['name'];
        $customer->email        = $data['email'];
        $customer->phone        = $data['phone'] ?? null;
        $customer->address      = $data['address'] ?? null;
        $customer->house_number = $data['house_number'] ?? null;
        $customer->street       = $data['street'] ?? null;
        $customer->barangay     = $data['barangay'] ?? null;
        $customer->city         = $data['city'] ?? null;
        $customer->province     = $data['province'] ?? null;
        $customer->postal_code  = $data['postal_code'] ?? null;

        if (!empty($data['password'])) {
            $customer->password = Hash::make($data['password']);
        }

        $customer->save();

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('admin.customers.index');
    }

    /**
     * Sum customer spent and return a float in PESOS (rounded to 2 decimals).
     */
    private function sumCustomerSpent(int $customerId): float
    {
        $candidateCols = ['payment_amount', 'amount', 'total_amount', 'amount_paid', 'value', 'amount_cents'];

        if (Schema::hasTable('payments')) {
            foreach ($candidateCols as $col) {
                if (!Schema::hasColumn('payments', $col)) continue;

                $query = Payment::whereHas('order', fn($q) => $q->where('customer_id', $customerId));
                $sum = (float) $query->sum($col);
                $avg = (float) $query->avg($col);

                if ($sum === 0.0) continue;

                if ($col === 'amount_cents') {
                    return round($sum / 100, 2);
                }

                if ($avg >= 1000) {
                    $sum = $sum / 100;
                }

                return round($sum, 2);
            }
        }

        // fallback to orders
        if (Schema::hasColumn('orders', 'total_cents')) {
            $sum = (float) Order::where('customer_id', $customerId)->sum('total_cents') / 100;
            return round($sum, 2);
        }

        if (Schema::hasColumn('orders', 'total')) {
            $sum = (float) Order::where('customer_id', $customerId)->sum('total');
            return round($sum, 2);
        }

        return 0.0;
    }
}
