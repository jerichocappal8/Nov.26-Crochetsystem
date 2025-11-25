<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Customer;

class SharedLoginController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle login logic
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check if admin
        $admin = Admin::where('email', $request->email)->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            Auth::guard('admin')->login($admin);
            return redirect('/admin/dashboard');
        }

        // Check if customer
        $customer = Customer::where('email', $request->email)->first();
        if ($customer && Hash::check($request->password, $customer->password)) {
            Auth::login($customer); // Default 'web' guard
            return redirect('/home');
        }

        // If login fails
        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    // Handle logout logic
    public function logout(Request $request)
    {
        // Logout logic for admin
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        // Logout logic for customer
        if (Auth::check()) {
            Auth::logout();
        }

        // Redirect to home after logging out
        return redirect('/');
    }
}
