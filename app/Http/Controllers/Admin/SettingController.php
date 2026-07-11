<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.setting.edit');
    }

    public function update()
    {
        // Akan diimplementasi di Fase 4.5
    }
}
