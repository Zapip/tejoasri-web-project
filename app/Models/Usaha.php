<?php

namespace App\Models;

use App\Models\Traits\HasGallery;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usaha extends Model
{
    use HasFactory, HasGallery;

    protected $fillable = [
        'nama_usaha',
        'slug',
        'kategori',
        'deskripsi',
        'alamat',
        'dusun',
        'kontak_wa',
        'pengelola',
        'map_url',
        'toko_online_url',
    ];

    public function produks(): HasMany
    {
        return $this->hasMany(Produk::class);
    }
}
