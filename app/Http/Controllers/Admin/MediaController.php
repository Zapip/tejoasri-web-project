<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\ImageUploadService;

class MediaController extends Controller
{
    public function destroy(Media $media, ImageUploadService $uploadService)
    {
        $uploadService->delete($media);

        return back()->with('status', 'Foto berhasil dihapus.');
    }
}
