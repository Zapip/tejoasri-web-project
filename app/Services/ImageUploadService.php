<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Illuminate\Support\Str;

class ImageUploadService
{
    /**
     * Handle the upload of an image and attach it to a model.
     * Auto-resizes large images and converts to webp.
     */
    public function uploadAndAttach(Model $model, UploadedFile $file, bool $isPrimary = false): Media
    {
        $manager = new ImageManager(new Driver());
        $image = $manager->decode($file);

        // Auto-resize if wider than 1920px to save space
        if ($image->width() > 1920) {
            $image->scaleDown(width: 1920);
        }

        // Generate safe filename
        $extension = 'webp';
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) 
            . '-' . time() . '-' . Str::random(5) . '.' . $extension;
            
        // Use the model's table name as the folder
        $folder = $model->getTable();
        $path = $folder . '/' . $filename;

        // Encode as webp with 80% quality
        $encoded = $image->encode(new WebpEncoder(80));

        // Store to public disk
        Storage::disk('public')->put($path, (string) $encoded);

        // Attach to model
        $media = new Media([
            'file_path' => $path,
            'is_primary' => $isPrimary,
            // Calculate sort order: put at the end
            'sort_order' => $model->gallery()->count(),
        ]);

        $model->gallery()->save($media);

        return $media;
    }

    /**
     * Delete an image from storage and database.
     */
    public function delete(Media $media): void
    {
        if (Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }
        
        $media->deleteOrFail();
    }
}
