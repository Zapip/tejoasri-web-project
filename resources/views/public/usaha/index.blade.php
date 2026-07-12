<x-layouts::public>
    <section class="section-spacing" style="background-color: var(--color-surface-container-lowest);">
        <div class="container-page">
            {{-- Page Header --}}
            <div class="mb-10">
                <h1 class="text-display-lg-mobile md:text-display-lg" style="color: var(--color-on-surface); font-style: italic;">
                    Direktori Usaha Desa Tejoasri
                </h1>
                <p class="text-body-lg mt-4" style="max-width: 520px; color: var(--color-text-body);">
                    Temukan berbagai potensi usaha lokal dan dukung pertumbuhan ekonomi kreatif masyarakat Desa Tejoasri.
                </p>
            </div>

            {{-- Filter Tabs & Search --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
                <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar pb-2 md:pb-0">
                    <a href="{{ route('usaha.index') }}"
                       class="filter-chip {{ $activeFilter === 'semua' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        Semua
                    </a>
                    <a href="{{ route('usaha.index', ['kategori' => 'bumdes', 'q' => request('q')]) }}"
                       class="filter-chip {{ $activeFilter === 'bumdes' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        BUMDes
                    </a>
                    <a href="{{ route('usaha.index', ['kategori' => 'umkm', 'q' => request('q')]) }}"
                       class="filter-chip {{ $activeFilter === 'umkm' ? 'filter-chip-active' : '' }} whitespace-nowrap">
                        UMKM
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
                        <svg class="h-5 w-5" style="color: var(--color-outline);" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </form>
            </div>

            {{-- Grid Usaha --}}
            @if($usahas->isEmpty())
                <div class="text-center py-20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4" style="color: var(--color-outline-variant);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l4.071-4.071A1.5 1.5 0 0 1 8.96 3h6.08a1.5 1.5 0 0 1 1.06.44l4.071 4.071a3 3 0 0 1-.621 4.72" />
                    </svg>
                    <h2 class="text-headline-sm mb-2" style="color: var(--color-on-surface);">Belum ada usaha terdaftar</h2>
                    <p class="text-body-md" style="color: var(--color-text-muted);">Data usaha akan segera ditambahkan.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($usahas as $usaha)
                        <a href="{{ route('usaha.show', $usaha->slug) }}" class="card no-underline group block">
                            {{-- Card Image --}}
                            <div class="w-full aspect-16/10 overflow-hidden relative" style="background-color: var(--color-surface-container-high);">
                                @if($usaha->primaryImage)
                                    <img src="{{ Storage::url($usaha->primaryImage->file_path) }}"
                                         alt="{{ $usaha->nama_usaha }}"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center" style="color: var(--color-outline-variant);">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                        </svg>
                                    </div>
                                @endif

                                {{-- Category Badge --}}
                                <div class="absolute top-3 right-3">
                                    <span class="badge {{ $usaha->kategori === 'bumdes' ? 'badge-bumdes' : 'badge-umkm' }}" style="box-shadow: var(--shadow-sm);">
                                        {{ $usaha->kategori === 'bumdes' ? 'BUMDes' : 'UMKM' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Card Body --}}
                            <div class="p-5">
                                <h3 class="text-title-lg mb-2 transition-colors duration-200" style="color: var(--color-on-surface); font-weight: 600;">
                                    {{ $usaha->nama_usaha }}
                                </h3>
                                <p class="text-body-md line-clamp-2 mb-4" style="color: var(--color-text-body);">
                                    {{ $usaha->deskripsi ? strip_tags(str_replace(['<p>', '<br>', '<br/>', '<ul>', '<li>'], [' ', ' ', ' ', ' ', ' '], $usaha->deskripsi)) : 'Belum ada deskripsi.' }}
                                </p>
                                <div class="flex items-center text-sm font-medium" style="color: var(--color-primary);">
                                    Lihat Detail
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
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
        </div>
    </section>
</x-layouts::public>
