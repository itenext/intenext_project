<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class TeamController extends Controller
{
    public function __invoke(): View
    {
        return view('team', [
            'team' => TeamMember::active()->get(),
        ]);
    }
}
