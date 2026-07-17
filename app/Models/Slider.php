<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\HasGallery;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory, HasGallery;

    protected $fillable = [
        'label',
        'title',
        'description',
        'button_primary_label',
        'button_primary_url',
        'button_product_label',
        'button_secondary_label',
        'button_secondary_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
