<x-layouts::public>
    @push('head')
        <!-- Swiper CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        
        <style>
            .swiper-button-next, .swiper-button-prev {
                color: #ffffff !important;
                background-color: rgba(0, 0, 0, 0.3);
                width: 48px;
                height: 48px;
                border-radius: 50%;
                transition: all 0.2s ease;
            }
            .swiper-button-next:after, .swiper-button-prev:after {
                font-size: 20px !important;
            }
            .swiper-button-next:hover, .swiper-button-prev:hover {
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
        <div class="swiper mySwiper overflow-hidden rounded-3xl" style="height: 580px; box-shadow: var(--shadow-lg);">
            <div class="swiper-wrapper">
                @forelse($sliders as $slider)
                    <div class="swiper-slide relative">
                        @if($slider->primaryImage)
                            <img src="{{ Storage::url($slider->primaryImage->file_path) }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $slider->title }}">
                        @else
                            <div class="absolute inset-0 w-full h-full bg-zinc-900 flex items-center justify-center text-zinc-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                </svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/40 to-black/20 flex items-center">
                            <div class="p-8 md:p-16 max-w-3xl text-left text-white">
                                <span class="text-xs uppercase tracking-widest bg-[#fed65b] text-[#745c00] font-bold px-3 py-1 rounded-full inline-block" data-aos="fade-up" data-aos-delay="100">
                                    {{ $slider->label }}
                                </span>
                                <h1 class="text-display-lg-mobile md:text-display-lg mt-4 font-bold leading-tight" data-aos="fade-up" data-aos-delay="200">
                                    {{ $slider->title }}
                                </h1>
                                @if($slider->description)
                                    <p class="text-body-lg mt-4 text-zinc-100 opacity-90 max-w-[60ch]" data-aos="fade-up" data-aos-delay="300">
                                        {{ $slider->description }}
                                    </p>
                                @endif
                                <div class="mt-8 flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="400">
                                    @if($slider->button_primary_label && $slider->button_primary_url)
                                        <a href="{{ $slider->button_primary_url }}" class="btn btn-primary btn-lg shadow-md hover:scale-105 active:scale-95 transition-all">
                                            {{ $slider->button_primary_label }}
                                        </a>
                                    @endif
                                    @if($slider->button_secondary_label && $slider->button_secondary_url)
                                        <a href="{{ $slider->button_secondary_url }}" class="btn btn-lg bg-white text-zinc-900 border border-white hover:bg-zinc-100 hover:scale-105 active:scale-95 transition-all">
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
                        <div class="absolute inset-0 w-full h-full bg-zinc-900 flex items-center justify-center text-zinc-500">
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
                <div class="bg-white p-8 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#735c00] bg-amber-50 px-3 py-1 rounded-full">
                            Kelembagaan Desa
                        </span>
                        <h3 class="text-4xl md:text-5xl mt-6 font-bold text-zinc-900 tracking-tight" id="stat-bumdes" data-target="{{ $totalBumdes }}">
                            0
                        </h3>
                    </div>
                    <p class="text-body-md mt-4 text-zinc-500 font-medium leading-relaxed">
                        Unit usaha di bawah Badan Usaha Milik Desa (BUMDes) Tejoasri yang mengelola potensi ekonomi desa secara produktif.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="400">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-3 py-1 rounded-full">
                            Budidaya Air Tawar
                        </span>
                        <h3 class="text-4xl md:text-5xl mt-6 font-bold text-zinc-900 tracking-tight" id="stat-keramba" data-target="{{ $totalKeramba }}">
                            0
                        </h3>
                    </div>
                    <p class="text-body-md mt-4 text-zinc-500 font-medium leading-relaxed">
                        Kelompok petani keramba ikan air tawar (nila, gurame, patin) baik perorangan maupun yang dikelola oleh BUMDes Tejoasri.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#1b5e3b] bg-emerald-50 px-3 py-1 rounded-full">
                            Pemberdayaan Warga
                        </span>
                        <h3 class="text-4xl md:text-5xl mt-6 font-bold text-zinc-900 tracking-tight" id="stat-umkm" data-target="{{ $totalUmkm }}">
                            0
                        </h3>
                    </div>
                    <p class="text-body-md mt-4 text-zinc-500 font-medium leading-relaxed">
                        UMKM terdaftar milik warga yang berkontribusi aktif memajukan dan memperluas ekosistem perdagangan lokal.
                    </p>
                </div>

                {{-- Stat 3 --}}
                <div class="bg-white p-8 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="300">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                            Komoditas & Jasa
                        </span>
                        <h3 class="text-4xl md:text-5xl mt-6 font-bold text-zinc-900 tracking-tight" id="stat-produk" data-target="{{ $totalProduk }}">
                            0
                        </h3>
                    </div>
                    <p class="text-body-md mt-4 text-zinc-500 font-medium leading-relaxed">
                        Total produk unggulan desa mulai dari hasil pertanian, hasil keramba, dan masih banyak lagi.
                    </p>
                </div>

                <div class="bg-white p-8 lg:col-span-2 rounded-2xl flex flex-col justify-between border border-zinc-200/60 shadow-md transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="500">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-3 py-1 rounded-full">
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

    {{-- Highlight Usaha --}}
    <section class="section-spacing">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary block" data-aos="fade-up" data-aos-delay="100">Usaha Unggulan</span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-2 tracking-tight" data-aos="fade-up" data-aos-delay="200">Katalog Usaha Desa Tejoasri</h2>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('usaha.index') }}" class="btn btn-secondary mt-4 md:mt-0 flex items-center gap-2 group">
                        <span>Lihat Semua Usaha</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($featuredUsahas as $index => $usaha)
                    <a href="{{ route('usaha.show', $usaha->slug) }}" 
                       class="card no-underline group block bg-white" 
                       data-aos="fade-up" 
                       data-aos-delay="{{ 100 * ($index + 1) }}"
                       data-aos-offset="50">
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

                            {{-- Category Badge --}}
                            <div class="absolute top-4 right-4">
                                <span class="badge {{ $usaha->kategori === 'bumdes' ? 'badge-bumdes' : 'badge-umkm' }}">
                                    {{ $usaha->kategori === 'bumdes' ? 'BUMDes' : 'UMKM' }}
                                </span>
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
    <section class="section-spacing bg-surface-container-low">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary block" data-aos="fade-up" data-aos-delay="100">Kabar & Informasi</span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-2 tracking-tight" data-aos="fade-up" data-aos-delay="200">Kegiatan Ekonomi Terbaru</h2>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary mt-4 md:mt-0 flex items-center gap-2 group">
                        <span>Lihat Semua Berita</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($latestArticles as $index => $article)
                    <x-public.article-card 
                        :article="$article" 
                        data-aos="fade-up" 
                        data-aos-delay="{{ 100 * ($index + 1) }}"
                        data-aos-offset="50"
                    />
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
