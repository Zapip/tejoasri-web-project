<x-layouts::public>
    <div
        x-data="{ activeImage: '{{ $usaha->primaryImage ? Storage::url($usaha->primaryImage->file_path) : '' }}', fullscreenOpen: false }">
        {{-- Hero Image Section --}}
        <section class="relative w-full" style="height: 480px; background-color: var(--color-surface-container-high);">
            @if($usaha->primaryImage)
                <img :src="activeImage" src="{{ Storage::url($usaha->primaryImage->file_path) }}"
                    alt="{{ $usaha->nama_usaha }}"
                    class="w-full h-full object-cover cursor-zoom-in hover:opacity-95 transition-opacity"
                    @click="fullscreenOpen = true">
            @else
                <div class="w-full h-full flex items-center justify-center" style="color: var(--color-outline-variant);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                    </svg>
                </div>
            @endif
        </section>

        {{-- Fullscreen Lightbox Modal --}}
        @if($usaha->primaryImage)
            <div x-show="fullscreenOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @keydown.escape.window="fullscreenOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4" style="display: none;">

                {{-- Close button --}}
                <button @click="fullscreenOpen = false"
                    class="absolute top-4 right-4 text-white hover:text-gray-300 transition-colors p-2 focus:outline-none"
                    aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                {{-- Fullscreen Image --}}
                <img :src="activeImage" src="{{ Storage::url($usaha->primaryImage->file_path) }}"
                    alt="{{ $usaha->nama_usaha }}" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl"
                    @click.away="fullscreenOpen = false">
            </div>
        @endif

        {{-- Content Section --}}
        <section class="section-spacing"
            style="background-color: var(--color-surface-container-lowest); margin-top: -80px; position: relative; z-index: 10;">
            <div class="container-page">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                    {{-- Left: Main Info --}}
                    <div class="lg:col-span-2 bg-white rounded-xl p-8 md:p-10"
                        style="box-shadow: var(--shadow-lg); margin-top: -60px;">
                        {{-- Category Badge --}}
                        @if($usaha->kategori === 'bumdes')
                            <span class="badge badge-bumdes mb-4 inline-block" data-aos="fade-up"
                                data-aos-delay="100">BUMDes</span>
                        @elseif($usaha->kategori === 'umkm')
                            <span class="badge badge-umkm mb-4 inline-block" data-aos="fade-up"
                                data-aos-delay="100">UMKM</span>
                        @elseif($usaha->kategori === 'keramba_individu')
                            <span class="badge badge-keramba-individu mb-4 inline-block" data-aos="fade-up"
                                data-aos-delay="100">Keramba Perorangan</span>
                        @elseif($usaha->kategori === 'keramba_desa')
                            <span class="badge badge-keramba-desa mb-4 inline-block" data-aos="fade-up"
                                data-aos-delay="100">Keramba Desa</span>
                        @endif

                        {{-- Title --}}
                        <h1 class="text-display-lg-mobile md:text-display-lg mb-3"
                            style="color: var(--color-on-surface);" data-aos="fade-up" data-aos-delay="200">
                            {{ $usaha->nama_usaha }}
                        </h1>

                        {{-- Pengelola --}}
                        @if($usaha->pengelola)
                            <p class="text-body-md mb-6" style="color: var(--color-text-muted);" data-aos="fade-up"
                                data-aos-delay="300">
                                Dikelola oleh: <span class="font-medium"
                                    style="color: var(--color-on-surface);">{{ $usaha->pengelola }}</span>
                            </p>
                        @endif

                        {{-- Description --}}
                        @if($usaha->deskripsi)
                            <div data-aos="fade-up" data-aos-delay="400">
                                @if(strlen(strip_tags($usaha->deskripsi)) > 300)
                                    <article class="prose prose-zinc dark:prose-invert max-w-none mb-8"
                                        x-data="{ expanded: false }">
                                        <div class="relative">
                                            <div :class="expanded ? 'max-h-none pb-4' : 'max-h-[200px] overflow-hidden'"
                                                class="text-body-lg transition-all duration-300"
                                                style="color: var(--color-text-body); line-height: 1.8;">
                                                {!! $usaha->deskripsi !!}
                                            </div>

                                            {{-- Gradient Overlay --}}
                                            <div x-show="!expanded"
                                                class="absolute bottom-0 left-0 w-full h-24 bg-linear-to-t from-white to-transparent pointer-events-none">
                                            </div>
                                        </div>

                                        <button @click="expanded = !expanded"
                                            class="mt-2 text-sm font-semibold flex items-center gap-1 hover:opacity-80 transition-opacity"
                                            style="color: var(--color-primary);">
                                            <span x-text="expanded ? 'Tampilkan Lebih Sedikit' : 'Baca Selengkapnya'"></span>
                                            <svg xmlns="http://www.w3.org/2000/svg" :class="expanded ? 'rotate-180' : ''"
                                                class="h-4 w-4 transition-transform" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                    </article>
                                @else
                                    <article class="prose prose-zinc dark:prose-invert max-w-none mb-8">
                                        <div class="text-body-lg" style="color: var(--color-text-body); line-height: 1.8;">
                                            {!! $usaha->deskripsi !!}
                                        </div>
                                    </article>
                                @endif
                            </div>
                        @endif

                        {{-- Action Buttons --}}
                        <div class="flex flex-wrap items-center gap-3" data-aos="fade-up" data-aos-delay="500">
                            @if($usaha->kontak_wa)
                                @php
                                    $wa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $usaha->kontak_wa));
                                @endphp
                                <a href="https://wa.me/{{ $wa }}" target="_blank" class="btn btn-whatsapp">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                                    </svg>
                                    Hubungi via WhatsApp
                                </a>
                            @endif

                            @if($usaha->toko_online_url)
                                <a href="{{ $usaha->toko_online_url }}" target="_blank" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M15 3h6v6" />
                                        <path d="M10 14 21 3" />
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                    </svg>
                                    Buka Toko Online
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Right: Location Card --}}
                    <div class="lg:col-span-1" data-aos="fade-up" data-aos-delay="300" data-aos-offset="50">
                        <div class="bg-white rounded-xl p-6 sticky top-24" style="box-shadow: var(--shadow-md);">
                            <h3 class="text-title-lg mb-5 font-semibold" style="color: var(--color-on-surface);"
                                data-aos="fade-up" data-aos-delay="100">Informasi Lokasi</h3>

                            @if($usaha->alamat)
                                <div class="flex items-start gap-3 mb-5" data-aos="fade-up" data-aos-delay="200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5 shrink-0"
                                        style="color: var(--color-primary-container);" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    <p class="text-body-md" style="color: var(--color-text-body);">{{ $usaha->alamat }}</p>
                                </div>
                            @endif

                            @if($usaha->map_url)
                                <div data-aos="fade-up" data-aos-delay="300">
                                    <a href="{{ $usaha->map_url }}" target="_blank" class="btn btn-secondary w-full mt-2"
                                        style="border-color: var(--color-outline-variant); color: var(--color-on-surface);">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        Lihat di Google Maps
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Thumbnail Gallery (if multiple images) --}}
                @if($usaha->gallery->count() > 1)
                    <div class="mt-10 flex gap-4 overflow-x-auto pb-2" style="scrollbar-width: thin;">
                        @foreach($usaha->gallery as $media)
                            @php $imageUrl = Storage::url($media->file_path); @endphp
                            <div @click="activeImage = '{{ $imageUrl }}'"
                                class="w-28 h-28 shrink-0 rounded-lg overflow-hidden cursor-pointer border-2 transition-all duration-200 hover:opacity-80 {{ $media->is_primary ? 'border-primary' : 'border-transparent' }}"
                                :class="activeImage === '{{ $imageUrl }}' ? 'border-primary' : 'border-transparent'"
                                style="{{ $media->is_primary ? 'border-color: var(--color-primary-container);' : 'border-color: transparent;' }}"
                                :style="activeImage === '{{ $imageUrl }}' ? 'border-color: var(--color-primary-container);' : 'border-color: transparent;'">
                                <img src="{{ $imageUrl }}" alt="Galeri {{ $usaha->nama_usaha }}"
                                    class="w-full h-full object-cover" loading="lazy">
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Product Catalogue --}}
                <div class="mt-16 pt-16 border-t" style="border-color: var(--color-border);">
                    <h2 class="text-headline-md mb-8" style="color: var(--color-on-surface);">Produk Unggulan</h2>

                    @if($usaha->produks->isEmpty())
                        <div class="text-center py-12 rounded-2xl"
                            style="background-color: var(--color-surface-container-low);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto mb-3"
                                style="color: var(--color-outline-variant);" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                            <h3 class="text-title-lg mb-1" style="color: var(--color-on-surface);">Belum ada produk</h3>
                            <p class="text-body-md" style="color: var(--color-text-muted);">Usaha ini belum menambahkan
                                katalog produk.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach($usaha->produks as $index => $produk)
                                <div class="card overflow-hidden group" data-aos="fade-up"
                                    data-aos-delay="{{ 100 * (($index % 3) + 1) }}" data-aos-offset="50">
                                    {{-- Product Image --}}
                                    <div class="w-full aspect-video overflow-hidden"
                                        style="background-color: var(--color-surface-container-low);">
                                        @if($produk->primaryImage)
                                            <img src="{{ Storage::url($produk->primaryImage->file_path) }}"
                                                alt="{{ $produk->nama_produk }}"
                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                                loading="lazy">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center"
                                                style="color: var(--color-outline-variant);">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Product Info --}}
                                    <div class="p-5">
                                        <h3 class="text-title-md font-semibold mb-2" style="color: var(--color-on-surface);">
                                            {{ $produk->nama_produk }}
                                        </h3>
                                        @php
                                            $cleanDesc = $produk->deskripsi ? trim(strip_tags(str_replace(['<p>', '<br>', '<br/>', '<ul>', '<li>'], [' ', ' ', ' ', ' ', ' '], $produk->deskripsi))) : '';
                                        @endphp
                                        @if($cleanDesc)
                                            <div x-data="{ expanded: false }" class="mb-4">
                                                {{-- Tampilan saat Ciut (Plain Text) --}}
                                                <div x-show="!expanded" class="text-body-sm line-clamp-2"
                                                    style="color: var(--color-text-muted);">
                                                    {{ $cleanDesc }}
                                                </div>

                                                {{-- Tampilan saat Ekspansi (Rich HTML) --}}
                                                <div x-show="expanded" class="prose prose-zinc max-w-none text-body-sm"
                                                    style="color: var(--color-text-muted);">
                                                    {!! $produk->deskripsi !!}
                                                </div>

                                                @if(strlen($cleanDesc) > 90)
                                                    <button @click="expanded = !expanded"
                                                        class="text-xs font-medium mt-1 hover:underline focus:outline-none"
                                                        style="color: var(--color-primary);">
                                                        <span x-text="expanded ? 'Sembunyikan' : 'Baca Selengkapnya'"></span>
                                                    </button>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="flex items-center justify-between">
                                            @if($produk->harga)
                                                <p class="text-title-lg font-bold" style="color: var(--color-primary);">
                                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                                    @if($produk->satuan)
                                                        <span class="text-body-sm font-normal" style="color: var(--color-text-muted);">/
                                                            {{ $produk->satuan }}</span>
                                                    @endif
                                                </p>
                                            @else
                                                <p class="text-body-md" style="color: var(--color-text-muted);">Hubungi untuk harga
                                                </p>
                                            @endif

                                            @if($usaha->kontak_wa)
                                                @php
                                                    $wa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $usaha->kontak_wa));
                                                    $text = urlencode(
                                                        "Assalamualaikum, saya ingin memesan produk dari *" . $usaha->nama_usaha . "*.\n\n" .
                                                        "Produk: *" . $produk->nama_produk . "*\n" .
                                                        "Nama: \n" .
                                                        "Alamat: \n" .
                                                        "Jumlah: \n\n" .
                                                        "Mohon konfirmasi ketersediaan dan total harganya ya Kak. Terima kasih"
                                                    );
                                                @endphp
                                                <a href="https://wa.me/{{ $wa }}?text={{ $text }}" target="_blank"
                                                    title="Pesan via WhatsApp"
                                                    class=" flex gap-2 items-center p-2 rounded-full transition-colors duration-200 hover:opacity-80"
                                                    style="color: var(--color-primary-container);">
                                                    <p class="text-body-md font-semibold">Hubungi</p>
                                                    <svg class="size-6" xmlns="http://www.w3.org/2000/svg"
                                                        xmlns:xlink="http://www.w3.org/1999/xlink"
                                                        viewBox="-2.73 0 1225.016 1225.016">
                                                        <path fill="#E0E0E0"
                                                            d="M1041.858 178.02C927.206 63.289 774.753.07 612.325 0 277.617 0 5.232 272.298 5.098 606.991c-.039 106.986 27.915 211.42 81.048 303.476L0 1225.016l321.898-84.406c88.689 48.368 188.547 73.855 290.166 73.896h.258.003c334.654 0 607.08-272.346 607.222-607.023.056-162.208-63.052-314.724-177.689-429.463zm-429.533 933.963h-.197c-90.578-.048-179.402-24.366-256.878-70.339l-18.438-10.93-191.021 50.083 51-186.176-12.013-19.087c-50.525-80.336-77.198-173.175-77.16-268.504.111-278.186 226.507-504.503 504.898-504.503 134.812.056 261.519 52.604 356.814 147.965 95.289 95.36 147.728 222.128 147.688 356.948-.118 278.195-226.522 504.543-504.693 504.543z" />
                                                        <linearGradient id="a" gradientUnits="userSpaceOnUse" x1="609.77"
                                                            y1="1190.114" x2="609.77" y2="21.084">
                                                            <stop offset="0" stop-color="#20b038" />
                                                            <stop offset="1" stop-color="#60d66a" />
                                                        </linearGradient>
                                                        <path fill="url(#a)"
                                                            d="M27.875 1190.114l82.211-300.18c-50.719-87.852-77.391-187.523-77.359-289.602.133-319.398 260.078-579.25 579.469-579.25 155.016.07 300.508 60.398 409.898 169.891 109.414 109.492 169.633 255.031 169.57 409.812-.133 319.406-260.094 579.281-579.445 579.281-.023 0 .016 0 0 0h-.258c-96.977-.031-192.266-24.375-276.898-70.5l-307.188 80.548z" />
                                                        <image overflow="visible" opacity=".08" width="682" height="639"
                                                            xlink:href="FCC0802E2AF8A915.png"
                                                            transform="translate(270.984 291.372)" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFF"
                                                            d="M462.273 349.294c-11.234-24.977-23.062-25.477-33.75-25.914-8.742-.375-18.75-.352-28.742-.352-10 0-26.25 3.758-39.992 18.766-13.75 15.008-52.5 51.289-52.5 125.078 0 73.797 53.75 145.102 61.242 155.117 7.5 10 103.758 166.266 256.203 226.383 126.695 49.961 152.477 40.023 179.977 37.523s88.734-36.273 101.234-71.297c12.5-35.016 12.5-65.031 8.75-71.305-3.75-6.25-13.75-10-28.75-17.5s-88.734-43.789-102.484-48.789-23.75-7.5-33.75 7.516c-10 15-38.727 48.773-47.477 58.773-8.75 10.023-17.5 11.273-32.5 3.773-15-7.523-63.305-23.344-120.609-74.438-44.586-39.75-74.688-88.844-83.438-103.859-8.75-15-.938-23.125 6.586-30.602 6.734-6.719 15-17.508 22.5-26.266 7.484-8.758 9.984-15.008 14.984-25.008 5-10.016 2.5-18.773-1.25-26.273s-32.898-81.67-46.234-111.326z" />
                                                        <path fill="#FFF"
                                                            d="M1036.898 176.091C923.562 62.677 772.859.185 612.297.114 281.43.114 12.172 269.286 12.039 600.137 12 705.896 39.633 809.13 92.156 900.13L7 1211.067l318.203-83.438c87.672 47.812 186.383 73.008 286.836 73.047h.255.003c330.812 0 600.109-269.219 600.25-600.055.055-160.343-62.328-311.108-175.649-424.53zm-424.601 923.242h-.195c-89.539-.047-177.344-24.086-253.93-69.531l-18.227-10.805-188.828 49.508 50.414-184.039-11.875-18.867c-49.945-79.414-76.312-171.188-76.273-265.422.109-274.992 223.906-498.711 499.102-498.711 133.266.055 258.516 52 352.719 146.266 94.195 94.266 146.031 219.578 145.992 352.852-.118 274.999-223.923 498.749-498.899 498.749z" />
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
    </div>
</x-layouts::public>