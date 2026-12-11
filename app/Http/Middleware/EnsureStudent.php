<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('student');
        $student = $guard->user();

        // A deactivated student is signed out on the very next click.
        if (! $student || ! $student->is_active) {
            if ($student) {
                $guard->logout();
                $request->session()->regenerateToken();
            }

            return redirect()->guest(route('student.login'));
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
