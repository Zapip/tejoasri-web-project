<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasGallery
{
    /**
     * Boot the HasGallery trait.
     *
     * When a model using this trait is deleted, all associated
     * Media records are also deleted via Eloquent (not DB cascade),
     * which triggers MediaObserver to remove physical files.
     */
    public static function bootHasGallery(): void
    {
        static::deleting(function ($model) {
            $model->gallery->each(function (Media $media) {
                $media->delete();
            });
        });
    }

    /**
     * Get all media for the model.
     */
    public function gallery(): MorphMany
    {
        return $this->morphMany(Media::class, 'imageable')->orderBy('sort_order')->orderBy('created_at');
    }

    /**
     * Get the primary media.
     */
    public function primaryImage(): MorphOne
    {
        return $this->morphOne(Media::class, 'imageable')->where('is_primary', true);
    }
}
