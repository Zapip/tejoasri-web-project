<x-layouts::public>
    {{-- Hero Image Section --}}
    <section class="relative w-full" style="height: 480px; background-color: var(--color-surface-container-high);">
        @if($usaha->primaryImage)
            <img src="{{ Storage::url($usaha->primaryImage->file_path) }}"
                 alt="{{ $usaha->nama_usaha }}"
                 class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center" style="color: var(--color-outline-variant);">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                </svg>
            </div>
        @endif
    </section>

    {{-- Content Section --}}
    <section class="section-spacing" style="background-color: var(--color-surface-container-lowest); margin-top: -80px; position: relative; z-index: 10;">
        <div class="container-page">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                {{-- Left: Main Info --}}
                <div class="lg:col-span-2 bg-white rounded-xl p-8 md:p-10" style="box-shadow: var(--shadow-lg); margin-top: -60px;">
                    {{-- Category Badge --}}
                    <span class="badge {{ $usaha->kategori === 'bumdes' ? 'badge-bumdes' : 'badge-umkm' }} mb-4">
                        {{ $usaha->kategori === 'bumdes' ? 'BUMDes' : 'UMKM' }}
                    </span>

                    {{-- Title --}}
                    <h1 class="text-display-lg-mobile md:text-display-lg mb-3" style="color: var(--color-on-surface);">
                        {{ $usaha->nama_usaha }}
                    </h1>

                    {{-- Pengelola --}}
                    @if($usaha->pengelola)
                        <p class="text-body-md mb-6" style="color: var(--color-text-muted);">
                            Dikelola oleh: <span class="font-medium" style="color: var(--color-on-surface);">{{ $usaha->pengelola }}</span>
                        </p>
                    @endif

                    {{-- Description --}}
                    <div class="prose prose-zinc dark:prose-invert max-w-none mb-8">
                        <div class="text-body-lg" style="color: var(--color-text-body); line-height: 1.8;">
                            {!! $usaha->deskripsi !!}
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-wrap items-center gap-3">
                        @if($usaha->kontak_wa)
                            @php
                                $wa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $usaha->kontak_wa));
                            @endphp
                            <a href="https://wa.me/{{ $wa }}" target="_blank" class="btn btn-whatsapp">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                </svg>
                                Hubungi via WhatsApp
                            </a>
                        @endif

                        @if($usaha->toko_online_url)
                            <a href="{{ $usaha->toko_online_url }}" target="_blank" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                </svg>
                                Buka Toko Online
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Right: Location Card --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl p-6 sticky top-24" style="box-shadow: var(--shadow-md);">
                        <h3 class="text-title-lg mb-5 font-semibold" style="color: var(--color-on-surface);">Informasi Lokasi</h3>

                        @if($usaha->alamat)
                            <div class="flex items-start gap-3 mb-5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5 flex-shrink-0" style="color: var(--color-primary-container);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <p class="text-body-md" style="color: var(--color-text-body);">{{ $usaha->alamat }}</p>
                            </div>
                        @endif

                        @if($usaha->map_url)
                            <a href="{{ $usaha->map_url }}" target="_blank"
                               class="btn btn-secondary w-full mt-2"
                               style="border-color: var(--color-outline-variant); color: var(--color-on-surface);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>
                                </svg>
                                Lihat di Google Maps
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Thumbnail Gallery (if multiple images) --}}
            @if($usaha->gallery->count() > 1)
                <div class="mt-10 flex gap-4 overflow-x-auto pb-2" style="scrollbar-width: thin;">
                    @foreach($usaha->gallery as $media)
                        <div class="w-28 h-28 shrink-0 rounded-lg overflow-hidden cursor-pointer border-2 transition-colors duration-200 {{ $media->is_primary ? 'border-2' : 'border-transparent' }} hover:opacity-80"
                             style="{{ $media->is_primary ? 'border-color: var(--color-primary-container);' : '' }}">
                            <img src="{{ Storage::url($media->file_path) }}" alt="Galeri {{ $usaha->nama_usaha }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Product Catalogue --}}
            <div class="mt-16 pt-16 border-t" style="border-color: var(--color-border);">
                <h2 class="text-headline-md mb-8" style="color: var(--color-on-surface);">Produk Unggulan</h2>

                @if($usaha->produks->isEmpty())
                    <div class="text-center py-12 rounded-2xl" style="background-color: var(--color-surface-container-low);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto mb-3" style="color: var(--color-outline-variant);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                        <h3 class="text-title-lg mb-1" style="color: var(--color-on-surface);">Belum ada produk</h3>
                        <p class="text-body-md" style="color: var(--color-text-muted);">Usaha ini belum menambahkan katalog produk.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($usaha->produks as $produk)
                            <div class="card overflow-hidden group">
                                {{-- Product Image --}}
                                <div class="w-full aspect-square overflow-hidden" style="background-color: var(--color-surface-container-low);">
                                    @if($produk->primaryImage)
                                        <img src="{{ Storage::url($produk->primaryImage->file_path) }}"
                                             alt="{{ $produk->nama_produk }}"
                                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                             loading="lazy">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center" style="color: var(--color-outline-variant);">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                {{-- Product Info --}}
                                <div class="p-5">
                                    <h3 class="text-title-md font-semibold mb-2" style="color: var(--color-on-surface);">{{ $produk->nama_produk }}</h3>
                                    <p class="text-body-sm line-clamp-2 mb-4" style="color: var(--color-text-muted);">
                                        {{ $produk->deskripsi ? strip_tags(str_replace(['<p>', '<br>', '<br/>', '<ul>', '<li>'], [' ', ' ', ' ', ' ', ' '], $produk->deskripsi)) : 'Belum ada deskripsi.' }}
                                    </p>

                                    <div class="flex items-center justify-between">
                                        @if($produk->harga)
                                            <p class="text-title-lg font-bold" style="color: var(--color-primary);">
                                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                                @if($produk->satuan)
                                                    <span class="text-body-sm font-normal" style="color: var(--color-text-muted);">/ {{ $produk->satuan }}</span>
                                                @endif
                                            </p>
                                        @else
                                            <p class="text-body-md" style="color: var(--color-text-muted);">Hubungi untuk harga</p>
                                        @endif

                                        @if($usaha->kontak_wa)
                                            @php
                                                $wa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $usaha->kontak_wa));
                                                $text = urlencode("Halo, saya tertarik dengan produk *" . $produk->nama_produk . "* dari " . $usaha->nama_usaha . ".");
                                            @endphp
                                            <a href="https://wa.me/{{ $wa }}?text={{ $text }}" target="_blank" title="Pesan via WhatsApp"
                                               class="p-2 rounded-full transition-colors duration-200 hover:opacity-80"
                                               style="color: var(--color-primary-container);">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </section>
</x-layouts::public>
