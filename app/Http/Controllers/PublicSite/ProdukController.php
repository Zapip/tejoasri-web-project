<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $search = $request->query('q');
        $sort = $request->query('sort', 'latest');

        $query = Produk::query()
            ->where('is_available', true)
            ->with(['usaha.primaryImage', 'primaryImage']);

        if ($kategori && in_array($kategori, ['bumdes', 'umkm', 'keramba_individu', 'keramba_desa'])) {
            $query->whereHas('usaha', function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%')
                    ->orWhereHas('usaha', function ($qu) use ($search) {
                        $qu->where('nama_usaha', 'like', '%'.$search.'%');
                    });
            });
        }

        // Sorting
        if ($sort === 'price_asc') {
            $query->orderBy('harga', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('harga', 'desc');
        } else {
            $query->latest('id');
        }

        $produks = $query->paginate(12)->withQueryString();
        $activeFilter = $kategori ?? 'semua';

        // Calculate counts for each category of business owning the product in a single query
        $countsQuery = Produk::query()
            ->where('produks.is_available', true)
            ->join('usahas', 'produks.usaha_id', '=', 'usahas.id');

        if ($search) {
            $countsQuery->where(function ($q) use ($search) {
                $q->where('produks.nama_produk', 'like', '%'.$search.'%')
                    ->orWhere('produks.deskripsi', 'like', '%'.$search.'%')
                    ->orWhere('usahas.nama_usaha', 'like', '%'.$search.'%');
            });
        }

        $categoryCounts = $countsQuery
            ->selectRaw('usahas.kategori, count(produks.id) as total')
            ->groupBy('usahas.kategori')
            ->pluck('total', 'usahas.kategori')
            ->toArray();

        $totalCount = array_sum($categoryCounts);

        $counts = [
            'semua' => $totalCount,
            'bumdes' => $categoryCounts['bumdes'] ?? 0,
            'umkm' => $categoryCounts['umkm'] ?? 0,
            'keramba_individu' => $categoryCounts['keramba_individu'] ?? 0,
            'keramba_desa' => $categoryCounts['keramba_desa'] ?? 0,
        ];

        // SEO
        $title = 'Katalog Produk Desa';
        $meta_description = 'Cari dan dapatkan produk-produk unggulan dari UMKM dan BUMDes Desa Tejoasri secara langsung dari produsen lokal.';

        return view('public.produk.index', compact('produks', 'activeFilter', 'search', 'sort', 'title', 'meta_description', 'counts'));
    }
}
