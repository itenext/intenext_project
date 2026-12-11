<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $lines = app()->isProduction()
            ? [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /student',
                '',
                'Sitemap: ' . rtrim((string) config('app.url'), '/') . '/sitemap.xml',
            ]
            : [
                // Local and staging copies must never be indexed.
                'User-agent: *',
                'Disallow: /',
            ];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
