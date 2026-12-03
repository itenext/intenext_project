<?php

namespace App\Http\Middleware;

use App\Support\AdminAccess;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $valid = $user
            && (bool) $user->is_active
            && array_key_exists((string) $user->role, AdminAccess::ROLES);

        if (! $valid) {
            // A deactivated or invalid user is logged out immediately.
            if ($user) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect()->guest(route('admin.login'));
        }

        $response = $next($request);

        // Admin pages are never cached, so the Back button after logout shows nothing.
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
