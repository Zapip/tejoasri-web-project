<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Usaha;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $usahas = Usaha::query()
            ->select('slug', 'updated_at')
            ->latest('updated_at')
            ->get();

        $articles = Article::query()
            ->published()
            ->select('slug', 'updated_at')
            ->latest('updated_at')
            ->get();

        $content = view('public.sitemap', compact('usahas', 'articles'))->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }
}
