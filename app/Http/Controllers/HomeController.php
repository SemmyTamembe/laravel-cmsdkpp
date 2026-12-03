<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'homeStatistics' => config('portal.lppd_2025.home_statistics'),
            'programs' => config('portal.lppd_2025.programs'),
        ]);
    }
}
