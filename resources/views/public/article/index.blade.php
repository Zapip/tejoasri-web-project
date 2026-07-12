<x-layouts::public>
    <section class="section-spacing" style="background-color: var(--color-surface-container-lowest);">
        <div class="container-page">
            {{-- Page Header --}}
            <div class="mb-10">
                <h1 class="text-display-lg-mobile md:text-display-lg" style="color: var(--color-on-surface); font-style: italic;"
                    data-aos="fade-up" data-aos-delay="100">
                    Kegiatan Ekonomi & Kabar Desa
                </h1>
                <p class="text-body-lg mt-4" style="max-width: 540px; color: var(--color-text-body);"
                    data-aos="fade-up" data-aos-delay="200">
                    Ikuti perkembangan terbaru, program pemberdayaan, berita penting, serta agenda ekonomi warga Desa Tejoasri.
                </p>
            </div>

            {{-- Filter Tabs & Search --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10"
                data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar pb-2 md:pb-0">
                    <a href="{{ route('kegiatan.index') }}"
                       class="filter-chip {{ $activeFilter === 'semua' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        Semua
                    </a>
                    <a href="{{ route('kegiatan.index', ['category' => 'kegiatan', 'q' => request('q')]) }}"
                       class="filter-chip {{ $activeFilter === 'kegiatan' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        Kegiatan Ekonomi
                    </a>
                    <a href="{{ route('kegiatan.index', ['category' => 'berita', 'q' => request('q')]) }}"
                       class="filter-chip {{ $activeFilter === 'berita' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        Berita Desa
                    </a>
                    <a href="{{ route('kegiatan.index', ['category' => 'event', 'q' => request('q')]) }}"
                       class="filter-chip {{ $activeFilter === 'event' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        Event
                    </a>
                </div>

                <form action="{{ route('kegiatan.index') }}" method="GET" class="relative w-full md:w-72">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari kabar desa..."
                           class="w-full pl-10 pr-4 py-2 text-sm rounded-lg border focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary"
                           style="background-color: var(--color-surface-container-lowest); border-color: var(--color-outline-variant); color: var(--color-on-surface);">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none" style="color: var(--color-outline);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </form>
            </div>

            {{-- Listing Grid --}}
            @if($articles->isEmpty())
                <div class="text-center py-20 bg-white rounded-2xl border" style="border-color: var(--color-outline-variant); box-shadow: var(--shadow-sm);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4" style="color: var(--color-outline-variant);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                    </svg>
                    <h3 class="text-headline-sm mb-2" style="color: var(--color-on-surface);">Tidak menemukan artikel</h3>
                    <p class="text-body-md" style="color: var(--color-text-muted);">Coba cari dengan kata kunci lain atau pilih kategori yang berbeda.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($articles as $index => $article)
                        <x-public.article-card 
                            :article="$article" 
                            data-aos="fade-up" 
                            data-aos-delay="{{ 100 * (($index % 3) + 1) }}"
                            data-aos-offset="50"
                        />
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($articles->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $articles->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layouts::public>
