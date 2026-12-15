<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard according to the authenticated user's role.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Ensure the user is authenticated.
        if (!$user) {
            return redirect()->route('login');
        }

        // Redirect users to their respective dashboards.
        return match ($user->role) {
            'admin' => view('dashboard.admin', compact('user')),

            'staff' => view('dashboard.staff', compact('user')),

            'client' => view('dashboard.client', compact('user')),

            'user' => view('dashboard.client', compact('user')),

            default => abort(403, 'Invalid user role'),
        };
    }
}
