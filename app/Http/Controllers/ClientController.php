<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Contracts\View\View;

class ClientController extends Controller
{
    public function __invoke(): View
    {
        return view('clients', [
            'clients' => Client::active()->with('industry')->get(),
        ]);
    }
}
