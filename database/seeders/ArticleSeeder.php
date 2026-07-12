<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Panen Raya Melon Varietas Golden Langka di Greenhouse BUMDes Tejoasri',
                'category' => 'kegiatan',
                'content' => '<h2>Sukses Budidaya Melon Modern</h2><p>BUMDes Tejoasri kembali mencatatkan prestasi gemilang dengan melakukan panen raya melon varietas Golden Langka di unit Greenhouse hidroponik desa.</p><p>Hasil panen ini dipasarkan secara lokal dan nasional dengan harga premium karena kualitas kemanisannya yang tinggi. Struktur bisnis melon ini melibatkan pemuda karang taruna sebagai pengelola operasional harian.</p><ul><li>Produktivitas meningkat 30% dari tahun lalu</li><li>Menggunakan sistem otomasi nutrisi hidroponik</li><li>Target pemasaran mencakup pasar modern di Surabaya</li></ul>',
                'event_date' => now()->subDays(5),
                'status' => 'published',
            ],
            [
                'title' => 'Festival Kuliner Tradisional Tejoasri 2026 Menampilkan 50 Lapak UMKM',
                'category' => 'event',
                'content' => '<h2>Pesta Rakyat & Kuliner Khas Desa</h2><p>Pemerintah Desa Tejoasri menggelar Festival Kuliner Tradisional dalam rangka menggerakkan sektor UMKM makanan dan minuman lokal.</p><p>Pengunjung disajikan berbagai macam hidangan khas seperti sego boranan, rujak cingur, dan wedang pokak buatan ibu-ibu PKK desa. Kegiatan ini diharapkan dapat menambah perputaran uang dan mengenalkan cita rasa kuliner desa ke luar daerah.</p>',
                'event_date' => now()->addDays(12),
                'status' => 'published',
            ],
            [
                'title' => 'BUMDes Karya Bersama Jalin Kerja Sama Distribusi dengan Swalayan Regional',
                'category' => 'kegiatan',
                'content' => '<h2>Ekspansi Pemasaran Produk Unggulan</h2><p>Guna memperluas jaringan distribusi produk olahan makanan milik warga, BUMDes Tejoasri menandatangani MoU kerja sama dengan ritel swalayan modern regional.</p><p>Tahap awal akan dipasok keripik pisang karamel, kopi robusta lokal, dan sambal kemasan botol hasil produksi industri rumah tangga desa yang telah memiliki sertifikat PIRT.</p>',
                'event_date' => null,
                'status' => 'published',
            ],
            [
                'title' => 'Pelatihan Pembuatan Konten Digital dan Strategi SEO untuk Pelaku UMKM Desa',
                'category' => 'kegiatan',
                'content' => '<h2>Digitalisasi UMKM Tejoasri</h2><p>Sebanyak 25 pelaku UMKM di Desa Tejoasri mengikuti kelas pelatihan intensif pembuatan konten promosi digital dan pemahaman SEO dasar.</p><p>Pelatihan ini bertujuan agar para pengusaha lokal bisa mandiri mempromosikan produknya secara online melalui Google, media sosial, dan platform marketplace resmi desa.</p>',
                'event_date' => now()->subDays(10),
                'status' => 'published',
            ],
            [
                'title' => 'Pembangunan Sentra Kerajinan Bambu Kreatif Mulai Direalisasikan',
                'category' => 'berita',
                'content' => '<h2>Fasilitasi Perajin Bambu Tejoasri</h2><p>Pemerintah desa secara resmi memulai pembangunan fisik bangunan Sentra Kerajinan Bambu yang berlokasi di Dusun Krajan.</p><p>Fasilitas ini nantinya akan menjadi pusat produksi bersama, galeri pameran produk anyaman bambu, sekaligus ruang pelatihan bagi regenerasi perajin muda desa.</p>',
                'event_date' => null,
                'status' => 'published',
            ],
            [
                'title' => 'Sosialisasi Sertifikasi Halal Gratis bagi Pengusaha Makanan Skala Rumah Tangga',
                'category' => 'event',
                'content' => '<h2>Keamanan Pangan untuk Konsumen</h2><p>Bekerja sama dengan Kementerian Agama setempat, desa memfasilitasi program pendaftaran sertifikasi halal secara gratis (sehati) bagi industri makanan rumah tangga.</p><p>Sosialisasi dilaksanakan di balai pertemuan umum desa dengan menghadirkan pendamping halal bersertifikat untuk memandu proses pengisian berkas administrasi.</p>',
                'event_date' => now()->addDays(2),
                'status' => 'published',
            ],
            [
                'title' => 'Desa Tejoasri Terpilih Menjadi Nominasi Desa Mandiri Ekonomi Berkelanjutan',
                'category' => 'berita',
                'content' => '<h2>Apresiasi Kerja Keras Warga</h2><p>Berkat konsistensi pengelolaan unit usaha BUMDes dan program pembinaan UMKM yang terstruktur, Desa Tejoasri masuk dalam 10 besar nominasi desa mandiri berprestasi tingkat provinsi tahun ini.</p><p>Tim penilai lapangan dijadwalkan akan mengunjungi desa pada akhir bulan ini untuk melakukan verifikasi data fisik dan wawancara dengan pengurus BUMDes.</p>',
                'event_date' => null,
                'status' => 'published',
            ],
            [
                'title' => 'Rencana Pengembangan Destinasi Eduwisata Pertanian Organik Terpadu',
                'category' => 'berita',
                'content' => '<h2>Konsep Pariwisata Berbasis Alam</h2><p>Pemerintah Desa Tejoasri bersama gabungan kelompok tani (Gapoktan) merancang masterplan eduwisata pertanian berbasis organik terpadu.</p><p>Pengunjung nantinya bisa belajar menanam padi organik, memetik sayuran hidroponik langsung, hingga memberi pakan pada peternakan kambing terintegrasi yang pupuk organiknya diolah kembali menjadi pupuk kompos.</p>',
                'event_date' => null,
                'status' => 'draft',
            ],
            [
                'title' => 'Pameran Hasil Kerajinan Bambu Desa Tejoasri Sukses Pukau Pengunjung Event Kabupaten',
                'category' => 'kegiatan',
                'content' => '<h2>Produk Desa Tembus Pasar Kabupaten</h2><p>Produk kerajinan anyaman bambu premium berupa tas, wadah hantaran, dan perlengkapan dekorasi dari Tejoasri mencatatkan transaksi fantastis pada ajang expo kerajinan tingkat kabupaten kemarin.</p><p>Hampir seluruh produk display terjual habis dan perajin mendapatkan beberapa kontrak pesanan rutin bulanan dari pembeli luar kota.</p>',
                'event_date' => now()->subDays(2),
                'status' => 'published',
            ],
            [
                'title' => 'Rapat Koordinasi Evaluasi Keuangan Semester 1 BUMDes Tejoasri',
                'category' => 'kegiatan',
                'content' => '<h2>Transparansi & Akuntabilitas Keuangan</h2><p>Pengurus BUMDes Tejoasri melaksanakan rapat koordinasi dengan kepala desa dan badan permusyawaratan desa (BPD) untuk mengevaluasi laporan keuangan semester pertama.</p><p>Hasil evaluasi menunjukkan pertumbuhan omzet sebesar 15% yang didominasi oleh kontribusi unit usaha pengelolaan air bersih dan persewaan alat pertanian modern.</p>',
                'event_date' => null,
                'status' => 'published',
            ],
            [
                'title' => 'Workshop Pembuatan Pupuk Organik Cair dari Limbah Rumah Tangga',
                'category' => 'event',
                'content' => '<h2>Pertanian Ramah Lingkungan</h2><p>Menyambut musim tanam baru, para petani diundang dalam workshop praktis pengolahan sampah basah dapur menjadi pupuk organik cair yang kaya unsur hara makro.</p><p>Workshop dipimpin langsung oleh praktisi pertanian organik berpengalaman dan setiap peserta diberikan sampel starter bakteri gratis untuk dipraktikkan di rumah masing-masing.</p>',
                'event_date' => now()->addDays(20),
                'status' => 'published',
            ],
        ];

        foreach ($articles as $art) {
            $art['slug'] = Str::slug($art['title']) . '-' . Str::random(5);
            Article::create($art);
        }
    }
}
