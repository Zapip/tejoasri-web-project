<?php

use App\Models\Article;
use App\Models\Setting;
use App\Models\Usaha;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    // Ensure we have a default site setting record
    Setting::query()->delete();
    Setting::create([
        'nama_desa' => 'Tejoasri',
        'alamat_desa' => 'Jl. Raya Tejoasri No. 1',
        'operator_whatsapp' => '628123456789',
        'email_desa' => 'pemdes@tejoasri.desa.id',
        'deskripsi_situs' => 'Situs resmi Portal Ekonomi Desa Tejoasri',
    ]);
});

test('public routes contain required seo meta and og tags', function () {
    // 1. Home Page
    $response = $this->get(route('home'));
    $response->assertOk()
        ->assertSee('<meta name="description"', false)
        ->assertSee('property="og:title"', false)
        ->assertSee('property="og:description"', false)
        ->assertSee('property="og:image"', false)
        ->assertSee('property="og:url"', false)
        ->assertSee('name="twitter:card"', false);

    // Create an Usaha and Article to test show pages
    $usaha = Usaha::create([
        'nama_usaha' => 'BUMDes Barokah',
        'slug' => 'bumdes-barokah',
        'kategori' => 'bumdes',
        'deskripsi' => 'Usaha milik desa Tejoasri',
        'alamat' => 'Tejoasri RT 01/RW 01',
        'kontak_wa' => '628123456789',
    ]);

    $article = Article::create([
        'title' => 'Festival Ekonomi Desa',
        'slug' => 'festival-ekonomi-desa',
        'category' => 'kegiatan',
        'content' => 'Lorem ipsum dolor sit amet.',
        'status' => 'published',
        'event_date' => now(),
    ]);

    // 2. Usaha Detail
    $this->get(route('usaha.show', $usaha->slug))
        ->assertOk()
        ->assertSee('BUMDes Barokah')
        ->assertSee('property="og:type"', false);

    // 3. Kegiatan/Artikel Detail
    $this->get(route('kegiatan.show', $article->slug))
        ->assertOk()
        ->assertSee('Festival Ekonomi Desa')
        ->assertSee('property="og:type"', false);
});

test('sitemap xml works and returns correct structure', function () {
    // Create some data
    $usaha = Usaha::create([
        'nama_usaha' => 'UMKM Kripik Pisang',
        'slug' => 'umkm-kripik-pisang',
        'kategori' => 'umkm',
        'deskripsi' => 'Kripik pisang renyah',
        'alamat' => 'Tejoasri RT 02/RW 01',
        'kontak_wa' => '628123456789',
    ]);

    $article = Article::create([
        'title' => 'Pelatihan UMKM Desa',
        'slug' => 'pelatihan-umkm-desa',
        'category' => 'kegiatan',
        'content' => 'Isi pelatihan.',
        'status' => 'published',
        'event_date' => now(),
    ]);

    $response = $this->get('/sitemap.xml');
    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml')
        ->assertSee(route('home'))
        ->assertSee(route('usaha.index'))
        ->assertSee(route('kegiatan.index'))
        ->assertSee(route('usaha.show', $usaha->slug))
        ->assertSee(route('kegiatan.show', $article->slug));
});

test('robots.txt exists and contains expected rules', function () {
    $path = public_path('robots.txt');
    expect(file_exists($path))->toBeTrue();

    $content = file_get_contents($path);
    expect($content)->toContain('User-agent: *')
        ->toContain('Disallow: /admin/')
        ->toContain('Disallow: /portal-desa/')
        ->toContain('Sitemap:');
});

test('deleting a model with HasGallery auto-deletes physical media files', function () {
    Storage::fake('public');

    $usaha = Usaha::create([
        'nama_usaha' => 'Usaha Gallery Test',
        'slug' => 'usaha-gallery-test',
        'kategori' => 'umkm',
        'deskripsi' => 'Test gallery deletion',
        'alamat' => 'Tejoasri',
        'kontak_wa' => '628123456789',
    ]);

    // Manually create media attached to usaha
    $mediaPath = 'usahas/test-image.webp';
    Storage::disk('public')->put($mediaPath, 'fake content');

    $media = $usaha->gallery()->create([
        'file_path' => $mediaPath,
        'is_primary' => true,
        'sort_order' => 0,
    ]);

    Storage::disk('public')->assertExists($mediaPath);
    $this->assertDatabaseHas('media', [
        'id' => $media->id,
    ]);

    // Delete parent Usaha, should delete both Media record and physical file
    $usaha->delete();

    $this->assertDatabaseMissing('usahas', ['id' => $usaha->id]);
    $this->assertDatabaseMissing('media', ['id' => $media->id]);
    Storage::disk('public')->assertMissing($mediaPath);
});
