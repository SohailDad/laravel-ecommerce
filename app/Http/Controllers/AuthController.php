<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show login and registration page.
     */
    public function index()
    {
        return view('frontend.pages.login-registration');
    }

    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        $validated = $request->validateWithBag('register', [
            'register_name' => ['required', 'string', 'max:255'],
            'register_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'register_password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'register_name' => 'name',
            'register_email' => 'email',
            'register_password' => 'password',
        ]);

        $user = User::create([
            'name' => $validated['register_name'],
            'email' => $validated['register_email'],
            'password' => Hash::make($validated['register_password']),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('account')
            ->with('success', 'Your account has been created successfully.');
    }

    /**
     * Login an existing user.
     */
    public function login(Request $request)
    {
        $validated = $request->validateWithBag('login', [
            'login_email' => ['required', 'email'],
            'login_password' => ['required', 'string'],
        ], [], [
            'login_email' => 'email',
            'login_password' => 'password',
        ]);

        $credentials = [
            'email' => $validated['login_email'],
            'password' => $validated['login_password'],
        ];
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()
                ->intended(route('account'))
                ->with('success', 'You have logged in successfully.');
        }

        return back()
            ->withErrors([
                'login_email' => 'The email or password is incorrect.',
            ], 'login')
            ->onlyInput('login_email');
    }

    /**
     * Logout the current user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'You have logged out successfully.');
    }
}