<?php

namespace App\Models;

use App\Models\Traits\HasGallery;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    use HasFactory, HasGallery;

    protected $fillable = [
        'usaha_id',
        'nama_produk',
        'slug',
        'deskripsi',
        'harga',
        'satuan',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'harga' => 'decimal:2',
    ];

    public function usaha(): BelongsTo
    {
        return $this->belongsTo(Usaha::class);
    }
}
