<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // GET /register: just show the form.
    public function showRegister()
    {
        return view('auth.register'); // resources/views/auth/register.blade.php
    }

    // POST /register: validate, save, log in, redirect.
    public function register(Request $request)
    {
        // If validation fails, Laravel redirects BACK to the form automatically,
        // with the errors ($errors in Blade) and the old input (old()) in the session.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // must match password_confirmation
        ]);

        // The 'hashed' cast on User::password bcrypt-hashes the password on save.
        // 'role' is not set here, so the DB default 'user' applies.
        $user = User::create($validated);

        // Log the new user in straight away (puts their id in the session).
        Auth::login($user);

        // New session id after a privilege change: prevents session fixation.
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    // GET /login: just show the form.
    public function showLogin()
    {
        return view('auth.login');
    }

    // POST /login: check the credentials.
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Auth::attempt() looks the user up by email, compares the password with
        // Hash::check() (bcrypt) and, if it matches, logs them in. Returns true/false.
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // new session id (session fixation)

            // intended() goes to the page the user originally asked for
            // (e.g. /home before being bounced to /login), or /home by default.
            return redirect()->intended(route('home'));
        }

        // Wrong email or password: go back to the form with one generic error,
        // keeping the email but NOT the password. Don't reveal which part was wrong.
        return back()
            ->withErrors(['email' => 'These credentials do not match our records.'])
            ->onlyInput('email');
    }

    // POST /logout: always a POST with @csrf, never a GET link.
    public function logout(Request $request)
    {
        Auth::logout();                          // forget the user
        $request->session()->invalidate();       // throw away the whole session
        $request->session()->regenerateToken();  // new CSRF token

        // with() stores a one-time "flash" message, shown by the layout.
        return redirect()->route('login')->with('status', 'You have been logged out.');
    }
}
