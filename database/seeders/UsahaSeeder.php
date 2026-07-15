<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Usaha;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UsahaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usahas = [
            [
                'nama_usaha' => 'Unit Air Bersih BUMDes Karya Bersama',
                'kategori' => 'bumdes',
                'pengelola' => 'Bapak Mulyono',
                'alamat' => 'RT 02 RW 01, Desa Tejoasri',
                'dusun' => 'tejo',
                'deskripsi' => 'Penyediaan air bersih minum berkualitas untuk seluruh warga Desa Tejoasri dan sekitarnya dengan sistem kelola terpadu.',
                'kontak_wa' => '081234567890',
                'toko_online_url' => 'https://shopee.co.id/bumdestejoasri',
                'map_url' => 'https://maps.google.com/?q=-7.123456,112.123456',
                'produks' => [
                    [
                        'nama_produk' => 'Air Bersih Galon',
                        'deskripsi' => 'Air minum higienis dan teruji kualitasnya untuk kebutuhan konsumsi harian keluarga.',
                        'harga' => 5000.00,
                        'satuan' => 'Galon',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Sambungan Baru Meteran Air',
                        'deskripsi' => 'Instalasi pipa dan meteran air bersih baru untuk rumah tangga warga Desa Tejoasri.',
                        'harga' => 150000.00,
                        'satuan' => 'Unit',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Greenhouse Hidroponik BUMDes Tejoasri',
                'kategori' => 'bumdes',
                'pengelola' => 'Mas Rian (Karang Taruna)',
                'alamat' => 'Dusun Krajan, Desa Tejoasri',
                'dusun' => 'pilang',
                'deskripsi' => 'Budidaya melon varietas unggul modern dengan metode pertanian hidroponik ramah lingkungan dan berkualitas premium.',
                'kontak_wa' => '082345678901',
                'toko_online_url' => null,
                'map_url' => 'https://maps.google.com/?q=-7.234567,112.234567',
                'produks' => [
                    [
                        'nama_produk' => 'Melon Golden Alisha Premium',
                        'deskripsi' => 'Melon golden hidroponik premium dengan rasa ekstra manis, tekstur renyah, dan dipanen langsung dari greenhouse.',
                        'harga' => 25000.00,
                        'satuan' => 'Kg',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Melon Rock Cantaloupe',
                        'deskripsi' => 'Melon rock dengan daging buah jingga manis yang beraroma harum segar khas pertanian hidroponik.',
                        'harga' => 18000.00,
                        'satuan' => 'Kg',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Kerajinan Bambu Lestari Tejoasri',
                'kategori' => 'umkm',
                'pengelola' => 'Ibu Aminah',
                'alamat' => 'RT 05 RW 02, Dusun Krajan, Desa Tejoasri',
                'dusun' => 'rengin',
                'deskripsi' => 'Sentra pembuatan kerajinan anyaman bambu kreatif berkualitas ekspor seperti tas anyaman, wadah hantaran, dan besek ramah lingkungan.',
                'kontak_wa' => '085678901234',
                'toko_online_url' => 'https://tokopedia.com/bambulestaritejoasri',
                'map_url' => 'https://maps.google.com/?q=-7.345678,112.345678',
                'produks' => [
                    [
                        'nama_produk' => 'Tas Anyaman Bambu Premium',
                        'deskripsi' => 'Tas bambu anyaman tangan modis dan ramah lingkungan, cocok untuk tas belanja maupun wadah kado.',
                        'harga' => 35000.00,
                        'satuan' => 'Pcs',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Wadah Hantaran Bambu Set',
                        'deskripsi' => 'Satu set wadah hantaran anyaman bambu cantik isi 3 pcs dengan berbagai ukuran untuk acara pesta atau lamaran.',
                        'harga' => 75000.00,
                        'satuan' => 'Set',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Besek Makanan Ramah Lingkungan',
                        'deskripsi' => 'Wadah besek tradisional dari bambu pilihan untuk catering, hajatan, atau tempat penyimpanan buah.',
                        'harga' => 1500.00,
                        'satuan' => 'Pasang',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Kopi Robusta Gunung Tejo',
                'kategori' => 'umkm',
                'pengelola' => 'Bapak Heri',
                'alamat' => 'RT 01 RW 03, Dusun Duren, Desa Tejoasri',
                'dusun' => 'bungkawak',
                'deskripsi' => 'Kopi Robusta khas Tejoasri hasil dari lereng perkebunan warga, disangrai secara merata menghasilkan kopi bubuk hitam pekat beraroma khas.',
                'kontak_wa' => '089876543210',
                'toko_online_url' => 'https://shopee.co.id/kopigunungtejo',
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Kopi Robusta Bubuk Murni 250g',
                        'deskripsi' => 'Kopi bubuk robusta 100% murni tanpa campuran, dikemas higienis dengan ziplock untuk menjaga kesegaran.',
                        'harga' => 20000.00,
                        'satuan' => 'Bungkus',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Biji Kopi Sangrai (Roasted Beans) 500g',
                        'deskripsi' => 'Biji kopi robusta pilihan medium to dark roast, cocok untuk kebutuhan kedai kopi maupun konsumsi pribadi.',
                        'harga' => 45000.00,
                        'satuan' => 'Bungkus',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Keripik Pisang Karamel Rasa Manis',
                'kategori' => 'umkm',
                'pengelola' => 'Ibu Sri Utami',
                'alamat' => 'RT 03 RW 02, Desa Tejoasri',
                'dusun' => 'tejo',
                'deskripsi' => 'Produsen keripik pisang renyah berbalut gula karamel manis gurih yang dibuat secara home-made dengan bahan pisang tanduk berkualitas.',
                'kontak_wa' => '087765432109',
                'toko_online_url' => 'https://tokopedia.com/rasamanistejoasri',
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Keripik Pisang Karamel Original 150g',
                        'deskripsi' => 'Keripik pisang manis karamel renyah tipis dengan taburan wijen sangrai.',
                        'harga' => 12000.00,
                        'satuan' => 'Bungkus',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Keripik Pisang Cokelat Lumer 200g',
                        'deskripsi' => 'Keripik pisang tebal berlapis cokelat lumer khas premium yang digemari anak muda.',
                        'harga' => 15000.00,
                        'satuan' => 'Box',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Batik Tulis Tejoasri Indah',
                'kategori' => 'umkm',
                'pengelola' => 'Ibu Rahayu',
                'alamat' => 'RT 01 RW 02, Desa Tejoasri',
                'dusun' => 'pilang',
                'deskripsi' => 'Batik tulis tradisional dengan motif khas pesisiran dan pewarna alam ramah lingkungan, diproduksi langsung oleh perajin wanita desa.',
                'kontak_wa' => '081122334455',
                'toko_online_url' => 'https://tokopedia.com/batiktejoasri',
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Kain Batik Tulis Sutra',
                        'deskripsi' => 'Kain sutra batik tulis halus handmade bermotif flora khas pedesaan.',
                        'harga' => 450000.00,
                        'satuan' => 'Lembar',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Kain Batik Tulis Katun Prima',
                        'deskripsi' => 'Kain batik tulis berbahan katun prima yang dingin, nyaman untuk bahan baju pria maupun wanita.',
                        'harga' => 180000.00,
                        'satuan' => 'Lembar',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Peternakan Bebek Petelur Berkah',
                'kategori' => 'umkm',
                'pengelola' => 'Bapak Joko',
                'alamat' => 'Dusun Duren, Desa Tejoasri',
                'dusun' => 'rengin',
                'deskripsi' => 'Peternakan bebek lokal penghasil telur bebek segar pakan organik berkualitas tinggi setiap hari.',
                'kontak_wa' => '082233445566',
                'toko_online_url' => null,
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Telur Bebek Segar Harian',
                        'deskripsi' => 'Telur bebek mentah segar yang dipanen langsung setiap pagi dari peternakan.',
                        'harga' => 2500.00,
                        'satuan' => 'Butir',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Telur Asin Masir Khas Desa',
                        'deskripsi' => 'Telur asin berkualitas rasa gurih masir berminyak, dibuat dengan metode tradisional abu gosok.',
                        'harga' => 3500.00,
                        'satuan' => 'Butir',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Madu Hutan Asli Tejoasri',
                'kategori' => 'umkm',
                'pengelola' => 'Bapak Ahmad',
                'alamat' => 'RT 04 RW 01, Desa Tejoasri',
                'dusun' => 'bungkawak',
                'deskripsi' => 'Madu murni alami hasil panen lebah liar dari pohon-pohon rindang sekitar hutan desa, tanpa campuran gula maupun pengawet.',
                'kontak_wa' => '083344556677',
                'toko_online_url' => 'https://shopee.co.id/maduhutantejoasri',
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Madu Hutan Murni 350ml',
                        'deskripsi' => 'Madu hutan mentah murni kemasan botol kaca ukuran sedang.',
                        'harga' => 60000.00,
                        'satuan' => 'Botol',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Madu Hutan Murni 600ml',
                        'deskripsi' => 'Madu murni kemasan botol besar, cocok untuk stok suplemen kesehatan keluarga.',
                        'harga' => 110000.00,
                        'satuan' => 'Botol',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Tahu & Tempe Higienis Sehat',
                'kategori' => 'umkm',
                'pengelola' => 'Bapak Wawan',
                'alamat' => 'RT 02 RW 02, Desa Tejoasri',
                'dusun' => 'tejo',
                'deskripsi' => 'Industri rumah tangga pembuat tahu sutra putih dan tempe bungkus daun pisang segar, diolah dari kedelai pilihan bebas bahan kimia.',
                'kontak_wa' => '084455667788',
                'toko_online_url' => null,
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Tahu Sutra Putih (Pack isi 10)',
                        'deskripsi' => 'Tahu putih bertekstur sangat lembut dan gurih alami.',
                        'harga' => 6000.00,
                        'satuan' => 'Plastik',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Tempe Bungkus Daun Tradisional',
                        'deskripsi' => 'Tempe segar beraroma harum alami karena dibungkus daun pisang pilihan.',
                        'harga' => 2000.00,
                        'satuan' => 'Pcs',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'BUMDes Sewa Alat Pertanian Modern',
                'kategori' => 'bumdes',
                'pengelola' => 'Bapak Slamet',
                'alamat' => 'Kantor Desa Tejoasri',
                'dusun' => 'pilang',
                'deskripsi' => 'Unit usaha persewaan alsintan (alat mesin pertanian) modern untuk membantu meringankan dan mempercepat pekerjaan para petani desa.',
                'kontak_wa' => '085566778899',
                'toko_online_url' => null,
                'map_url' => 'https://maps.google.com/?q=-7.456789,112.456789',
                'produks' => [
                    [
                        'nama_produk' => 'Sewa Traktor Sawah Bajak',
                        'deskripsi' => 'Penyewaan unit traktor roda dua siap pakai beserta operator berpengalaman.',
                        'harga' => 250000.00,
                        'satuan' => 'Hari',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Sewa Mesin Pompa Air Diesel',
                        'deskripsi' => 'Penyewaan pompa air diesel beserta selang hisap dan buang untuk pengairan sawah.',
                        'harga' => 50000.00,
                        'satuan' => 'Hari',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Warung Makan Sego Boranan Mak Sri',
                'kategori' => 'umkm',
                'pengelola' => 'Ibu Sri',
                'alamat' => 'Dekat Balai Desa Tejoasri',
                'dusun' => 'rengin',
                'deskripsi' => 'Warung kuliner khas legendaris menyajikan nasi boranan tradisional dengan lauk pauk lengkap dan bumbu pedas gurih yang nikmat.',
                'kontak_wa' => '086677889900',
                'toko_online_url' => null,
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Sego Boran Lauk Ayam Dada',
                        'deskripsi' => 'Nasi boran dengan paduan bumbu kelapa pedas khas dibalut sayur urap dan lauk ayam dada goreng.',
                        'harga' => 15000.00,
                        'satuan' => 'Porsi',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Sego Boran Lauk Ikan Sili',
                        'deskripsi' => 'Nasi boran kuliner istimewa dengan lauk utama ikan sili sungai yang gurih dan langka.',
                        'harga' => 25000.00,
                        'satuan' => 'Porsi',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Keripik Tempe Sagu Kriuk Bersaudara',
                'kategori' => 'umkm',
                'pengelola' => 'Ibu Hartini',
                'alamat' => 'RT 03 RW 03, Desa Tejoasri',
                'dusun' => 'bungkawak',
                'deskripsi' => 'Keripik tempe sagu bulat tipis dengan kerenyahan maksimal yang dibuat dari kedelai murni dan tepung sagu bermutu.',
                'kontak_wa' => '087788990011',
                'toko_online_url' => 'https://tokopedia.com/tempesagutejoasri',
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Keripik Tempe Sagu 200g',
                        'deskripsi' => 'Camilan keripik tempe sagu gurih renyah tanpa MSG berlebih, dikemas plastik tebal kedap udara.',
                        'harga' => 10000.00,
                        'satuan' => 'Bungkus',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'BUMDes Pengolahan Kompos Organik',
                'kategori' => 'bumdes',
                'pengelola' => 'Bapak Eko',
                'alamat' => 'TPA TPST Desa Tejoasri',
                'dusun' => 'tejo',
                'deskripsi' => 'Unit pengelolaan sampah warga terpadu yang memilah sampah organik dan memprosesnya menjadi pupuk kompos subur bernutrisi tinggi.',
                'kontak_wa' => '088899001122',
                'toko_online_url' => null,
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Pupuk Kompos Organik 20kg',
                        'deskripsi' => 'Pupuk kompos murni matang dari pengolahan sampah daun dan limbah hijau desa, cocok untuk tanaman hias maupun palawija.',
                        'harga' => 15000.00,
                        'satuan' => 'Karung',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Budidaya Keramba Gurame Mandiri',
                'kategori' => 'keramba_individu',
                'pengelola' => 'Bapak Joko',
                'alamat' => 'RT 04 RW 02, Dusun Rengin, Desa Tejoasri',
                'dusun' => 'rengin',
                'deskripsi' => 'Usaha perorangan budidaya ikan gurame di keramba aliran sungai Desa Tejoasri.',
                'kontak_wa' => '081234567890',
                'toko_online_url' => null,
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Ikan Gurame Segar',
                        'deskripsi' => 'Ikan gurame segar yang dipanen langsung dari keramba sungai Desa Tejoasri.',
                        'harga' => 35000.00,
                        'satuan' => 'Kg',
                        'is_available' => true,
                    ],
                ],
            ],
            [
                'nama_usaha' => 'Unit Keramba Ikan BUMDes Karya Bersama',
                'kategori' => 'keramba_desa',
                'pengelola' => 'Bapak Mulyono',
                'alamat' => 'Dusun Pilang, Desa Tejoasri',
                'dusun' => 'pilang',
                'deskripsi' => 'Unit usaha keramba ikan air tawar terpadu milik BUMDes Tejoasri yang memproduksi ikan nila dan patin berkualitas.',
                'kontak_wa' => '081234567890',
                'toko_online_url' => null,
                'map_url' => null,
                'produks' => [
                    [
                        'nama_produk' => 'Ikan Nila Segar',
                        'deskripsi' => 'Ikan nila segar hasil budidaya keramba BUMDes.',
                        'harga' => 22000.00,
                        'satuan' => 'Kg',
                        'is_available' => true,
                    ],
                    [
                        'nama_produk' => 'Ikan Patin Segar',
                        'deskripsi' => 'Ikan patin segar dengan daging tebal berkualitas premium.',
                        'harga' => 25000.00,
                        'satuan' => 'Kg',
                        'is_available' => true,
                    ],
                ],
            ],
        ];

        foreach ($usahas as $u) {
            $produks = $u['produks'];
            unset($u['produks']);

            $u['slug'] = Str::slug($u['nama_usaha']).'-'.Str::random(5);
            $usaha = Usaha::create($u);

            foreach ($produks as $p) {
                $p['slug'] = Str::slug($p['nama_produk']).'-'.Str::random(5);
                $usaha->produks()->create($p);
            }
        }
    }
}
