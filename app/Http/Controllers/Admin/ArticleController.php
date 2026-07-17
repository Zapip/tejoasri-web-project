<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::query();

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('content', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('category')) {
            $query->byCategory($request->input('category'));
        }

        $articles = $query->latest()->paginate(10);

        return view('admin.article.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.article.create');
    }

    public function store(StoreArticleRequest $request, ImageUploadService $uploadService)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']).'-'.Str::random(5);

        $article = Article::create($data);

        if ($request->hasFile('images')) {
            $isFirst = true;
            $currentSortOrder = 0;
            foreach ($request->file('images') as $file) {
                $uploadService->uploadAndAttach($article, $file, $isFirst, $currentSortOrder++);
                $isFirst = false;
            }
        }

        return redirect()->route('admin.kegiatan.index')->with('status', 'Artikel kegiatan ekonomi berhasil ditambahkan.');
    }

    public function show(Article $kegiatan)
    {
        return view('admin.article.show', compact('kegiatan'));
    }

    public function edit(Article $kegiatan)
    {
        return view('admin.article.edit', compact('kegiatan'));
    }

    public function update(UpdateArticleRequest $request, Article $kegiatan, ImageUploadService $uploadService)
    {
        $data = $request->validated();

        if ($kegiatan->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']).'-'.Str::random(5);
        }

        $kegiatan->update($data);

        if ($request->hasFile('images')) {
            $currentSortOrder = $kegiatan->gallery()->count('*');
            foreach ($request->file('images') as $file) {
                $isPrimary = $kegiatan->gallery()->where('is_primary', true)->doesntExist();
                $uploadService->uploadAndAttach($kegiatan, $file, $isPrimary, $currentSortOrder++);
            }
        }

        return redirect()->route('admin.kegiatan.index')->with('status', 'Artikel kegiatan ekonomi berhasil diperbarui.');
    }

    public function destroy(Article $kegiatan)
    {
        $kegiatan->deleteOrFail();

        return redirect()->route('admin.kegiatan.index')->with('status', 'Artikel kegiatan ekonomi berhasil dihapus.');
    }
}
