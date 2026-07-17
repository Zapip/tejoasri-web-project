<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Produk;
use App\Models\Slider;
use App\Models\Usaha;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $totalBumdes = Usaha::query()->whereIn('kategori', ['bumdes', 'keramba_desa'])->count('*');
        $totalUmkm = Usaha::query()->where('kategori', 'umkm')->count('*');
        $totalProduk = Produk::query()->count('*');
        $totalKeramba = Usaha::query()->whereIn('kategori', ['keramba_individu', 'keramba_desa'])->count('*');

        $dusunStats = [
            'pilang' => Usaha::query()->where('dusun', 'pilang')->count('*'),
            'tejo' => Usaha::query()->where('dusun', 'tejo')->count('*'),
            'rengin' => Usaha::query()->where('dusun', 'rengin')->count('*'),
            'bungkawak' => Usaha::query()->where('dusun', 'bungkawak')->count('*'),
        ];

        // Fetch 3 latest businesses as featured/highlighted businesses
        $featuredUsahas = Usaha::query()->with('primaryImage')->latest()->take(3)->get();

        // Fetch 3 latest available products
        $featuredProducts = Produk::query()
            ->where('is_available', true)
            ->with(['primaryImage', 'usaha'])
            ->latest()
            ->take(3)
            ->get();

        // Fetch 3 latest published articles
        $latestArticles = Article::query()->where('status', 'published')->with('primaryImage')->latest()->take(3)->get();

        // Fetch active sliders ordered by sort_order
        $sliders = Slider::query()->where('is_active', true)->with('primaryImage')->orderBy('sort_order')->get();

        // SEO meta
        $title = 'Beranda';

        return view('public.home', compact(
            'totalBumdes',
            'totalUmkm',
            'totalProduk',
            'totalKeramba',
            'dusunStats',
            'featuredUsahas',
            'featuredProducts',
            'latestArticles',
            'sliders',
            'title'
        ));
    }
}
