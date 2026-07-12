<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Produk;
use App\Models\Usaha;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalBumdes = Usaha::query()->where('kategori', 'bumdes')->count('*');
        $totalUmkm = Usaha::query()->where('kategori', 'umkm')->count('*');
        $totalProduk = Produk::query()->count('*');
        $totalArtikel = Article::query()->count('*');

        // Calculate distribution percentages
        $totalUsaha = $totalBumdes + $totalUmkm;
        $pctBumdes = $totalUsaha > 0 ? round(($totalBumdes / $totalUsaha) * 100, 1) : 0;
        $pctUmkm = $totalUsaha > 0 ? round(($totalUmkm / $totalUsaha) * 100, 1) : 0;

        // Recent records
        $recentArticles = Article::query()->latest()->take(5)->get();
        $recentProducts = Produk::query()->with('usaha')->latest()->take(5)->get();
        $recentUsahas = Usaha::query()->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBumdes',
            'totalUmkm',
            'totalProduk',
            'totalArtikel',
            'totalUsaha',
            'pctBumdes',
            'pctUmkm',
            'recentArticles',
            'recentProducts',
            'recentUsahas'
        ));
    }
}
