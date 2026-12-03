<?php

namespace App\Http\Middleware;

use App\Support\AdminAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminModule
{
    /** Usage on a route: ->middleware(AdminModule::class . ':services') */
    public function handle(Request $request, Closure $next, string $module): Response
    {
        abort_unless(AdminAccess::can($request->user(), $module), 403);

        return $next($request);
    }
}
