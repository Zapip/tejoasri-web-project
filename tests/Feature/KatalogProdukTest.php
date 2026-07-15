<?php

use App\Models\Usaha;
use App\Models\Produk;
use Illuminate\Support\Str;

test('visitor can view public product catalogue', function () {
    $usaha = Usaha::create([
        'nama_usaha' => 'Usaha Test BUMDes',
        'slug' => 'usaha-test-bumdes',
        'kategori' => 'bumdes',
    ]);
    
    $produk = $usaha->produks()->create([
        'nama_produk' => 'Beras Organik Tejoasri',
        'slug' => 'beras-organik-tejoasri',
        'is_available' => true,
        'harga' => 15000,
    ]);

    $this->get(route('produk.index'))
        ->assertOk()
        ->assertSee('Beras Organik Tejoasri')
        ->assertSee('Rp 15.000');
});

test('visitor can search products in catalogue', function () {
    $usaha = Usaha::create([
        'nama_usaha' => 'Usaha Cari',
        'slug' => 'usaha-cari',
        'kategori' => 'umkm',
    ]);
    
    $produk1 = $usaha->produks()->create([
        'nama_produk' => 'Keripik Tempe Enak',
        'slug' => 'keripik-tempe-enak',
        'is_available' => true,
    ]);

    $produk2 = $usaha->produks()->create([
        'nama_produk' => 'Beras Ketan Putih',
        'slug' => 'beras-ketan-putih',
        'is_available' => true,
    ]);

    $this->get(route('produk.index', ['q' => 'Keripik']))
        ->assertOk()
        ->assertSee('Keripik Tempe Enak')
        ->assertDontSee('Beras Ketan Putih');
});

test('visitor can filter products by business category', function () {
    $usahaBumdes = Usaha::create([
        'nama_usaha' => 'Bumdes Usaha',
        'slug' => 'bumdes-usaha',
        'kategori' => 'bumdes',
    ]);
    $usahaUmkm = Usaha::create([
        'nama_usaha' => 'Umkm Usaha',
        'slug' => 'umkm-usaha',
        'kategori' => 'umkm',
    ]);

    $produk1 = $usahaBumdes->produks()->create([
        'nama_produk' => 'Produk BUMDes Khas',
        'slug' => 'produk-bumdes-khas',
        'is_available' => true,
    ]);

    $produk2 = $usahaUmkm->produks()->create([
        'nama_produk' => 'Produk UMKM Khas',
        'slug' => 'produk-umkm-khas',
        'is_available' => true,
    ]);

    $this->get(route('produk.index', ['kategori' => 'bumdes']))
        ->assertOk()
        ->assertSee('Produk BUMDes Khas')
        ->assertDontSee('Produk UMKM Khas');
});

test('visitor can sort products in catalogue', function () {
    $usaha = Usaha::create([
        'nama_usaha' => 'Usaha Sort',
        'slug' => 'usaha-sort',
        'kategori' => 'umkm',
    ]);

    $produkMurah = $usaha->produks()->create([
        'nama_produk' => 'Produk Murah Sekali',
        'slug' => 'produk-murah-sekali',
        'harga' => 1000,
        'is_available' => true,
    ]);

    $produkMahal = $usaha->produks()->create([
        'nama_produk' => 'Produk Mahal Sekali',
        'slug' => 'produk-mahal-sekali',
        'harga' => 999999,
        'is_available' => true,
    ]);

    // Test sort cheapest
    $responseAsc = $this->get(route('produk.index', ['sort' => 'price_asc']));
    $responseAsc->assertOk();
    
    // Check order in HTML structure: Murah appears before Mahal
    $html = $responseAsc->getContent();
    $posMurah = strpos($html, 'Produk Murah Sekali');
    $posMahal = strpos($html, 'Produk Mahal Sekali');
    expect($posMurah)->toBeLessThan($posMahal);

    // Test sort most expensive
    $responseDesc = $this->get(route('produk.index', ['sort' => 'price_desc']));
    $responseDesc->assertOk();
    
    $htmlDesc = $responseDesc->getContent();
    $posMurahDesc = strpos($htmlDesc, 'Produk Murah Sekali');
    $posMahalDesc = strpos($htmlDesc, 'Produk Mahal Sekali');
    expect($posMahalDesc)->toBeLessThan($posMurahDesc);
});
