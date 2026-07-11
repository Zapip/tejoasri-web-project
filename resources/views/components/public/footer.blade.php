{{-- Public Footer Component --}}
<footer class="footer">
    <div class="container-page">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-8">
            {{-- Brand & Deskripsi --}}
            <div>
                <h3 class="text-headline-sm mb-4" style="color: var(--color-on-primary);">
                    Portal Ekonomi Desa Tejoasri
                </h3>
                <p class="text-body-md" style="color: var(--color-on-primary-container); opacity: 0.85;">
                    Platform digital untuk mempromosikan dan mendokumentasikan perekonomian Desa Tejoasri — unit usaha BUMDes dan UMKM warga.
                </p>
            </div>

            {{-- Navigasi --}}
            <div>
                <h4 class="text-label-md mb-4 uppercase" style="color: var(--color-on-primary);">
                    Navigasi
                </h4>
                <ul class="flex flex-col gap-2 list-none p-0 m-0">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('usaha.index') }}">Usaha</a></li>
                    <li><a href="{{ route('kegiatan.index') }}">Kegiatan Ekonomi</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h4 class="text-label-md mb-4 uppercase" style="color: var(--color-on-primary);">
                    Kontak
                </h4>
                <ul class="flex flex-col gap-2 list-none p-0 m-0 text-body-md" style="color: var(--color-on-primary-container); opacity: 0.85;">
                    <li>Desa Tejoasri, Kec. Purwodadi</li>
                    <li>Kab. Pasuruan, Jawa Timur</li>
                </ul>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="mt-12 pt-6 border-t flex flex-col md:flex-row justify-between items-center gap-4"
             style="border-color: rgba(255,255,255,0.15);">
            <p class="text-caption" style="color: var(--color-on-primary-container); opacity: 0.6;">
                &copy; {{ date('Y') }} Portal Ekonomi Desa Tejoasri. Hak cipta dilindungi.
            </p>
        </div>
    </div>
</footer>
