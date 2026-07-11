<x-layouts::public>
    {{-- Hero Section Placeholder --}}
    <section class="section-spacing" style="background-color: var(--color-primary-tint);">
        <div class="container-page text-center">
            <h1 class="text-display-lg-mobile md:text-display-lg" style="color: var(--color-primary);">
                Portal Ekonomi Desa Tejoasri
            </h1>
            <p class="text-body-lg mt-4 mx-auto" style="max-width: 600px; color: var(--color-text-body);">
                Mempromosikan dan mendokumentasikan perekonomian desa — unit usaha BUMDes dan UMKM warga Desa Tejoasri.
            </p>
            <div class="mt-8 flex justify-center gap-4">
                <a href="{{ route('usaha.index') }}" class="btn btn-primary btn-lg">
                    Lihat Usaha
                </a>
                <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary btn-lg">
                    Kegiatan Ekonomi
                </a>
            </div>
        </div>
    </section>

    {{-- Statistik Ekonomi Placeholder --}}
    <section class="section-spacing">
        <div class="container-page">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div class="p-8 rounded-xl" style="background-color: var(--color-surface-container-lowest); box-shadow: var(--shadow-md);">
                    <p class="text-display-lg-mobile" style="color: var(--color-primary-container);">0</p>
                    <p class="text-label-md mt-2" style="color: var(--color-text-muted);">Unit BUMDes</p>
                </div>
                <div class="p-8 rounded-xl" style="background-color: var(--color-surface-container-lowest); box-shadow: var(--shadow-md);">
                    <p class="text-display-lg-mobile" style="color: var(--color-primary-container);">0</p>
                    <p class="text-label-md mt-2" style="color: var(--color-text-muted);">UMKM Terdaftar</p>
                </div>
                <div class="p-8 rounded-xl" style="background-color: var(--color-surface-container-lowest); box-shadow: var(--shadow-md);">
                    <p class="text-display-lg-mobile" style="color: var(--color-primary-container);">0</p>
                    <p class="text-label-md mt-2" style="color: var(--color-text-muted);">Total Produk</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Highlight Usaha Placeholder --}}
    <section class="section-spacing" style="background-color: var(--color-surface-container-low);">
        <div class="container-page">
            <h2 class="text-headline-md text-center" style="color: var(--color-on-surface);">Usaha Unggulan</h2>
            <p class="text-body-md text-center mt-2" style="color: var(--color-text-muted);">Akan diisi di Fase 4.6</p>
        </div>
    </section>

    {{-- Highlight Kegiatan Placeholder --}}
    <section class="section-spacing">
        <div class="container-page">
            <h2 class="text-headline-md text-center" style="color: var(--color-on-surface);">Kegiatan Ekonomi Terbaru</h2>
            <p class="text-body-md text-center mt-2" style="color: var(--color-text-muted);">Akan diisi di Fase 4.6</p>
        </div>
    </section>
</x-layouts::public>
