<x-layouts::public>
    @push('head')
        <!-- Swiper CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

        <style>
            .swiper-button-next,
            .swiper-button-prev {
                color: #ffffff !important;
                background-color: rgba(0, 0, 0, 0.3);
                width: 48px;
                height: 48px;
                border-radius: 50%;
                transition: all 0.2s ease;
            }

            .swiper-button-next:after,
            .swiper-button-prev:after {
                font-size: 20px !important;
            }

            .swiper-button-next:hover,
            .swiper-button-prev:hover {
                background-color: var(--color-primary-container);
            }

            .swiper-pagination-bullet-active {
                background: var(--color-secondary-container) !important;
                width: 24px !important;
                border-radius: 4px !important;
                transition: width 0.3s ease;
            }

            .swiper-slide img {
                filter: brightness(0.85);
            }
        </style>
    @endpush

    {{-- Hero Section (Swiper.js) --}}
    <section class="container-page py-6">
        <div class="swiper mySwiper overflow-hidden rounded-3xl h-[620px] sm:h-[580px]" style="box-shadow: var(--shadow-lg);">
            <div class="swiper-wrapper">
                @forelse($sliders as $slider)
                    <div class="swiper-slide relative">
                        @if($slider->primaryImage)
                            <img src="{{ Storage::url($slider->primaryImage->file_path) }}"
                                class="absolute inset-0 w-full h-full object-cover" alt="{{ $slider->title }}">
                        @else
                            <div
                                class="absolute inset-0 w-full h-full bg-zinc-900 flex items-center justify-center text-zinc-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                </svg>
                            </div>
                        @endif
                        <div
                            class="absolute inset-0 bg-linear-to-t from-black/80 via-black/40 to-black/20 flex items-center">
                            <div class="px-6 py-8 md:p-16 max-w-3xl text-left text-white">
                                <span
                                    class="text-xs uppercase tracking-widest bg-[#fed65b] text-[#745c00] font-bold px-3 py-1 rounded-full inline-block"
                                    data-aos="fade-up" data-aos-delay="100">
                                    {{ $slider->label }}
                                </span>
                                <h1 class="text-display-lg-mobile md:text-display-lg mt-4 font-bold leading-tight  md:line-clamp-none"
                                    data-aos="fade-up" data-aos-delay="200">
                                    {{ $slider->title }}
                                </h1>
                                @if($slider->description)
                                    <p class="text-body-md mt-4 text-zinc-100 opacity-90 max-w-[60ch] sm:line-clamp-4 md:line-clamp-none" data-aos="fade-up"
                                        data-aos-delay="300">
                                        {{ $slider->description }}
                                    </p>
                                @endif
                                <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 w-full" data-aos="fade-up"
                                    data-aos-delay="400">
                                    @if($slider->button_primary_label && $slider->button_primary_url)
                                        <a href="{{ $slider->button_primary_url }}"
                                            class="btn flex-1 md:flex-none btn-primary md:btn-lg shadow-md hover:scale-105 active:scale-95 transition-all">
                                            {{ $slider->button_primary_label }}
                                        </a>
                                    @endif
                                    @if($slider->button_product_label)
                                        <a href="/produk"
                                            class="btn flex-1 md:flex-none md:btn-lg bg-amber-300 text-zinc-900 shadow-md hover:scale-105 active:scale-95 transition-all">
                                            {{ $slider->button_product_label }}
                                        </a>
                                    @endif
                                    @if($slider->button_secondary_label && $slider->button_secondary_url)
                                        <a href="{{ $slider->button_secondary_url }}"
                                            class="btn flex-1 md:flex-none md:btn-lg bg-white text-zinc-900 border border-white hover:bg-zinc-100 hover:scale-105 active:scale-95 transition-all">
                                            {{ $slider->button_secondary_label }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Fallback if no sliders in DB -->
                    <div class="swiper-slide relative">
                        <div
                            class="absolute inset-0 w-full h-full bg-zinc-900 flex items-center justify-center text-zinc-500">
                            <p class="text-white">{{ __('Belum ada slide hero aktif.') }}</p>
                        </div>
                    </div>
                @endforelse
            </div>
            <!-- Pagination & Navigation controls -->
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next hidden md:flex"></div>
            <div class="swiper-button-prev hidden md:flex"></div>
        </div>
    </section>

    {{-- Statistik Ekonomi --}}
    <section class="section-spacing bg-surface-container-low" id="statistik-section">
        <div class="container-page">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Stat 1 --}}
                <div class="bg-white p-8 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg"
                    data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-[#735c00] bg-amber-50 px-3 py-1 rounded-full">
                            Kelembagaan Desa
                        </span>
                        <h3 class="text-4xl md:text-5xl mt-6 font-bold text-zinc-900 tracking-tight" id="stat-bumdes"
                            data-target="{{ $totalBumdes }}">
                            0
                        </h3>
                    </div>
                    <p class="text-body-md mt-4 text-zinc-500 font-medium leading-relaxed">
                        Unit usaha di bawah Badan Usaha Milik Desa (BUMDes) Tejoasri yang mengelola potensi ekonomi desa
                        secara produktif.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg"
                    data-aos="fade-up" data-aos-delay="400">
                    <div>
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-3 py-1 rounded-full">
                            Petani Keramba
                        </span>
                        <h3 class="text-4xl md:text-5xl mt-6 font-bold text-zinc-900 tracking-tight" id="stat-keramba"
                            data-target="{{ $totalKeramba }}">
                            0
                        </h3>
                    </div>
                    <p class="text-body-md mt-4 text-zinc-500 font-medium leading-relaxed">
                        Kelompok petani keramba ikan air tawar (nila, gurame, patin) baik perorangan maupun yang
                        dikelola oleh BUMDes Tejoasri.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg"
                    data-aos="fade-up" data-aos-delay="200">
                    <div>
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-[#1b5e3b] bg-emerald-50 px-3 py-1 rounded-full">
                            Pemberdayaan Warga
                        </span>
                        <h3 class="text-4xl md:text-5xl mt-6 font-bold text-zinc-900 tracking-tight" id="stat-umkm"
                            data-target="{{ $totalUmkm }}">
                            0
                        </h3>
                    </div>
                    <p class="text-body-md mt-4 text-zinc-500 font-medium leading-relaxed">
                        UMKM terdaftar milik warga yang berkontribusi aktif memajukan dan memperluas ekosistem
                        perdagangan lokal.
                    </p>
                </div>

                {{-- Stat 3 --}}
                <div class="bg-white p-8 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg"
                    data-aos="fade-up" data-aos-delay="300">
                    <div>
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                            Komoditas & Jasa
                        </span>
                        <h3 class="text-4xl md:text-5xl mt-6 font-bold text-zinc-900 tracking-tight" id="stat-produk"
                            data-target="{{ $totalProduk }}">
                            0
                        </h3>
                    </div>
                    <p class="text-body-md mt-4 text-zinc-500 font-medium leading-relaxed">
                        Total produk unggulan desa mulai dari hasil pertanian, hasil keramba, dan masih banyak lagi.
                    </p>
                </div>

                <div class="bg-white p-8 lg:col-span-2 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg"
                    data-aos="fade-up" data-aos-delay="500">
                    <div>
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-3 py-1 rounded-full">
                            Distribusi Wilayah
                        </span>
                        <div class="mt-6 space-y-2">
                            <div class="flex justify-between items-center border-b border-zinc-100 pb-1.5">
                                <span class="text-zinc-600 font-medium">Dusun Pilang</span>
                                <span class="text-zinc-900 font-bold">{{ $dusunStats['pilang'] }} Usaha</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-zinc-100 pb-1.5">
                                <span class="text-zinc-600 font-medium">Dusun Tejo</span>
                                <span class="text-zinc-900 font-bold">{{ $dusunStats['tejo'] }} Usaha</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-zinc-100 pb-1.5">
                                <span class="text-zinc-600 font-medium">Dusun Rengin</span>
                                <span class="text-zinc-900 font-bold">{{ $dusunStats['rengin'] }} Usaha</span>
                            </div>
                            <div class="flex justify-between items-center pb-1">
                                <span class="text-zinc-600 font-medium">Dusun Bungkawak</span>
                                <span class="text-zinc-900 font-bold">{{ $dusunStats['bungkawak'] }} Usaha</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-body-sm mt-4 text-zinc-400 font-normal leading-relaxed">
                        Penyebaran lokasi unit usaha aktif di seluruh wilayah dusun Desa Tejoasri.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Highlight Produk --}}
    <section class="section-spacing bg-surface-container-low">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary block" data-aos="fade-up"
                        data-aos-delay="100">Produk Unggulan</span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-2 tracking-tight" data-aos="fade-up"
                        data-aos-delay="200">Katalog Produk Desa Tejoasri</h2>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('produk.index') }}"
                        class="btn btn-secondary mt-4 md:mt-0 flex items-center gap-2 group">
                        <span>Lihat Semua Produk</span>
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($featuredProducts as $index => $produk)
                    <div class="card overflow-hidden group flex flex-col justify-between bg-white" data-aos="fade-up"
                        data-aos-delay="{{ 100 * ($index + 1) }}" data-aos-offset="50">
                        <div>
                            {{-- Product Image --}}
                            <div class="w-full aspect-video overflow-hidden relative bg-zinc-100">
                                @if($produk->primaryImage)
                                    <img src="{{ Storage::url($produk->primaryImage->file_path) }}"
                                        alt="{{ $produk->nama_produk }}"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-zinc-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                        </svg>
                                    </div>
                                @endif

                                {{-- Category Overlay Badge --}}
                                <div class="absolute top-3 left-3 z-10">
                                    @if($produk->usaha->kategori === 'bumdes')
                                        <span class="badge badge-bumdes" style="box-shadow: var(--shadow-sm);">BUMDes</span>
                                    @elseif($produk->usaha->kategori === 'umkm')
                                        <span class="badge badge-umkm" style="box-shadow: var(--shadow-sm);">UMKM</span>
                                    @elseif($produk->usaha->kategori === 'keramba_individu')
                                        <span class="badge badge-keramba-individu" style="box-shadow: var(--shadow-sm);">Keramba
                                            Perorangan</span>
                                    @elseif($produk->usaha->kategori === 'keramba_desa')
                                        <span class="badge badge-keramba-desa" style="box-shadow: var(--shadow-sm);">Keramba
                                            Desa</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Product Info --}}
                            <div class="p-5">
                                {{-- Business Name --}}
                                <a href="{{ route('usaha.show', $produk->usaha->slug) }}"
                                    class="text-caption block mb-1 hover:underline text-zinc-500 font-medium">
                                    {{ $produk->usaha->nama_usaha }}
                                </a>

                                <h3 class="text-title-md font-semibold mb-2" style="color: var(--color-on-surface);">
                                    {{ $produk->nama_produk }}
                                </h3>

                                @php
                                    $cleanDesc = $produk->deskripsi ? trim(strip_tags(str_replace(['<p>', '<br>', '<br/>', '<ul>', '<li>'], [' ', ' ', ' ', ' ', ' '], $produk->deskripsi))) : '';
                                @endphp
                                @if($cleanDesc)
                                    <div x-data="{ expanded: false }" class="mb-4">
                                        <div x-show="!expanded" class="text-body-sm line-clamp-2"
                                            style="color: var(--color-text-muted);">
                                            {{ $cleanDesc }}
                                        </div>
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

                                @if($produk->harga)
                                    <p class="text-title-md font-bold w-full" style="color: var(--color-primary);">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                        @if($produk->satuan)
                                            <span class="text-body-xs font-normal" style="color: var(--color-text-muted);">/
                                                {{ $produk->satuan }}</span>
                                        @endif
                                    </p>
                                @else
                                    <p class="text-body-sm" style="color: var(--color-text-muted);">Hubungi untuk harga</p>
                                @endif
                            </div>
                        </div>

                        {{-- Card Footer --}}
                        <div
                            class="p-5 border-t border-zinc-100 dark:border-zinc-800/50 mt-4 flex items-center justify-between gap-2">
                            @if($produk->usaha->kontak_wa)
                                @php
                                    $wa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $produk->usaha->kontak_wa));
                                    $text = urlencode(
                                        "Assalamualaikum, saya ingin memesan produk dari *" . $produk->usaha->nama_usaha . "*.\n\n" .
                                        "Produk: *" . $produk->nama_produk . "*\n" .
                                        "Nama: \n" .
                                        "Alamat: \n" .
                                        "Jumlah: \n\n" .
                                        "Mohon konfirmasi ketersediaan dan total harganya ya Kak. Terima kasih"
                                    );
                                @endphp
                                <a href="https://wa.me/{{ $wa }}?text={{ $text }}" target="_blank" title="Pesan via WhatsApp"
                                    class="flex flex-1 gap-2 items-center justify-center px-4 py-2 rounded-full transition-all duration-200 hover:scale-105 active:scale-95 text-white font-semibold text-sm"
                                    style="background-color: #25d366;">
                                    <svg class="size-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="800px" height="800px"
                                            viewBox="-2.73 0 1225.016 1225.016">
                                            <path fill="#E0E0E0"
                                                d="M1041.858 178.02C927.206 63.289 774.753.07 612.325 0 277.617 0 5.232 272.298 5.098 606.991c-.039 106.986 27.915 211.42 81.048 303.476L0 1225.016l321.898-84.406c88.689 48.368 188.547 73.855 290.166 73.896h.258.003c334.654 0 607.08-272.346 607.222-607.023.056-162.208-63.052-314.724-177.689-429.463zm-429.533 933.963h-.197c-90.578-.048-179.402-24.366-256.878-70.339l-18.438-10.93-191.021 50.083 51-186.176-12.013-19.087c-50.525-80.336-77.198-173.175-77.16-268.504.111-278.186 226.507-504.503 504.898-504.503 134.812.056 261.519 52.604 356.814 147.965 95.289 95.36 147.728 222.128 147.688 356.948-.118 278.195-226.522 504.543-504.693 504.543z" />
                                            <linearGradient id="a" gradientUnits="userSpaceOnUse" x1="609.77" y1="1190.114"
                                                x2="609.77" y2="21.084">
                                                <stop offset="0" stop-color="#20b038" />
                                                <stop offset="1" stop-color="#60d66a" />
                                            </linearGradient>
                                            <path fill="url(#a)"
                                                d="M27.875 1190.114l82.211-300.18c-50.719-87.852-77.391-187.523-77.359-289.602.133-319.398 260.078-579.25 579.469-579.25 155.016.07 300.508 60.398 409.898 169.891 109.414 109.492 169.633 255.031 169.57 409.812-.133 319.406-260.094 579.281-579.445 579.281-.023 0 .016 0 0 0h-.258c-96.977-.031-192.266-24.375-276.898-70.5l-307.188 80.548z" />
                                            <image overflow="visible" opacity=".08" width="682" height="639"
                                                xlink:href="FCC0802E2AF8A915.png" transform="translate(270.984 291.372)" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFF"
                                                d="M462.273 349.294c-11.234-24.977-23.062-25.477-33.75-25.914-8.742-.375-18.75-.352-28.742-.352-10 0-26.25 3.758-39.992 18.766-13.75 15.008-52.5 51.289-52.5 125.078 0 73.797 53.75 145.102 61.242 155.117 7.5 10 103.758 166.266 256.203 226.383 126.695 49.961 152.477 40.023 179.977 37.523s88.734-36.273 101.234-71.297c12.5-35.016 12.5-65.031 8.75-71.305-3.75-6.25-13.75-10-28.75-17.5s-88.734-43.789-102.484-48.789-23.75-7.5-33.75 7.516c-10 15-38.727 48.773-47.477 58.773-8.75 10.023-17.5 11.273-32.5 3.773-15-7.523-63.305-23.344-120.609-74.438-44.586-39.75-74.688-88.844-83.438-103.859-8.75-15-.938-23.125 6.586-30.602 6.734-6.719 15-17.508 22.5-26.266 7.484-8.758 9.984-15.008 14.984-25.008 5-10.016 2.5-18.773-1.25-26.273s-32.898-81.67-46.234-111.326z" />
                                            <path fill="#FFF"
                                                d="M1036.898 176.091C923.562 62.677 772.859.185 612.297.114 281.43.114 12.172 269.286 12.039 600.137 12 705.896 39.633 809.13 92.156 900.13L7 1211.067l318.203-83.438c87.672 47.812 186.383 73.008 286.836 73.047h.255.003c330.812 0 600.109-269.219 600.25-600.055.055-160.343-62.328-311.108-175.649-424.53zm-424.601 923.242h-.195c-89.539-.047-177.344-24.086-253.93-69.531l-18.227-10.805-188.828 49.508 50.414-184.039-11.875-18.867c-49.945-79.414-76.312-171.188-76.273-265.422.109-274.992 223.906-498.711 499.102-498.711 133.266.055 258.516 52 352.719 146.266 94.195 94.266 146.031 219.578 145.992 352.852-.118 274.999-223.923 498.749-498.899 498.749z" />
                                        </svg>
                                    <span>Pesan via WhatsApp</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 text-zinc-500">
                        Belum ada data produk unggulan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Highlight Usaha --}}
    <section class="section-spacing">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary block" data-aos="fade-up"
                        data-aos-delay="100">Usaha Unggulan</span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-2 tracking-tight" data-aos="fade-up"
                        data-aos-delay="200">Katalog Usaha Desa Tejoasri</h2>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('usaha.index') }}"
                        class="btn btn-secondary mt-4 md:mt-0 flex items-center gap-2 group">
                        <span>Lihat Semua Usaha</span>
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($featuredUsahas as $index => $usaha)
                    <a href="{{ route('usaha.show', $usaha->slug) }}" class="card no-underline group block bg-white"
                        data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}" data-aos-offset="50">
                        {{-- Card Image --}}
                        <div class="w-full aspect-16/10 overflow-hidden relative bg-zinc-100">
                            @if($usaha->primaryImage)
                                <img src="{{ Storage::url($usaha->primaryImage->file_path) }}" alt="{{ $usaha->nama_usaha }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                    loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-zinc-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                    </svg>
                                </div>
                            @endif

                            <div class="absolute top-4 right-4 z-10">
                                @if($usaha->kategori === 'bumdes')
                                    <span class="badge badge-bumdes">BUMDes</span>
                                @elseif($usaha->kategori === 'umkm')
                                    <span class="badge badge-umkm">UMKM</span>
                                @elseif($usaha->kategori === 'keramba_individu')
                                    <span class="badge badge-keramba-individu">Keramba Perorangan</span>
                                @elseif($usaha->kategori === 'keramba_desa')
                                    <span class="badge badge-keramba-desa">Keramba Desa</span>
                                @endif
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-6">
                            <h3 class="text-title-lg mb-2 transition-colors duration-200 group-hover:text-primary-container"
                                style="color: var(--color-on-surface); font-weight: 600;">
                                {{ $usaha->nama_usaha }}
                            </h3>
                            <p class="text-body-sm line-clamp-2 mb-4" style="color: var(--color-text-body);">
                                {{ $usaha->deskripsi ? strip_tags(str_replace(['<p>', '<br>', '<br/>', '<ul>', '<li>'], [' ', ' ', ' ', ' ', ' '], $usaha->deskripsi)) : 'Belum ada deskripsi.' }}
                            </p>
                            <div class="flex items-center text-sm font-semibold" style="color: var(--color-primary);">
                                <span>Detail Usaha</span>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 ml-1 transition-transform duration-200 group-hover:translate-x-1"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-3 text-center py-12 text-zinc-500">
                        Belum ada data usaha unggulan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Highlight Kegiatan --}}
    <section class="section-spacing">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary block" data-aos="fade-up"
                        data-aos-delay="100">Kabar & Informasi</span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-2 tracking-tight" data-aos="fade-up"
                        data-aos-delay="200">Kegiatan Ekonomi Terbaru</h2>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('kegiatan.index') }}"
                        class="btn btn-secondary mt-4 md:mt-0 flex items-center gap-2 group">
                        <span>Lihat Semua Berita</span>
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($latestArticles as $index => $article)
                    <x-public.article-card :article="$article" data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}"
                        data-aos-offset="50" />
                @empty
                    <div class="col-span-3 text-center py-12 text-zinc-500">
                        Belum ada artikel kegiatan ekonomi terbaru.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @push('scripts')
        <!-- Swiper JS -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Initialize Swiper
                const swiper = new Swiper('.mySwiper', {
                    loop: true,
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    },
                    autoplay: {
                        delay: 8000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                });

                // Animated Counter Function
                function animateCounter(elementId, targetValue) {
                    const el = document.getElementById(elementId);
                    if (!el) return;

                    let startValue = 0;
                    const duration = 1500;
                    const stepTime = 30;
                    const totalSteps = duration / stepTime;
                    const increment = targetValue / totalSteps;

                    const timer = setInterval(() => {
                        startValue += increment;
                        if (startValue >= targetValue) {
                            el.textContent = Math.round(targetValue).toLocaleString('id-ID');
                            clearInterval(timer);
                        } else {
                            el.textContent = Math.round(startValue).toLocaleString('id-ID');
                        }
                    }, stepTime);
                }

                // Intersection Observer for Counter Section
                const statSection = document.getElementById('statistik-section');
                if (statSection) {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const bumdesEl = document.getElementById('stat-bumdes');
                                const umkmEl = document.getElementById('stat-umkm');
                                const produkEl = document.getElementById('stat-produk');
                                const kerambaEl = document.getElementById('stat-keramba');

                                if (bumdesEl) animateCounter('stat-bumdes', parseInt(bumdesEl.getAttribute('data-target') || '0', 10));
                                if (umkmEl) animateCounter('stat-umkm', parseInt(umkmEl.getAttribute('data-target') || '0', 10));
                                if (produkEl) animateCounter('stat-produk', parseInt(produkEl.getAttribute('data-target') || '0', 10));
                                if (kerambaEl) animateCounter('stat-keramba', parseInt(kerambaEl.getAttribute('data-target') || '0', 10));

                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.1 });

                    observer.observe(statSection);
                }
            });
        </script>
    @endpush
</x-layouts::public>