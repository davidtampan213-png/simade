<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CapabilityMiddleware
{
    /**
     * Ensure the authenticated user has the required domain capability.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $capability): Response
    {
        if (!in_array($capability, ['mahasiswa', 'dosen'], true)) {
            abort(500, 'Konfigurasi capability route tidak valid.');
        }

        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasAccess($capability)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
