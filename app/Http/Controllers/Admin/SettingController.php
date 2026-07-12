<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $setting = Setting::first() ?? new Setting;

        return view('admin.setting.edit', compact('setting'));
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $setting = Setting::first() ?? new Setting;
        $setting->fill($request->validated());
        $setting->save();

        return redirect()->route('admin.setting.edit')
            ->with('success', __('Pengaturan website berhasil diperbarui.'));
    }
}
