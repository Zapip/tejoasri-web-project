<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'nama_desa',
        'alamat_desa',
        'operator_whatsapp',
        'email_desa',
        'deskripsi_situs',
    ];
}
