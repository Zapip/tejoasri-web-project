<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Usaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UsahaController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $search = $request->query('q');

        $query = Usaha::with('primaryImage')->latest();

        if ($kategori && in_array($kategori, ['bumdes', 'umkm', 'keramba_individu', 'keramba_desa'])) {
            $query->where('kategori', $kategori);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%');
            });
        }

        $usahas = $query->paginate(12)->withQueryString();
        $activeFilter = $kategori ?? 'semua';

        // Calculate counts for each category
        $countAll = Usaha::query();
        $countBumdes = Usaha::query()->where('kategori', 'bumdes');
        $countUmkm = Usaha::query()->where('kategori', 'umkm');
        $countKerambaIndividu = Usaha::query()->where('kategori', 'keramba_individu');
        $countKerambaDesa = Usaha::query()->where('kategori', 'keramba_desa');

        if ($search) {
            $searchFilter = function ($q) use ($search) {
                $q->where('nama_usaha', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%');
            };
            $countAll->where($searchFilter);
            $countBumdes->where($searchFilter);
            $countUmkm->where($searchFilter);
            $countKerambaIndividu->where($searchFilter);
            $countKerambaDesa->where($searchFilter);
        }

        $counts = [
            'semua' => $countAll->count(),
            'bumdes' => $countBumdes->count(),
            'umkm' => $countUmkm->count(),
            'keramba_individu' => $countKerambaIndividu->count(),
            'keramba_desa' => $countKerambaDesa->count(),
        ];

        // SEO
        $title = 'Direktori Usaha Desa';
        $meta_description = 'Jelajahi unit usaha BUMDes dan UMKM di Desa Tejoasri. Temukan produk lokal berkualitas dari pelaku usaha desa.';

        return view('public.usaha.index', compact('usahas', 'activeFilter', 'search', 'title', 'meta_description', 'counts'));
    }

    public function show($slug)
    {
        $usaha = Usaha::query()->where('slug', $slug)
            ->with(['gallery', 'produks' => function ($q) {
                $q->where('is_available', true)->with('primaryImage');
            }])
            ->firstOrFail();

        // SEO — dynamic from usaha data
        $title = $usaha->nama_usaha;
        $meta_description = Str::limit(strip_tags($usaha->deskripsi ?? ''), 160, '...')
            ?: 'Detail usaha '.$usaha->nama_usaha.' di Desa Tejoasri.';
        $meta_image = $usaha->primaryImage
            ? url(Storage::url($usaha->primaryImage->file_path))
            : null;
        $meta_og_type = 'article';

        return view('public.usaha.show', compact('usaha', 'title', 'meta_description', 'meta_image', 'meta_og_type'));
    }
}
