<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Slider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'label' => 'Inovasi Pertanian',
                'title' => 'Greenhouse Hidroponik Melon Modern',
                'description' => 'Pemerintah Desa Tejoasri mengadopsi budidaya hidroponik melon modern dalam greenhouse untuk ketahanan pangan mandiri dan pertumbuhan ekonomi lokal.',
                'button_primary_label' => 'Jelajahi Direktori Usaha',
                'button_primary_url' => '/usaha',
                'button_product_label' => 'Produk Olahan Ikan',
                'button_secondary_label' => 'Berita Kegiatan',
                'button_secondary_url' => '/kegiatan',
                'sort_order' => 1,
                'image_name' => 'hero-slide-1.png',
            ],
            [
                'label' => 'Pesona Alam Desa',
                'title' => 'Hamparan Sawah & Alam Yang Asri',
                'description' => 'Terletak di bantaran Bengawan Solo, Desa Tejoasri, Kecamatan Laren menyuguhkan harmoni kehidupan pedesaan yang damai dan asri.',
                'button_primary_label' => 'Jelajahi Direktori Usaha',
                'button_primary_url' => '/usaha',
                'button_product_label' => 'Produk Olahan Ikan',
                'button_secondary_label' => 'Berita Kegiatan',
                'button_secondary_url' => '/kegiatan',
                'sort_order' => 2,
                'image_name' => 'hero-slide-2.png',
            ],
            [
                'label' => 'Kerajinan & Produk Lokal',
                'title' => 'Pemberdayaan Kreatif UMKM Warga',
                'description' => 'Kemandirian ekonomi didukung oleh aneka kerajinan anyaman bambu dan tenun tradisional buatan tangan pengrajin lokal Desa Tejoasri.',
                'button_primary_label' => 'Jelajahi Direktori Usaha',
                'button_primary_url' => '/usaha',
                'button_product_label' => 'Produk Olahan Ikan',
                'button_secondary_label' => 'Berita Kegiatan',
                'button_secondary_url' => '/kegiatan',
                'sort_order' => 3,
                'image_name' => 'hero-slide-3.png',
            ],
        ];

        foreach ($slides as $slideData) {
            $imageName = $slideData['image_name'];
            unset($slideData['image_name']);

            $slider = Slider::create($slideData);

            // Copy static image to public storage and link polymorphic Media
            $srcPath = public_path($imageName);
            if (file_exists($srcPath)) {
                $destFolder = 'sliders';
                $destPath = $destFolder.'/'.$imageName;

                // Ensure directory exists
                Storage::disk('public')->makeDirectory($destFolder);

                // Copy file contents
                Storage::disk('public')->put($destPath, file_get_contents($srcPath));

                // Create Media record
                $media = new Media([
                    'file_path' => $destPath,
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
                $slider->gallery()->save($media);
            }
        }
    }
}
