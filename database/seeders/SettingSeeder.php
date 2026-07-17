<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::firstOrCreate(
            ['id' => 1],
            [
                'nama_desa' => 'Tejoasri',
                'alamat_desa' => 'Desa Tejoasri, Kec. Laren, Kab. Lamongan, Jawa Timur',
                'operator_whatsapp' => '6281234567890',
                'email_desa' => 'info@tejoasri.desa.id',
                'deskripsi_situs' => 'Platform digital untuk mempromosikan dan mendokumentasikan perekonomian Desa Tejoasri — unit usaha BUMDes, Petani Keramba dan UMKM warga.',
            ]
        );
    }
}
