<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ArticleController extends Controller
{
    public function index()
    {
        return view('admin.article.index');
    }

    public function create()
    {
        return view('admin.article.create');
    }

    public function store()
    {
        // Akan diimplementasi di Fase 4.3
    }

    public function show(int $id)
    {
        return view('admin.article.show');
    }

    public function edit(int $id)
    {
        return view('admin.article.edit');
    }

    public function update(int $id)
    {
        // Akan diimplementasi di Fase 4.3
    }

    public function destroy(int $id)
    {
        // Akan diimplementasi di Fase 4.3
    }
}
