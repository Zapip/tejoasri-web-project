<x-layouts::public>
    <section class="section-spacing" style="background-color: var(--color-surface-container-lowest);">
        <div class="container-page">
            {{-- Page Header --}}
            <div class="mb-10">
                <h1 class="text-display-lg-mobile md:text-display-lg"
                    style="color: var(--color-on-surface); font-style: italic;"
                    data-aos="fade-up"
                    data-aos-delay="100">
                    Direktori Usaha Desa Tejoasri
                </h1>
                <p class="text-body-lg mt-4" style="max-width: 520px; color: var(--color-text-body);"
                    data-aos="fade-up"
                    data-aos-delay="200">
                    Temukan berbagai potensi usaha lokal dan dukung pertumbuhan ekonomi masyarakat Desa
                    Tejoasri.
                </p>
            </div>

            {{-- Filter Tabs & Search --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10"
                data-aos="fade-up"
                data-aos-delay="300">
                <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar pb-2 md:pb-0">
                    <a href="{{ route('usaha.index') }}"
                        class="filter-chip {{ $activeFilter === 'semua' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        Semua ({{ $counts['semua'] }})
                    </a>
                    <a href="{{ route('usaha.index', ['kategori' => 'bumdes', 'q' => request('q')]) }}"
                        class="filter-chip {{ $activeFilter === 'bumdes' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        BUMDes ({{ $counts['bumdes'] }})
                    </a>
                    <a href="{{ route('usaha.index', ['kategori' => 'umkm', 'q' => request('q')]) }}"
                        class="filter-chip {{ $activeFilter === 'umkm' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        UMKM ({{ $counts['umkm'] }})
                    </a>
                    <a href="{{ route('usaha.index', ['kategori' => 'keramba_individu', 'q' => request('q')]) }}"
                        class="filter-chip {{ $activeFilter === 'keramba_individu' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        Keramba Perorangan ({{ $counts['keramba_individu'] }})
                    </a>
                    <a href="{{ route('usaha.index', ['kategori' => 'keramba_desa', 'q' => request('q')]) }}"
                        class="filter-chip {{ $activeFilter === 'keramba_desa' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        Keramba Desa ({{ $counts['keramba_desa'] }})
                    </a>
                </div>

                <form action="{{ route('usaha.index') }}" method="GET" class="relative w-full md:w-72">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari usaha..."
                        class="w-full pl-10 pr-4 py-2 border rounded-full text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                        style="border-color: var(--color-outline-variant); color: var(--color-text-body); background-color: var(--color-surface-container-lowest);">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5" style="color: var(--color-outline);" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </form>
            </div>

            {{-- Grid Usaha --}}
            @if($usahas->isEmpty())
                <div class="text-center py-20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4"
                        style="color: var(--color-outline-variant);" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l4.071-4.071A1.5 1.5 0 0 1 8.96 3h6.08a1.5 1.5 0 0 1 1.06.44l4.071 4.071a3 3 0 0 1-.621 4.72" />
                    </svg>
                    <h2 class="text-headline-sm mb-2" style="color: var(--color-on-surface);">Belum ada usaha terdaftar</h2>
                    <p class="text-body-md" style="color: var(--color-text-muted);">Data usaha akan segera ditambahkan.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($usahas as $index => $usaha)
                        <a href="{{ route('usaha.show', $usaha->slug) }}" 
                           class="card no-underline group block"
                           data-aos="fade-up"
                           data-aos-delay="{{ 100 * (($index % 3) + 1) }}"
                           data-aos-offset="50">
                            {{-- Card Image --}}
                            <div class="w-full aspect-16/10 overflow-hidden relative"
                                style="background-color: var(--color-surface-container-high);">
                                @if($usaha->primaryImage)
                                    <img src="{{ Storage::url($usaha->primaryImage->file_path) }}" alt="{{ $usaha->nama_usaha }}"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center"
                                        style="color: var(--color-outline-variant);">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                        </svg>
                                    </div>
                                @endif

                                {{-- Category Badge --}}
                                <div class="absolute top-3 right-3">
                                    @if($usaha->kategori === 'bumdes')
                                        <span class="badge badge-bumdes" style="box-shadow: var(--shadow-sm);">BUMDes</span>
                                    @elseif($usaha->kategori === 'umkm')
                                        <span class="badge badge-umkm" style="box-shadow: var(--shadow-sm);">UMKM</span>
                                    @elseif($usaha->kategori === 'keramba_individu')
                                        <span class="badge badge-keramba-individu" style="box-shadow: var(--shadow-sm);">Keramba Perorangan</span>
                                    @elseif($usaha->kategori === 'keramba_desa')
                                        <span class="badge badge-keramba-desa" style="box-shadow: var(--shadow-sm);">Keramba Desa</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Card Body --}}
                            <div class="p-5">
                                <h3 class="text-title-lg mb-2 transition-colors duration-200"
                                    style="color: var(--color-on-surface); font-weight: 600;">
                                    {{ $usaha->nama_usaha }}
                                </h3>
                                <p class="text-body-md line-clamp-2 mb-4" style="color: var(--color-text-body);">
                                    {{ $usaha->deskripsi ? strip_tags(str_replace(['<p>', '<br>', '<br/>', '<ul>', '<li>'], [' ', ' ', ' ', ' ', ' '], $usaha->deskripsi)) : 'Belum ada deskripsi.' }}
                                </p>
                                <div class="flex items-center text-sm font-medium" style="color: var(--color-primary);">
                                    Lihat Detail
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-4 w-4 ml-1 transition-transform duration-200 group-hover:translate-x-1"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($usahas->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $usahas->links() }}
                    </div>
                @endif
            @endif

            {{-- Banner Ajakan --}}
            <div class="mt-20 relative overflow-hidden rounded-3xl text-white p-8 md:p-12 lg:p-16 flex flex-col md:flex-row items-center justify-between gap-8 shadow-lg"
                style="background-image: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('{{ asset('banner-usaha.webp') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; background-color: var(--color-primary-container);"
                data-aos="fade-up">
                <div class="max-w-2xl">
                    <span
                        class="text-xs font-semibold uppercase tracking-wider bg-white/20 px-3 py-1 rounded-full text-white inline-block"
                        data-aos="fade-up" data-aos-delay="100">
                        Gabung Direktori
                    </span>
                    <h2 class="text-3xl md:text-4xl mt-4 font-bold leading-tight"
                        style="font-family: 'Plus Jakarta Sans', sans-serif;"
                        data-aos="fade-up" data-aos-delay="200">
                        Miliki Usaha di Desa {{ $site_setting->nama_desa }}?<br class="hidden sm:inline"> Daftarkan Sekarang!
                    </h2>
                    <p class="text-base md:text-lg mt-4 text-zinc-100 opacity-90 leading-relaxed"
                        data-aos="fade-up" data-aos-delay="300">
                        Tingkatkan jangkauan pasar dan kenalkan produk unggulan Anda ke masyarakat luas. Daftarkan usaha
                        Anda ke dalam Portal Ekonomi Desa melalui operator kami. Gratis tanpa dipungut biaya!
                    </p>
                </div>
                <div class="shrink-0 w-full md:w-auto" data-aos="fade-up" data-aos-delay="400">
                    <a href="https://wa.me/{{ $site_setting->operator_whatsapp }}?text={{ rawurlencode('Halo Operator Desa '.$site_setting->nama_desa.', saya ingin mendaftarkan usaha saya ke website Portal Ekonomi.') }}"
                        target="_blank"
                        class="btn btn-whatsapp btn-lg flex items-center justify-center gap-3 hover:scale-105 active:scale-95 transition-all shadow-md w-full md:w-auto">
                        <svg class="h-6 w-6 fill-current" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="800px"
                            height="800px" viewBox="-2.73 0 1225.016 1225.016">
                            <path fill="#E0E0E0"
                                d="M1041.858 178.02C927.206 63.289 774.753.07 612.325 0 277.617 0 5.232 272.298 5.098 606.991c-.039 106.986 27.915 211.42 81.048 303.476L0 1225.016l321.898-84.406c88.689 48.368 188.547 73.855 290.166 73.896h.258.003c334.654 0 607.08-272.346 607.222-607.023.056-162.208-63.052-314.724-177.689-429.463zm-429.533 933.963h-.197c-90.578-.048-179.402-24.366-256.878-70.339l-18.438-10.93-191.021 50.083 51-186.176-12.013-19.087c-50.525-80.336-77.198-173.175-77.16-268.504.111-278.186 226.507-504.503 504.898-504.503 134.812.056 261.519 52.604 356.814 147.965 95.289 95.36 147.728 222.128 147.688 356.948-.118 278.195-226.522 504.543-504.693 504.543z" />
                            <linearGradient id="a" gradientUnits="userSpaceOnUse" x1="609.77" y1="1190.114" x2="609.77"
                                y2="21.084">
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
                        Hubungi Operator
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-layouts::public>