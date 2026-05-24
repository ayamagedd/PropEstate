<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && isset($user->is_active) && !$user->is_active) {
            return back()->withErrors([
                'email' => 'Your account has been suspended. Please contact support.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            Log::info("User #{" . auth()->id() . "} logged in from IP: " . $request->ip());

            if (auth()->user()->is_admin) {
                return redirect()->intended('/admin');
            }

            return redirect()->intended('/dashboard');
        }

        Log::warning("Failed login attempt for email: {$credentials['email']} from IP: {$request->ip()}");

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255|regex:/^[\pL\s\-]+$/u',
            'email'    => 'required|email:rfc,dns|unique:users,email|max:255',
            'password' => ['required', 'confirmed', Password::min(8)
                                ->letters()
                                ->mixedCase()
                                ->numbers()
                                ->uncompromised()],
        ]);

        $user = User::create([
            'name'      => strip_tags($validated['name']),
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'is_active' => true,
        ]);


        $user->forceFill([
            'role'     => 'buyer',
            'is_admin' => false,
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        Log::info("New user registered: #{$user->id} ({$user->email})");

        return redirect('/dashboard')->with('success', 'Welcome to PropEstate!');
    }

    public function logout(Request $request)
    {
        Log::info("User #{" . auth()->id() . "} logged out.");

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }

    public function showBecomeAgent()
    {
        $u = auth()->user();

        if ($u->is_admin || $u->role === 'agent') {
            return redirect()->route('dashboard')->with('info', 'You are already an agent or admin.');
        }

        $hasApplied = auth()->user()->agent_application !== null;

        return view('auth.become-agent', compact('hasApplied'));
    }

    public function applyBecomeAgent(Request $request)
    {
        $u = auth()->user();
        // NULL role (legacy accounts) is treated as buyer.  Admins and
        // already-promoted agents are the only ones blocked.
        if ($u->is_admin || $u->role === 'agent') {
            return redirect()->route('dashboard')->with('info', 'You are already an agent or admin.');
        }

        $request->validate([
            'agency_name'    => 'required|string|max:255',
            'license_number' => 'required|string|max:100',
            'phone'          => 'required|string|max:30',
            'coverage_areas' => 'required|string|max:500',
        ]);

        auth()->user()->update([
            'agent_application' => json_encode([
                'agency_name'    => $request->agency_name,
                'license_number' => $request->license_number,
                'phone'          => $request->phone,
                'coverage_areas' => $request->coverage_areas,
                'applied_at'     => now()->toDateTimeString(),
            ]),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Your agent application has been submitted. You will be notified once reviewed.');
    }
}