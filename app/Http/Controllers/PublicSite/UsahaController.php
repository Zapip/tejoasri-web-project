<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Usaha;

class UsahaController extends Controller
{
    public function index()
    {
        $bumdes = Usaha::where('kategori', 'bumdes')->with('primaryImage')->latest()->get();
        $umkm = Usaha::where('kategori', 'umkm')->with('primaryImage')->latest()->paginate(12);
        
        return view('public.usaha.index', compact('bumdes', 'umkm'));
    }

    public function show($slug)
    {
        $usaha = Usaha::where('slug', $slug)
            ->with(['gallery', 'produks' => function($q) {
                $q->where('is_available', true)->with('primaryImage');
            }])
            ->firstOrFail();

        return view('public.usaha.show', compact('usaha'));
    }
}
