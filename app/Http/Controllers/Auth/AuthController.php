<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Login form view show karne ke liye
    public function showLoginForm()
    {
        return view('auth.login'); // Yeh wahi blade file hai jo aapne share ki thi
    }

    // Login logic handle karne ke liye
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // 'admin' guard ke zariye credentials verify karna
        if (Auth::guard('admin')->attempt($request->only('username', 'password'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Welcome back, Admin!');
        }

        // Agar login fail ho jaye
        return back()->withErrors([
            'username' => 'Invalid username or password.',
        ])->withInput($request->only('username'));
    }

    // Logout karne ke liye
    public function logout(Request $request)
{
    // 1. Admin guard logout
    Auth::guard('admin')->logout();

    // 2. Kill session
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // 3. Redirect to login with no-cache headers
    return redirect()->route('login')
        ->with('success', 'Logged out successfully.')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
}
}
