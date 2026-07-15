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

        // Calculate counts for each category of business owning the product
        $countAll = Produk::query()->where('is_available', true);
        $countBumdes = Produk::query()->where('is_available', true)->whereHas('usaha', function ($q) {
            $q->where('kategori', 'bumdes');
        });
        $countUmkm = Produk::query()->where('is_available', true)->whereHas('usaha', function ($q) {
            $q->where('kategori', 'umkm');
        });
        $countKerambaIndividu = Produk::query()->where('is_available', true)->whereHas('usaha', function ($q) {
            $q->where('kategori', 'keramba_individu');
        });
        $countKerambaDesa = Produk::query()->where('is_available', true)->whereHas('usaha', function ($q) {
            $q->where('kategori', 'keramba_desa');
        });

        if ($search) {
            $searchFilter = function ($q) use ($search) {
                $q->where('nama_produk', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%')
                    ->orWhereHas('usaha', function ($qu) use ($search) {
                        $qu->where('nama_usaha', 'like', '%'.$search.'%');
                    });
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
        $title = 'Katalog Produk Desa';
        $meta_description = 'Cari dan dapatkan produk-produk unggulan dari UMKM dan BUMDes Desa Tejoasri secara langsung dari produsen lokal.';

        return view('public.produk.index', compact('produks', 'activeFilter', 'search', 'sort', 'title', 'meta_description', 'counts'));
    }
}
