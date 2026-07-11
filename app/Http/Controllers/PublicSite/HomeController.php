<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Data akan diagregasi di Fase 4.6 (beranda)
        return view('public.home');
    }
}
