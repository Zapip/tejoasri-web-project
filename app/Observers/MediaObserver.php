<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class MediaObserver
{
    /**
     * Handle the Media "deleting" event.
     *
     * Automatically remove the physical file from storage
     * when a Media record is being deleted — whether via
     * ImageUploadService, cascade, or any other path.
     */
    public function deleting(Media $media): void
    {
        if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }
    }
}
