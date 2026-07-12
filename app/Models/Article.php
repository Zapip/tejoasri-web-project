<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\HasGallery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory, HasGallery;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'content',
        'event_date',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
        'status' => 'string',
        'category' => 'string',
    ];

    /**
     * Scope for published articles.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for filtering by category.
     */
    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }
}
