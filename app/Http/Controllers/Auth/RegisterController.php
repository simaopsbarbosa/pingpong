<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Show the user registration form.
     */
    public function showRegistrationForm(): View
    {
        // Render the registration view.
        return view('pages.auth.register');
    }

    /**
     * Handle a new user registration request.
     *
     * This method:
     * - Validates the registration input data.
     * - Creates a new user with a hashed password.
     * - Logs the user in automatically after registration.
     * - Regenerates the session to prevent fixation attacks.
     * - Redirects the user to the feed page with a success message.
     */
    public function register(Request $request)
    {
        // Validate registration input.
        $request->validate([
            'username' => 'required|string|max:250|unique:users',
            'email' => 'required|email|max:250|unique:users',
            'password' => 'required|confirmed|min:8',
            'displayName' => 'nullable|string|max:250',
        ]);

        // Create the new user.
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'display_name' => $request->displayName ?? $request->username,
            'reputation' => 0,
            'role' => 'Member',
        ]);

        // Login the user.
        Auth::login($user);

        // Regenerate session for security (protection against session fixation).
        $request->session()->regenerate();

        // Redirect to profile page with a success message.
        return redirect()->route('profile')
            ->withSuccess('Welcome! Complete your profile to get started.');
    }
}
