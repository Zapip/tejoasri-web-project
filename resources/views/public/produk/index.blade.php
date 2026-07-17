<x-layouts::public>
    <section class="section-spacing" style="background-color: var(--color-surface-container-lowest);">
        <div class="container-page">
            {{-- Page Header --}}
            <div class="mb-10">
                <h1 class="text-display-lg-mobile md:text-display-lg"
                    style="color: var(--color-on-surface); font-style: italic;" data-aos="fade-up" data-aos-delay="100">
                    Katalog Produk Tejoasri
                </h1>
                <p class="text-body-lg mt-4" style="max-width: 520px; color: var(--color-text-body);" data-aos="fade-up"
                    data-aos-delay="200">
                    Temukan produk lokal unggulan dari BUMDes, UMKM, dan Petani Keramba Desa Tejoasri.
                </p>
            </div>

            {{-- Filter Tabs, Search & Sort --}}
            <div class="flex flex-col gap-6 mb-10" data-aos="fade-up" data-aos-delay="300">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    {{-- Category Chips --}}
                    <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar pb-2 md:pb-0">
                        <a href="{{ route('produk.index', ['q' => request('q'), 'sort' => request('sort')]) }}"
                            class="filter-chip {{ $activeFilter === 'semua' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                            Semua ({{ $counts['semua'] }})
                        </a>
                        <a href="{{ route('produk.index', ['kategori' => 'bumdes', 'q' => request('q'), 'sort' => request('sort')]) }}"
                            class="filter-chip {{ $activeFilter === 'bumdes' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                            BUMDes ({{ $counts['bumdes'] }})
                        </a>
                        <a href="{{ route('produk.index', ['kategori' => 'umkm', 'q' => request('q'), 'sort' => request('sort')]) }}"
                            class="filter-chip {{ $activeFilter === 'umkm' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                            UMKM ({{ $counts['umkm'] }})
                        </a>
                        <a href="{{ route('produk.index', ['kategori' => 'keramba_individu', 'q' => request('q'), 'sort' => request('sort')]) }}"
                            class="filter-chip {{ $activeFilter === 'keramba_individu' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                            Keramba Perorangan ({{ $counts['keramba_individu'] }})
                        </a>
                        <a href="{{ route('produk.index', ['kategori' => 'keramba_desa', 'q' => request('q'), 'sort' => request('sort')]) }}"
                            class="filter-chip {{ $activeFilter === 'keramba_desa' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                            Keramba Desa ({{ $counts['keramba_desa'] }})
                        </a>
                    </div>

                    {{-- Search Form & Sort --}}
                    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                        {{-- Sort Dropdown --}}
                        <form action="{{ route('produk.index') }}" method="GET" id="filter-sort-form"
                            class="flex gap-3 w-full sm:w-auto">
                            @if(request('kategori'))
                                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                            @endif
                            @if(request('q'))
                                <input type="hidden" name="q" value="{{ request('q') }}">
                            @endif
                            <select name="sort" onchange="this.form.submit()"
                                class="pl-4 pr-10 py-2 border rounded-full text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary w-full sm:w-44"
                                style="border-color: var(--color-outline-variant); color: var(--color-text-body); background-color: var(--color-surface-container-lowest); appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%2371717a\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3e%3cpolyline points=\'6 9 12 15 18 9\'/%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 12px center; background-size: 16px;">
                                <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Terendah
                                </option>
                                <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi
                                </option>
                            </select>
                        </form>

                        {{-- Search Input --}}
                        <form action="{{ route('produk.index') }}" method="GET" class="relative w-full sm:w-72">
                            @if(request('kategori'))
                                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                            @endif
                            @if(request('sort'))
                                <input type="hidden" name="sort" value="{{ request('sort') }}">
                            @endif
                            <input type="text" name="q" value="{{ request('q') }}"
                                placeholder="Cari produk atau usaha..."
                                class="w-full pl-10 pr-4 py-2 border rounded-full text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                                style="border-color: var(--color-outline-variant); color: var(--color-text-body); background-color: var(--color-surface-container-lowest);">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5" style="color: var(--color-outline);"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Grid Produk --}}
            @if($produks->isEmpty())
                <div class="text-center py-20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4"
                        style="color: var(--color-outline-variant);" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    <h2 class="text-headline-sm mb-2" style="color: var(--color-on-surface);">Belum ada produk ditemukan
                    </h2>
                    <p class="text-body-md" style="color: var(--color-text-muted);">Coba gunakan filter lain atau cari
                        dengan kata kunci berbeda.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($produks as $index => $produk)
                        <div class="card overflow-hidden group flex flex-col justify-between" data-aos="fade-up"
                            data-aos-delay="{{ 100 * (($index % 4) + 1) }}" data-aos-offset="50">

                            <div>
                                {{-- Product Image --}}
                                <div class="w-full aspect-video overflow-hidden relative"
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

                            {{-- Card Footer: WhatsApp Action --}}
                            <section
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
                                        class="flex flex-1 gap-2 items-center justify-center px-4 py-2 rounded-full transition-all duration-200 hover:scale-105 active:scale-95 text-white"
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
                                        <span class="text-xs font-semibold">Hubungi via WhatsApp</span>
                                    </a>
                                @endif
                            </section>

                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($produks->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $produks->links() }}
                    </div>
                @endif
            @endif

        </div>
    </section>
</x-layouts::public>