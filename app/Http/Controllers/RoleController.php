<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    /**
     * Legacy compatibility endpoint — redirects to the unified dashboard.
     * Must not write any role into the session.
     */
    public function index()
    {
        return redirect()->route('dashboard');
    }

    /**
     * Legacy compatibility endpoint — redirects to the unified dashboard.
     * Must not write any role into the session.
     */
    public function setRole(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return redirect()->route('dashboard');
    }
}
