<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('backend.pages.auth.login'); // or 'backend.pages.login'
    }

    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user by email, mobile, or name
        $user = User::where('email', $request->username)
                    ->orWhere('mobile', $request->username)
                    ->orWhere('name', $request->username)
                    ->first();

        // Check if user exists and password matches
        if ($user && Hash::check($request->password, $user->password)) {
            
            // Check if user is active
            if (isset($user->status) && $user->status !== 'Active') {
                return back()->withErrors([
                    'username' => 'Your account is inactive. Please contact admin.'
                ])->withInput();
            }

            // Login the user
            Auth::login($user, $request->filled('remember'));
            
            // Regenerate session
            $request->session()->regenerate();

            // Redirect to intended page or dashboard
            return redirect()->intended(route('dashboard'))->with('success', 'Welcome back!');
        }

        // Return error
        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}