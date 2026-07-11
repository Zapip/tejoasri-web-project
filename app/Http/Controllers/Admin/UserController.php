<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.user.index');
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store()
    {
        // Akan diimplementasi di Fase 4.5
    }

    public function edit(int $id)
    {
        return view('admin.user.edit');
    }

    public function update(int $id)
    {
        // Akan diimplementasi di Fase 4.5
    }

    public function destroy(int $id)
    {
        // Akan diimplementasi di Fase 4.5
    }
}
