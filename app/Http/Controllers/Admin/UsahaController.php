<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUsahaRequest;
use App\Http\Requests\UpdateUsahaRequest;
use App\Models\Usaha;
use App\Services\ImageUploadService;
use Illuminate\Support\Str;

class UsahaController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Usaha::query();

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', '%'.$search.'%')
                    ->orWhere('pengelola', 'like', '%'.$search.'%')
                    ->orWhere('alamat', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('category')) {
            $query->where('kategori', $request->input('category'));
        }

        $usahas = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.usaha.index', compact('usahas'));
    }

    public function create()
    {
        return view('admin.usaha.create');
    }

    public function store(StoreUsahaRequest $request, ImageUploadService $uploadService)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nama_usaha']).'-'.Str::random(5);

        $usaha = Usaha::create($data);

        if ($request->hasFile('images')) {
            $isFirst = true;
            $currentSortOrder = 0;
            foreach ($request->file('images') as $file) {
                $uploadService->uploadAndAttach($usaha, $file, $isFirst, $currentSortOrder++);
                $isFirst = false;
            }
        }

        return redirect()->route('admin.usaha.index')->with('status', 'Usaha berhasil ditambahkan.');
    }

    public function show(Usaha $usaha)
    {
        return view('admin.usaha.show', compact('usaha'));
    }

    public function edit(Usaha $usaha)
    {
        return view('admin.usaha.edit', compact('usaha'));
    }

    public function update(UpdateUsahaRequest $request, Usaha $usaha, ImageUploadService $uploadService)
    {
        $data = $request->validated();

        // Update slug only if name changed
        if ($usaha->nama_usaha !== $data['nama_usaha']) {
            $data['slug'] = Str::slug($data['nama_usaha']).'-'.Str::random(5);
        }

        $usaha->update($data);

        if ($request->hasFile('images')) {
            $currentSortOrder = $usaha->gallery()->count('*');
            foreach ($request->file('images') as $file) {
                // If this is the first image and no primary image exists, make it primary
                $isPrimary = $usaha->gallery()->where('is_primary', true)->doesntExist();
                $uploadService->uploadAndAttach($usaha, $file, $isPrimary, $currentSortOrder++);
            }
        }

        return redirect()->route('admin.usaha.index')->with('status', 'Usaha berhasil diperbarui.');
    }

    public function destroy(Usaha $usaha)
    {
        // Images will be handled by a Model Observer or cascading deletes depending on PRD (we will add an Observer in Phase 4.7)
        $usaha->deleteOrFail();

        return redirect()->route('admin.usaha.index')->with('status', 'Usaha berhasil dihapus.');
    }
}
