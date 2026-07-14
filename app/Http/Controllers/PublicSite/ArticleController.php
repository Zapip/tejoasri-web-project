<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('content', 'like', '%'.$search.'%');
            });
        }

        $articles = $query->with('primaryImage')->latest()->paginate(9);

        // SEO
        $title = 'Kegiatan Ekonomi & Kabar Desa';
        $meta_description = 'Berita, event, dan dokumentasi kegiatan ekonomi Desa Tejoasri. Ikuti perkembangan usaha dan program pemberdayaan desa.';

        return view('public.article.index', compact('articles', 'activeFilter', 'title', 'meta_description'));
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

        // SEO — dynamic from article data
        $title = $article->title;
        $meta_description = Str::limit(strip_tags($article->content ?? ''), 160, '...')
            ?: 'Baca artikel '.$article->title.' dari Portal Ekonomi Desa Tejoasri.';
        $meta_image = $article->primaryImage
            ? url(Storage::url($article->primaryImage->file_path))
            : null;
        $meta_og_type = 'article';

        return view('public.article.show', compact('article', 'recentArticles', 'title', 'meta_description', 'meta_image', 'meta_og_type'));
    }
}
