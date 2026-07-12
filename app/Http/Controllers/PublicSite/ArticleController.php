<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Article::query()->published();

        $activeFilter = 'semua';
        if ($request->filled('category') && in_array($request->input('category'), ['berita', 'event', 'kegiatan'])) {
            $activeFilter = $request->input('category');
            $query->byCategory($activeFilter);
        }

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        $articles = $query->with('primaryImage')->latest()->paginate(9);

        return view('public.article.index', compact('articles', 'activeFilter'));
    }

    public function show(Article $article): View
    {
        if ($article->status !== 'published') {
            abort(404);
        }

        $article->load(['gallery', 'primaryImage']);

        // Get recent articles for sidebar / suggestion (exclude current)
        $recentArticles = Article::query()
            ->published()
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.article.show', compact('article', 'recentArticles'));
    }
}
