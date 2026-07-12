<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Usaha;
use Illuminate\Http\Request;

class UsahaController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $search = $request->query('q');

        $query = Usaha::with('primaryImage')->latest();

        if ($kategori && in_array($kategori, ['bumdes', 'umkm'])) {
            $query->where('kategori', $kategori);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $usahas = $query->paginate(12)->withQueryString();
        $activeFilter = $kategori ?? 'semua';

        return view('public.usaha.index', compact('usahas', 'activeFilter', 'search'));
    }

    public function show($slug)
    {
        $usaha = Usaha::query()->where('slug', $slug)
            ->with(['gallery', 'produks' => function($q) {
                $q->where('is_available', true)->with('primaryImage');
            }])
            ->firstOrFail();

        return view('public.usaha.show', compact('usaha'));
    }
}
