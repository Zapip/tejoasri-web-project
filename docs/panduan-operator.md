# Buku Panduan Operator — Portal Ekonomi Desa Tejoasri

**Versi Dokumen:** 1.0 (Interim)
**Tanggal:** Juli 2026

---

## Kata Pengantar

Selamat datang di **Buku Panduan Operator Portal Ekonomi Desa Tejoasri**.

Buku ini disusun khusus untuk membantu Anda — para operator (staf desa) — dalam mengelola konten website **Portal Ekonomi Desa Tejoasri**. Website ini berfungsi sebagai etalase digital yang menampilkan seluruh usaha ekonomi desa, baik milik **BUMDes** (Badan Usaha Milik Desa) maupun **UMKM** (Usaha Mikro, Kecil, dan Menengah milik warga).

Panduan ini ditulis dengan bahasa yang sederhana dan langkah demi langkah, sehingga Anda tidak perlu memiliki keahlian teknis untuk mengikutinya. Cukup ikuti setiap instruksi sesuai urutan yang tertulis.

> **📌 Catatan Versi:** Dokumen ini adalah versi awal panduan operator dan akan diperbarui dengan tangkapan layar (screenshot) asli pada revisi berikutnya. Saat ini, titik-titik yang membutuhkan screenshot ditandai dengan placeholder `[screenshot]`.

---

## Daftar Isi

- [Bab 1: Memulai (Getting Started)](#bab-1-memulai)
  - [1.1 Cara Login ke Dashboard Operator](#11-cara-login-ke-dashboard-operator)
  - [1.2 Tampilan Dashboard Setelah Login](#12-tampilan-dashboard-setelah-login)
  - [1.3 Mengenal Menu Navigasi](#13-mengenal-menu-navigasi)
  - [1.4 Cara Logout dengan Aman](#14-cara-logout-dengan-aman)
- [Bab 2: Mengelola Usaha (BUMDes & UMKM)](#bab-2-mengelola-usaha)
  - [2.1 Melihat Daftar Usaha](#21-melihat-daftar-usaha)
  - [2.2 Menambah Usaha Baru](#22-menambah-usaha-baru)
  - [2.3 Mengedit Usaha](#23-mengedit-usaha)
  - [2.4 Menghapus Usaha](#24-menghapus-usaha)
  - [2.5 Mengelola Produk dalam Usaha](#25-mengelola-produk-dalam-usaha)
- [Bab 3: Mengelola Kegiatan Ekonomi](#bab-3-mengelola-kegiatan-ekonomi)
  - [3.1 Menambah Kegiatan Baru](#31-menambah-kegiatan-baru)
  - [3.2 Memahami Status Draft dan Published](#32-memahami-status-draft-dan-published)
  - [3.3 Menggunakan Editor Teks (CKEditor)](#33-menggunakan-editor-teks-ckeditor)
  - [3.4 Mengedit dan Menghapus Kegiatan](#34-mengedit-dan-menghapus-kegiatan)
- [Bab 4: Panduan Upload Foto](#bab-4-panduan-upload-foto)
  - [4.1 Ketentuan Teknis File Foto](#41-ketentuan-teknis-file-foto)
  - [4.2 Tips Foto yang Bagus](#42-tips-foto-yang-bagus)
- [Bab 5: Mengelola Akun Operator Lain](#bab-5-mengelola-akun-operator-lain)
  - [5.1 Menambah Operator Baru](#51-menambah-operator-baru)
  - [5.2 Mengubah Password Operator](#52-mengubah-password-operator)
  - [5.3 Menghapus Akun Operator](#53-menghapus-akun-operator)
- [Bab 6: Pengaturan Website (Setting)](#bab-6-pengaturan-website)
- [Bab 7: Tips & Troubleshooting](#bab-7-tips--troubleshooting)
- [Lampiran: Daftar Istilah](#lampiran-daftar-istilah)

---

## Bab 1: Memulai

### 1.1 Cara Login ke Dashboard Operator

Alamat login dashboard berbeda dari alamat website utama yang dilihat pengunjung.

> ⚠️ **Perhatian:** Alamat login bersifat **rahasia** dan hanya untuk operator. Jangan bagikan alamat ini kepada pihak yang tidak berwenang.

**Langkah-langkah:**

1. Buka browser (Google Chrome, Mozilla Firefox, atau Microsoft Edge) di komputer atau HP Anda.
2. Ketikkan alamat login berikut di kolom alamat browser:

   ```
   [MASUKKAN URL LOGIN DI SINI]
   ```

3. Anda akan melihat halaman login dengan logo desa dan formulir masuk.

   [screenshot: halaman-login]

4. Masukkan **Alamat Email** yang sudah didaftarkan oleh tim developer atau operator lain.
5. Masukkan **Password** Anda.
6. Centang **"Ingat saya"** jika Anda menggunakan komputer pribadi (jangan centang jika menggunakan komputer umum/bersama).
7. Klik tombol **"Masuk"**.
8. Jika berhasil, Anda akan langsung masuk ke halaman Dashboard.

> 💡 **Tips:** Jika Anda salah memasukkan email atau password, akan muncul pesan kesalahan berwarna merah. Periksa kembali ejaan email dan password Anda.

---

### 1.2 Tampilan Dashboard Setelah Login

Setelah berhasil login, Anda akan melihat halaman **Dashboard Operator** yang menampilkan ringkasan data:

[screenshot: halaman-dashboard]

Dashboard menampilkan **4 kartu statistik** utama:

| Kartu | Keterangan |
|---|---|
| **Usaha BUMDes** | Jumlah unit usaha milik desa yang terdaftar |
| **UMKM Warga** | Jumlah usaha mikro milik warga yang terdaftar |
| **Total Produk** | Jumlah seluruh produk/komoditas dari semua usaha |
| **Total Artikel** | Jumlah kegiatan/berita yang sudah ditulis |

Di bawah kartu statistik, Anda juga akan melihat:
- **Distribusi Usaha** — persentase BUMDes vs UMKM
- **Kegiatan Terbaru** — 5 artikel kegiatan yang baru saja ditulis
- **Produk Terbaru** — 5 produk terbaru yang ditambahkan
- **Usaha Terbaru** — 5 usaha terbaru yang didaftarkan

---

### 1.3 Mengenal Menu Navigasi

Di sisi kiri layar (atau ikon menu ☰ di HP), Anda akan melihat menu navigasi utama:

[screenshot: sidebar-navigasi]

| Menu | Fungsi |
|---|---|
| **Dashboard** | Kembali ke halaman ringkasan utama |
| **Usaha** | Mengelola daftar usaha BUMDes dan UMKM |
| **Kegiatan Ekonomi** | Menulis dan mengelola berita/event/kegiatan |
| **Slide Hero** | Mengelola gambar banner di halaman utama website |
| **Operator** | Mengelola akun operator lain |
| **Pengaturan** | Mengubah informasi dasar website (nama desa, kontak, dll.) |
| **Lihat Website** | Membuka halaman website yang dilihat pengunjung (di tab baru) |

---

### 1.4 Cara Logout dengan Aman

Selalu logout setelah selesai bekerja, terutama jika menggunakan komputer bersama.

1. Klik **nama Anda** atau **ikon profil** yang ada di bagian bawah menu navigasi (desktop) atau pojok kanan atas (HP).
2. Akan muncul menu dropdown.
3. Klik **"Keluar"**.
4. Anda akan kembali ke halaman login.

[screenshot: menu-logout]

> ⚠️ **Perhatian:** Jangan lupa logout jika menggunakan komputer kantor desa yang digunakan bersama. Ini penting agar orang lain tidak bisa mengedit konten website tanpa izin.

**Ringkasan Bab 1:** Anda telah mempelajari cara login, memahami tampilan dashboard, mengenal menu navigasi, dan cara logout yang aman.

---

## Bab 2: Mengelola Usaha

Pada bab ini, Anda akan mempelajari cara mengelola data usaha BUMDes dan UMKM yang ditampilkan di website.

### 2.1 Melihat Daftar Usaha

1. Klik menu **"Usaha"** di navigasi kiri.
2. Anda akan melihat tabel berisi daftar semua usaha yang sudah terdaftar.

   [screenshot: daftar-usaha]

3. Tabel menampilkan kolom: **Nama Usaha**, **Kategori** (BUMDes/UMKM), **Pengelola**, dan **Aksi** (tombol-tombol untuk mengelola).
4. Jika usaha terlalu banyak, gunakan tombol halaman di bagian bawah tabel untuk berpindah halaman.

---

### 2.2 Menambah Usaha Baru

1. Di halaman Daftar Usaha, klik tombol **"+ Tambah Usaha"** di pojok kanan atas.
2. Anda akan melihat formulir Tambah Usaha Baru.

   [screenshot: form-tambah-usaha]

3. Isi setiap kolom formulir:

| Kolom | Wajib? | Keterangan |
|---|---|---|
| **Nama Usaha** | ✅ Ya | Nama lengkap usaha. Contoh: "Kripik Tempe Makmur", "Greenhouse Melon Tejoasri" |
| **Kategori** | ✅ Ya | Pilih **UMKM (Warga)** untuk usaha milik warga, atau **BUMDes (Desa)** untuk usaha milik desa |
| **Deskripsi Usaha** | Tidak | Penjelasan tentang usaha ini. Bisa berisi sejarah singkat, keunggulan, atau jenis produk yang ditawarkan. Kolom ini menggunakan editor teks (lihat [Bab 3.3](#33-menggunakan-editor-teks-ckeditor) untuk cara penggunaannya) |
| **Nama Pengelola / Pemilik** | ✅ Ya | Nama orang yang bertanggung jawab atas usaha. Contoh: "Bpk. Budi" |
| **Kontak WhatsApp** | ✅ Ya | Nomor HP WhatsApp pengelola usaha (tanpa spasi atau tanda minus). Contoh: `081234567890` |
| **Alamat Lengkap** | Tidak | Alamat fisik usaha. Contoh: "Dusun Krajan RT 01 RW 02" |
| **Link Google Maps** | Tidak | Link lokasi usaha dari Google Maps (lihat panduan di bawah) |
| **Link Toko Online** | Tidak | Link toko di marketplace seperti Shopee, Tokopedia, dll. Contoh: `https://shopee.co.id/tokoanda` |
| **Foto Usaha / Produk Andalan** | Tidak | Unggah satu atau lebih foto usaha/produk. Foto pertama yang diunggah akan menjadi **foto utama** yang tampil di daftar usaha |

4. Setelah semua terisi, klik tombol **"Simpan Usaha"**.
5. Anda akan kembali ke halaman Daftar Usaha dan melihat pesan sukses berwarna hijau.

#### Cara Mendapatkan Link Google Maps

1. Buka aplikasi **Google Maps** di HP atau buka `maps.google.com` di browser komputer.
2. Cari lokasi usaha (ketik nama tempat atau alamat).
3. Setelah lokasi ditemukan, ketuk/klik pada lokasi tersebut.
4. **Di HP:** Ketuk tombol **"Bagikan"** (ikon panah), lalu pilih **"Salin link"**.
5. **Di komputer:** Klik tombol **"Bagikan"** di panel kiri, lalu klik **"Salin link"**.
6. Tempel (paste) link tersebut ke kolom **Link Google Maps** di formulir.

> 💡 **Tips:** Link Google Maps biasanya diawali dengan `https://maps.google.com/` atau `https://goo.gl/maps/`. Pastikan Anda menempel link yang lengkap.

---

### 2.3 Mengedit Usaha

1. Di halaman Daftar Usaha, cari usaha yang ingin diedit.
2. Klik tombol **"Edit"** (ikon pensil) di kolom Aksi pada baris usaha tersebut.

   [screenshot: tombol-aksi-usaha]

3. Formulir edit akan muncul dengan data yang sudah terisi sebelumnya.
4. Ubah kolom yang perlu diperbarui.
5. Jika ingin menambah foto baru, pilih file foto di bagian **Foto Usaha**. Foto lama tetap tersimpan.
6. Klik tombol **"Simpan Usaha"** untuk menyimpan perubahan.

---

### 2.4 Menghapus Usaha

> ⚠️ **Perhatian:** Usaha yang dihapus **tidak dapat dikembalikan**. Semua **produk** di dalam usaha tersebut juga akan ikut **terhapus secara permanen**. Pastikan Anda benar-benar yakin sebelum menghapus.

1. Di halaman Daftar Usaha, cari usaha yang ingin dihapus.
2. Klik tombol **"Hapus"** (ikon tempat sampah, berwarna merah) di kolom Aksi.
3. Akan muncul **jendela konfirmasi** yang bertanya apakah Anda yakin.

   [screenshot: konfirmasi-hapus-usaha]

4. Klik **"Hapus Usaha"** jika Anda yakin, atau klik **"Batal"** jika ingin membatalkan.

---

### 2.5 Mengelola Produk dalam Usaha

Setiap usaha bisa memiliki banyak produk. Produk ditampilkan di halaman detail usaha pada website.

#### Melihat Daftar Produk

1. Di halaman Daftar Usaha, klik tombol **"Produk"** (ikon toko) di kolom Aksi pada usaha yang diinginkan.
2. Anda akan melihat daftar produk milik usaha tersebut.

   [screenshot: daftar-produk]

#### Menambah Produk Baru

1. Di halaman Daftar Produk, klik tombol **"+ Tambah Produk"**.
2. Isi formulir:

| Kolom | Wajib? | Keterangan |
|---|---|---|
| **Nama Produk** | ✅ Ya | Nama produk. Contoh: "Keripik Ikan Bandeng", "Melon Golden" |
| **Harga** | Tidak | Harga jual produk dalam Rupiah (angka saja, tanpa "Rp" atau titik). Contoh: `15000`. Jika dikosongkan, di website akan muncul teks "Hubungi untuk harga" |
| **Satuan** | Tidak | Satuan harga. Contoh: "Pcs", "Kg", "Pax", "Bungkus" |
| **Deskripsi Produk** | Tidak | Penjelasan singkat tentang produk. Menggunakan editor teks |
| **Status Tersedia** | — | Geser tombol untuk menandai apakah produk ini sedang tersedia atau tidak |
| **Foto Produk** | Tidak | Unggah satu atau lebih foto produk |

3. Klik **"Simpan Produk"**.

#### Mengedit Produk

1. Di daftar produk, klik tombol **"Edit"** pada produk yang ingin diubah.
2. Perbarui informasi yang diperlukan.
3. Klik **"Simpan Produk"**.

#### Menghapus Produk

> ⚠️ **Perhatian:** Produk yang dihapus tidak dapat dikembalikan.

1. Di daftar produk, klik tombol **"Hapus"** pada produk yang ingin dihapus.
2. Konfirmasi penghapusan pada jendela yang muncul.

**Ringkasan Bab 2:** Anda telah mempelajari cara melihat, menambah, mengedit, dan menghapus usaha beserta produk-produknya.

---

## Bab 3: Mengelola Kegiatan Ekonomi

Menu **Kegiatan Ekonomi** digunakan untuk menulis dan mempublikasikan berita, event, atau kegiatan ekonomi desa.

### 3.1 Menambah Kegiatan Baru

1. Klik menu **"Kegiatan Ekonomi"** di navigasi kiri.
2. Klik tombol **"+ Tambah Artikel"** di pojok kanan atas.
3. Isi formulir:

   [screenshot: form-tambah-kegiatan]

| Kolom | Wajib? | Keterangan |
|---|---|---|
| **Judul Artikel** | ✅ Ya | Judul berita/kegiatan. Contoh: "Panen Raya Melon Desa Tejoasri Berjalan Sukses" |
| **Kategori** | ✅ Ya | Pilih salah satu: **Kegiatan Ekonomi** (kegiatan rutin/program), **Berita Desa** (informasi umum), atau **Event Ekonomi** (acara khusus) |
| **Tanggal Event** | Tidak | Tanggal pelaksanaan kegiatan (jika relevan). Klik kolom dan pilih tanggal dari kalender |
| **Status Publikasi** | ✅ Ya | Pilih **Draft** atau **Published** (lihat penjelasan di [Bab 3.2](#32-memahami-status-draft-dan-published)) |
| **Isi Konten Artikel** | ✅ Ya | Tulis isi berita/kegiatan di editor teks (lihat [Bab 3.3](#33-menggunakan-editor-teks-ckeditor)) |
| **Foto Dokumentasi / Galeri** | Tidak | Unggah satu atau lebih foto. Foto pertama menjadi **thumbnail** (gambar kecil di daftar kegiatan), sisanya menjadi galeri dokumentasi |

4. Klik **"Simpan Artikel"**.

---

### 3.2 Memahami Status Draft dan Published

| Status | Arti | Kapan Digunakan? |
|---|---|---|
| **Draft (Arsip)** | Artikel tersimpan di dashboard tetapi **belum ditampilkan** ke pengunjung website | Gunakan saat tulisan belum selesai, atau masih menunggu persetujuan atasan. Anda bisa kembali mengeditnya kapan saja |
| **Published (Tampil)** | Artikel **langsung ditampilkan** di website dan bisa dilihat oleh semua pengunjung | Gunakan saat tulisan sudah final dan siap untuk dipublikasikan |

> 💡 **Tips:** Jika ragu, simpan dulu sebagai **Draft**. Anda bisa mengubahnya menjadi **Published** kapan saja melalui menu edit.

---

### 3.3 Menggunakan Editor Teks (CKEditor)

Kolom **Isi Konten Artikel** dan **Deskripsi** menggunakan editor teks khusus yang disebut CKEditor. Editor ini mirip seperti Microsoft Word versi sederhana.

[screenshot: editor-ckeditor]

Berikut tombol-tombol yang tersedia pada toolbar editor:

| Tombol | Fungsi | Cara Pakai |
|---|---|---|
| **Heading** | Membuat judul/subjudul di dalam artikel | Klik dropdown "Heading", pilih ukuran (Heading 1 = paling besar, Heading 3 = kecil) |
| **B (Bold)** | Menebalkan teks | Blok/sorot teks, lalu klik tombol **B** |
| **I (Italic)** | Memiringkan teks | Blok/sorot teks, lalu klik tombol **I** |
| **🔗 Link** | Menyisipkan tautan/link | Blok teks yang ingin dijadikan link, klik ikon rantai 🔗, masukkan alamat website |
| **• Bullet List** | Membuat daftar dengan titik-titik | Klik tombol bullet list, lalu ketik per poin. Tekan Enter untuk poin berikutnya |
| **1. Numbered List** | Membuat daftar bernomor | Klik tombol numbered list, lalu ketik per poin |
| **" Blockquote** | Membuat kutipan/catatan yang terindentasi | Klik tombol quote, lalu ketik teks kutipan |
| **↩ Undo** | Membatalkan perubahan terakhir | Klik panah balik kiri |
| **↪ Redo** | Mengulangi perubahan yang dibatalkan | Klik panah balik kanan |

> 💡 **Tips:** Anda juga bisa menggunakan pintasan keyboard: **Ctrl+B** untuk tebal, **Ctrl+I** untuk miring, **Ctrl+Z** untuk membatalkan.

---

### 3.4 Mengedit dan Menghapus Kegiatan

#### Mengedit Kegiatan

1. Di halaman daftar kegiatan, klik tombol **"Edit"** pada artikel yang ingin diubah.
2. Ubah informasi yang diperlukan (judul, isi, status, foto, dll.).
3. Klik **"Simpan Artikel"**.

> 💡 **Tips:** Anda bisa mengubah status dari **Draft** ke **Published** (atau sebaliknya) melalui kolom Status Publikasi saat mengedit.

#### Menghapus Kegiatan

> ⚠️ **Perhatian:** Kegiatan yang dihapus tidak dapat dikembalikan, termasuk semua foto dokumentasinya.

1. Di halaman daftar kegiatan, klik tombol **"Hapus"** pada artikel yang ingin dihapus.
2. Konfirmasi penghapusan pada jendela yang muncul.

**Ringkasan Bab 3:** Anda telah mempelajari cara mengelola kegiatan ekonomi, memahami status Draft/Published, dan menggunakan editor teks.

---

## Bab 4: Panduan Upload Foto

### 4.1 Ketentuan Teknis File Foto

| Ketentuan | Detail |
|---|---|
| **Format yang didukung** | JPG (JPEG), PNG, dan WebP |
| **Ukuran maksimal per file** | **7 MB** (7168 KB) |
| **Jumlah foto** | Bisa mengunggah **lebih dari satu foto** sekaligus |
| **Foto pertama** | Otomatis menjadi **foto utama/cover** yang tampil di daftar |

> ⚠️ **Perhatian:** Jika foto melebihi 7 MB, upload akan gagal dan muncul pesan error. Lihat [Bab 7](#bab-7-tips--troubleshooting) untuk cara mengecilkan ukuran foto.

---

### 4.2 Tips Foto yang Bagus

Foto yang bagus akan membuat usaha dan produk terlihat lebih menarik bagi pengunjung website.

1. **Gunakan pencahayaan yang cukup** — Foto di tempat yang terang (dekat jendela atau di luar ruangan saat siang hari). Hindari foto yang gelap atau berbayang. Jika memotret di dalam ruangan, nyalakan semua lampu.

2. **Gunakan latar belakang yang bersih dan rapi** — Letakkan produk di atas meja bersih dengan latar belakang polos (dinding putih, kain polos, atau papan kayu). Hindari latar belakang yang berantakan atau terlalu ramai.

3. **Foto dari dekat dan fokus** — Pastikan objek utama (produk/usaha) berada di tengah foto dan terlihat jelas. Hindari memotret dari terlalu jauh sehingga produk terlihat kecil.

4. **Gunakan orientasi mendatar (landscape)** — Foto dengan posisi mendatar/horizontal akan tampil lebih baik di website dibanding foto tegak/vertikal (portrait).

> 💡 **Tips:** Rasio foto **4:3** atau **16:10** (mendatar) menghasilkan tampilan paling konsisten di website. Kebanyakan kamera HP sudah menggunakan rasio ini secara default.

**Ringkasan Bab 4:** Gunakan foto JPG/PNG/WebP maksimal 7 MB, dengan pencahayaan baik, latar bersih, fokus dekat, dan orientasi mendatar.

---

## Bab 5: Mengelola Akun Operator Lain

> **📌 Penting:** Tidak ada fitur pendaftaran mandiri di website ini. Hanya operator yang **sudah login** yang bisa membuat akun operator baru.

### 5.1 Menambah Operator Baru

1. Klik menu **"Operator"** di navigasi kiri.
2. Klik tombol **"+ Tambah Operator"**.
3. Isi formulir:

   [screenshot: form-tambah-operator]

| Kolom | Keterangan |
|---|---|
| **Nama Lengkap** | Nama lengkap operator baru. Contoh: "Ahmad Fauzi" |
| **Alamat Email** | Email yang akan digunakan untuk login. Contoh: `ahmad@tejoasri.desa.id` |
| **Password** | Kata sandi untuk login. **Minimal 8 karakter**. Gunakan kombinasi huruf dan angka |
| **Konfirmasi Password** | Ketik ulang password yang sama persis untuk memastikan tidak salah ketik |

4. Klik **"Simpan Operator"**.
5. Informasikan email dan password kepada operator baru secara langsung (tatap muka atau pesan pribadi). **Jangan kirim password lewat grup chat yang bisa dibaca orang lain.**

---

### 5.2 Mengubah Password Operator

1. Di halaman daftar Operator, klik tombol **"Edit"** pada akun yang ingin diubah passwordnya.
2. Gulir ke bawah ke bagian **"Ubah Password (Opsional)"**.

   [screenshot: form-ubah-password]

3. Masukkan **Password Baru** (minimal 8 karakter).
4. Masukkan **Konfirmasi Password Baru** (ketik ulang password yang sama).
5. Klik **"Simpan Perubahan"**.

> 💡 **Tips:** Jika Anda hanya ingin mengubah nama atau email tanpa mengganti password, biarkan kolom password **kosong**. Password lama tetap berlaku.

---

### 5.3 Menghapus Akun Operator

> ⚠️ **Perhatian:** Akun yang dihapus tidak dapat dikembalikan. Operator tersebut tidak akan bisa login lagi kecuali dibuatkan akun baru.

1. Di halaman daftar Operator, klik tombol **"Hapus"** pada akun yang ingin dihapus.
2. Konfirmasi penghapusan pada jendela yang muncul.

> **📌 Penting:** Anda **tidak bisa menghapus akun Anda sendiri** yang sedang digunakan saat ini. Jika akun Anda perlu dihapus, minta operator lain yang melakukannya.

**Ringkasan Bab 5:** Hanya operator yang sudah login yang bisa menambah, mengedit, atau menghapus akun operator lain. Tidak ada pendaftaran mandiri.

---

## Bab 6: Pengaturan Website

Menu **Pengaturan** digunakan untuk mengubah informasi dasar website yang tampil di seluruh halaman (header dan footer).

1. Klik menu **"Pengaturan"** di navigasi kiri.
2. Anda akan melihat formulir pengaturan.

   [screenshot: form-pengaturan]

3. Ubah kolom yang diperlukan:

| Kolom | Keterangan |
|---|---|
| **Nama Desa** | Nama desa yang ditampilkan di website. Contoh: "Tejoasri" |
| **Email Resmi Desa** | Alamat email resmi desa untuk kontak. Contoh: `info@tejoasri.desa.id` |
| **Nomor WhatsApp Operator** | Nomor WhatsApp yang bisa dihubungi oleh pengunjung website. Gunakan format internasional. Contoh: `6281234567890` (awali dengan 62, bukan 0) |
| **Alamat Lengkap Desa** | Alamat lengkap desa yang ditampilkan di footer website. Contoh: "Desa Tejoasri, Kec. Laren, Kab. Lamongan" |
| **Deskripsi Situs** | Kalimat singkat yang menjelaskan website ini. Ditampilkan di mesin pencari seperti Google |

4. Klik **"Simpan Perubahan"**.
5. Perubahan akan langsung terlihat di website publik.

> 💡 **Tips:** Pastikan nomor WhatsApp menggunakan format `62xxxx` (bukan `08xxxx`) agar tombol WhatsApp di website berfungsi dengan benar.

**Ringkasan Bab 6:** Gunakan menu Pengaturan untuk memperbarui informasi desa, kontak, dan deskripsi website.

---

## Bab 7: Tips & Troubleshooting

### 🔑 Lupa Password

Jika Anda lupa password untuk login:

1. Di halaman login, klik tautan **"Lupa password?"** di bawah kolom password.
2. Masukkan alamat email akun Anda.
3. Klik **"Kirim Link Reset Password"**.
4. Periksa inbox email Anda (termasuk folder Spam/Junk).
5. Klik link yang dikirim lewat email untuk membuat password baru.

> ⚠️ **Perhatian:** Jika Anda tidak menerima email reset password, hubungi operator lain atau tim developer untuk mereset password Anda secara manual.

---

### 📷 Foto Gagal Diupload

Jika foto gagal diunggah, kemungkinan penyebabnya:

| Penyebab | Solusi |
|---|---|
| **Ukuran file terlalu besar** (lebih dari 7 MB) | Kecilkan ukuran foto menggunakan aplikasi bawaan HP: buka foto → edit → ubah kualitas/resolusi. Atau gunakan website gratis seperti `tinypng.com` untuk mengompres foto tanpa mengurangi kualitas secara signifikan |
| **Format file tidak didukung** | Pastikan foto berformat **.jpg**, **.png**, atau **.webp**. Format lain seperti .bmp, .gif, .tiff, atau .heic tidak didukung. Jika foto dari iPhone berformat HEIC, ubah pengaturan kamera ke "Paling Kompatibel" di Pengaturan → Kamera → Format |
| **Koneksi internet terputus** | Pastikan koneksi internet stabil. Coba refresh halaman (tekan F5 atau Ctrl+R) dan upload ulang |
| **Nama file mengandung karakter aneh** | Ganti nama file foto menjadi nama sederhana tanpa spasi atau karakter khusus. Contoh: `foto-produk-1.jpg` |

---

### 🌐 Halaman Error / Tidak Bisa Diakses

Jika website menampilkan halaman error atau tidak bisa dibuka:

1. **Coba refresh halaman** — Tekan **F5** atau **Ctrl+R** di keyboard.
2. **Bersihkan cache browser** — Tekan **Ctrl+Shift+Delete**, pilih "Cached images and files", lalu klik "Clear data". Cache (dibaca: "kesy") adalah data sementara yang disimpan browser agar halaman lebih cepat dibuka.
3. **Coba browser lain** — Jika menggunakan Chrome, coba buka di Firefox atau Edge (atau sebaliknya).
4. **Cek koneksi internet** — Pastikan Anda terhubung ke internet dengan membuka website lain (misal: `google.com`).
5. **Tunggu beberapa menit** — Kadang server sedang dalam proses update atau maintenance.

Jika masalah masih berlanjut setelah mencoba semua langkah di atas, hubungi tim developer.

---

### 📞 Butuh Bantuan Teknis?

Jika Anda mengalami masalah yang tidak bisa diselesaikan dengan panduan di atas, hubungi:

```
[MASUKKAN KONTAK DEVELOPER/SUPPORT]
```

Saat menghubungi, sampaikan informasi berikut agar masalah lebih cepat ditangani:
- **Apa yang sedang Anda lakukan** saat masalah terjadi (misal: "sedang menambah usaha baru")
- **Pesan error** yang muncul (jika ada) — foto/screenshot pesan error akan sangat membantu
- **Browser** yang Anda gunakan (Chrome, Firefox, Edge, dll.)
- **Waktu** kejadian (tanggal dan jam)

**Ringkasan Bab 7:** Jika ada masalah, coba langkah-langkah troubleshooting di atas terlebih dahulu. Jika tidak terselesaikan, hubungi tim developer dengan informasi yang lengkap.

---

## Lampiran: Daftar Istilah

| Istilah | Penjelasan |
|---|---|
| **BUMDes** | Badan Usaha Milik Desa — usaha yang dimiliki dan dikelola oleh pemerintah desa |
| **UMKM** | Usaha Mikro, Kecil, dan Menengah — usaha yang dimiliki oleh warga secara mandiri |
| **Dashboard** | Halaman utama setelah login yang menampilkan ringkasan data dan statistik |
| **Operator** | Staf desa yang memiliki akun login dan bertugas mengelola konten website |
| **Slug** | Alamat singkat yang otomatis dibuat dari nama/judul untuk digunakan di link website. Contoh: judul "Panen Melon Sukses" akan menghasilkan slug `panen-melon-sukses`. Anda tidak perlu mengisi ini — sistem membuatnya secara otomatis |
| **Kategori** | Pengelompokan jenis konten. Usaha dikategorikan sebagai BUMDes atau UMKM. Kegiatan dikategorikan sebagai Berita, Event, atau Kegiatan Ekonomi |
| **Featured / Unggulan** | Penanda bahwa suatu usaha atau produk diprioritaskan untuk ditampilkan lebih menonjol di halaman utama |
| **Draft** | Status artikel yang berarti tulisan tersimpan di sistem tetapi belum dipublikasikan (belum bisa dilihat pengunjung) |
| **Published** | Status artikel yang berarti tulisan sudah dipublikasikan dan bisa dilihat oleh semua pengunjung website |
| **Thumbnail** | Gambar kecil yang mewakili sebuah artikel atau usaha di halaman daftar. Biasanya diambil dari foto pertama yang diunggah |
| **Marketplace** | Platform jual beli online seperti Shopee, Tokopedia, Bukalapak, dan sejenisnya |
| **CKEditor** | Nama editor teks yang digunakan di dalam website untuk menulis konten dengan format (tebal, miring, daftar, dll.) — mirip seperti Microsoft Word versi sederhana |
| **Cache** | Data sementara yang disimpan oleh browser agar halaman yang pernah dibuka bisa dimuat lebih cepat di kunjungan berikutnya. Kadang perlu dihapus jika halaman menampilkan data lama |
| **Slide Hero** | Gambar banner besar yang bergeser/bergantian di bagian paling atas halaman utama website |
| **Galeri** | Kumpulan beberapa foto yang ditampilkan bersama di halaman detail kegiatan atau usaha |

---

*Dokumen ini disusun oleh tim pengembang Portal Ekonomi Desa Tejoasri. Jika ada pertanyaan atau saran perbaikan, silakan hubungi [MASUKKAN KONTAK DEVELOPER/SUPPORT].*
