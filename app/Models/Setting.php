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
        'wa_template_pesan',
    ];

    /**
     * Default WA message template with placeholders.
     */
    public const DEFAULT_WA_TEMPLATE = "Assalamualaikum, saya ingin memesan produk dari *{nama_usaha}*.\n\nProduk: *{nama_produk}*\nNama: \nAlamat: \nJumlah: \n\nMohon konfirmasi ketersediaan dan total harganya ya Kak. Terima kasih";

    /**
     * Build a WhatsApp message by replacing placeholders in the template.
     *
     * Supported placeholders: {nama_usaha}, {nama_produk}
     */
    public function buildWaMessage(string $namaUsaha, string $namaProduk): string
    {
        $template = $this->wa_template_pesan ?: self::DEFAULT_WA_TEMPLATE;

        return str_replace(
            ['{nama_usaha}', '{nama_produk}'],
            [$namaUsaha, $namaProduk],
            $template,
        );
    }
}
