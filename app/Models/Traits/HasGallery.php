<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasGallery
{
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
