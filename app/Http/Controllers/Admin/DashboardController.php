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
        $usahaCounts = Usaha::query()
            ->selectRaw('kategori, count(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->toArray();

        $totalBumdes = $usahaCounts['bumdes'] ?? 0;
        $totalUmkm = $usahaCounts['umkm'] ?? 0;
        $totalKerambaIndividu = $usahaCounts['keramba_individu'] ?? 0;
        $totalKerambaDesa = $usahaCounts['keramba_desa'] ?? 0;
        $totalKeramba = $totalKerambaIndividu + $totalKerambaDesa;

        $totalProduk = Produk::query()->count('*');
        $totalArtikel = Article::query()->count('*');

        // Calculate distribution percentages
        $totalUsaha = $totalBumdes + $totalUmkm + $totalKeramba;
        $pctBumdes = $totalUsaha > 0 ? round(($totalBumdes / $totalUsaha) * 100, 1) : 0;
        $pctUmkm = $totalUsaha > 0 ? round(($totalUmkm / $totalUsaha) * 100, 1) : 0;
        $pctKerambaIndividu = $totalUsaha > 0 ? round(($totalKerambaIndividu / $totalUsaha) * 100, 1) : 0;
        $pctKerambaDesa = $totalUsaha > 0 ? round(($totalKerambaDesa / $totalUsaha) * 100, 1) : 0;

        // Recent records
        $recentArticles = Article::query()->latest()->take(5)->get();
        $recentProducts = Produk::query()->with('usaha')->latest()->take(5)->get();
        $recentUsahas = Usaha::query()->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBumdes',
            'totalUmkm',
            'totalKeramba',
            'totalKerambaIndividu',
            'totalKerambaDesa',
            'totalProduk',
            'totalArtikel',
            'totalUsaha',
            'pctBumdes',
            'pctUmkm',
            'pctKerambaIndividu',
            'pctKerambaDesa',
            'recentArticles',
            'recentProducts',
            'recentUsahas'
        ));
    }
}
