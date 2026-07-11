<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        // Filter by category + pagination — Fase 4.3
        return view('public.article.index');
    }

    public function show(string $slug): View
    {
        // Detail kegiatan + galeri — Fase 4.3
        return view('public.article.show');
    }
}
