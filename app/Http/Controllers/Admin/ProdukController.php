<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProdukRequest;
use App\Http\Requests\UpdateProdukRequest;
use App\Models\Produk;
use App\Models\Usaha;
use App\Services\ImageUploadService;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function index(Usaha $usaha)
    {
        $produks = $usaha->produks()->latest()->paginate(10);

        return view('admin.produk.index', compact('usaha', 'produks'));
    }

    public function create(Usaha $usaha)
    {
        return view('admin.produk.create', compact('usaha'));
    }

    public function store(StoreProdukRequest $request, Usaha $usaha, ImageUploadService $uploadService)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nama_produk']).'-'.Str::random(5);

        $produk = $usaha->produks()->create($data);

        if ($request->hasFile('images')) {
            $isFirst = true;
            $currentSortOrder = 0;
            foreach ($request->file('images') as $file) {
                $uploadService->uploadAndAttach($produk, $file, $isFirst, $currentSortOrder++);
                $isFirst = false;
            }
        }

        return redirect()->route('admin.usaha.produk.index', $usaha)->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $usaha = $produk->usaha;

        return view('admin.produk.edit', compact('usaha', 'produk'));
    }

    public function update(UpdateProdukRequest $request, Produk $produk, ImageUploadService $uploadService)
    {
        $data = $request->validated();

        if ($produk->nama_produk !== $data['nama_produk']) {
            $data['slug'] = Str::slug($data['nama_produk']).'-'.Str::random(5);
        }

        $produk->update($data);

        if ($request->hasFile('images')) {
            $currentSortOrder = $produk->gallery()->count('*');
            foreach ($request->file('images') as $file) {
                $isPrimary = $produk->gallery()->where('is_primary', true)->doesntExist();
                $uploadService->uploadAndAttach($produk, $file, $isPrimary, $currentSortOrder++);
            }
        }

        return redirect()->route('admin.usaha.produk.index', $produk->usaha_id)->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $usahaId = $produk->usaha_id;
        $produk->deleteOrFail();

        return redirect()->route('admin.usaha.produk.index', $usahaId)->with('status', 'Produk berhasil dihapus.');
    }
}
