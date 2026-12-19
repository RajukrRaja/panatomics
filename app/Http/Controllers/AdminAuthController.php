<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function create(Request $request)
    {
        if ($request->user()?->role === 'admin' && $request->user()->status === 'active') {
            return redirect()->route('admin.dashboard');
        }

        return response()->view('auth.admin-login', [
            'signedIn' => $request->user() !== null,
        ])->header('Cache-Control', 'no-store, private')
          ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function store(Request $request)
    {
        if ($request->user()) {
            if ($request->user()->role === 'admin' && $request->user()->status === 'active') {
                return redirect()->route('admin.dashboard');
            }
            abort(403, 'Sign out of your current account before using administrator sign-in.');
        }

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:1024'],
        ]);

        // Authenticate only active administrator records; never promote a user.
        if (!Auth::guard('web')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'admin',
            'status' => 'active',
        ], false)) {
            throw ValidationException::withMessages([
                'email' => 'The administrator credentials are incorrect or access is unavailable.',
            ]);
        }

        $request->session()->regenerate();
        $request->user()->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        // Use a known protected destination instead of an arbitrary intended URL.
        $request->session()->forget('url.intended');

        return redirect()->route('admin.dashboard');
    }
}
