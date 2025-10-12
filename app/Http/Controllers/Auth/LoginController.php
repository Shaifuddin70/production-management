<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/**
 * Login Controller
 * 
 * This controller handles web-based authentication for the admin interface.
 * It's similar to a PHP class that manages login functionality, but with
 * Laravel's built-in authentication features and security measures.
 */
class LoginController extends Controller
{
    /**
     * Show the login form
     * 
     * This method displays the login page for admin users.
     * In vanilla PHP, this would involve creating an HTML form and session management.
     * Laravel's view system makes this much simpler and more secure.
     */
    public function showLoginForm()
    {
        // If user is already authenticated, redirect to dashboard
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle login form submission
     * 
     * This method processes the login form data and authenticates the user.
     * Laravel's authentication system handles password verification and session management.
     */
    public function login(Request $request)
    {
        // Validate the login form data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        // Get user credentials
        $credentials = $request->only('email', 'password');

        // Attempt to authenticate the user
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerate session to prevent session fixation attacks
            $request->session()->regenerate();

            // Redirect to intended page or dashboard
            return redirect()->intended(route('admin.dashboard'));
        }

        // If authentication fails, redirect back with error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle user logout
     * 
     * This method logs out the authenticated user and invalidates their session.
     * Laravel's authentication system handles session cleanup automatically.
     */
    public function logout(Request $request)
    {
        // Log out the user
        Auth::logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        // Redirect to login page
        return redirect()->route('login');
    }
}
