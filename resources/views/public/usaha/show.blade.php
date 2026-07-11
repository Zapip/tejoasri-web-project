<x-layouts::public>
    <section class="py-10" style="background-color: var(--color-surface-container-lowest);">
        <div class="container-page">
            {{-- Breadcrumb --}}
            <nav class="flex text-sm text-zinc-500 mb-8" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mx-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <a href="{{ route('usaha.index') }}" class="hover:text-primary transition-colors">Usaha</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mx-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="text-zinc-700 dark:text-zinc-300 font-medium line-clamp-1">{{ $usaha->nama_usaha }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            {{-- Detail Usaha --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 mb-16">
                {{-- Kiri: Galeri --}}
                <div class="lg:col-span-2">
                    <div class="rounded-2xl overflow-hidden bg-zinc-200 mb-4 h-[400px]">
                        @if($usaha->primaryImage)
                            <img src="{{ Storage::url($usaha->primaryImage->file_path) }}" alt="{{ $usaha->nama_usaha }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-zinc-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    
                    {{-- Thumbnail Gallery --}}
                    @if($usaha->gallery->count() > 1)
                    <div class="flex gap-4 overflow-x-auto pb-2 hide-scrollbar">
                        @foreach($usaha->gallery as $media)
                            <div class="w-24 h-24 flex-shrink-0 rounded-lg overflow-hidden cursor-pointer border-2 {{ $media->is_primary ? 'border-primary' : 'border-transparent' }} hover:border-primary transition-colors">
                                <img src="{{ Storage::url($media->file_path) }}" alt="Galeri" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Kanan: Info --}}
                <div>
                    <span class="badge {{ $usaha->kategori === 'bumdes' ? 'badge-bumdes' : 'badge-umkm' }} mb-4 text-sm px-3 py-1">
                        {{ strtoupper($usaha->kategori) }}
                    </span>
                    <h1 class="text-display-sm mb-4" style="color: var(--color-on-surface);">{{ $usaha->nama_usaha }}</h1>
                    
                    <div class="prose prose-zinc dark:prose-invert max-w-none mb-8">
                        <p class="text-body-lg" style="color: var(--color-text-body);">{{ $usaha->deskripsi }}</p>
                    </div>

                    <div class="card p-6 border-none" style="background-color: var(--color-surface-container-low);">
                        <h3 class="text-title-md mb-4" style="color: var(--color-on-surface);">Informasi Kontak</h3>
                        <ul class="space-y-4">
                            @if($usaha->pengelola)
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 mt-0.5 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-zinc-500">Pengelola</span>
                                    <span class="text-body-md font-medium text-zinc-900 dark:text-zinc-100">{{ $usaha->pengelola }}</span>
                                </div>
                            </li>
                            @endif

                            @if($usaha->alamat)
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 mt-0.5 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <div>
                                    <span class="block text-xs uppercase tracking-wider text-zinc-500">Alamat</span>
                                    <span class="text-body-md text-zinc-900 dark:text-zinc-100">{{ $usaha->alamat }}</span>
                                </div>
                            </li>
                            @endif
                        </ul>

                        @if($usaha->kontak_wa)
                        <div class="mt-6">
                            @php
                                $wa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $usaha->kontak_wa));
                            @endphp
                            <a href="https://wa.me/{{ $wa }}" target="_blank" class="btn btn-primary w-full flex items-center justify-center gap-2" style="background-color: #25D366; border-color: #25D366;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1Z"/><path d="M14 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1Z"/><path d="M9.5 13.5c.5 1 1.5 1 2.5 1s2-.5 2.5-1"/></svg>
                                Hubungi via WhatsApp
                            </a>
                        </div>
                        @endif
                        
                        @if($usaha->map_url)
                        <div class="mt-3">
                            <a href="{{ $usaha->map_url }}" target="_blank" class="btn btn-secondary w-full">
                                Buka di Google Maps
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Katalog Produk --}}
            <div class="mt-16 border-t border-zinc-200 dark:border-zinc-800 pt-16">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-headline-md" style="color: var(--color-on-surface);">Katalog Produk</h2>
                    <span class="badge badge-surface">{{ $usaha->produks->count() }} Produk Tersedia</span>
                </div>

                @if($usaha->produks->isEmpty())
                    <div class="text-center py-12 bg-zinc-50 dark:bg-zinc-900 rounded-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-zinc-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <h3 class="text-title-lg mb-2 text-zinc-900 dark:text-zinc-100">Belum ada produk</h3>
                        <p class="text-zinc-500">Usaha ini belum menambahkan katalog produk.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($usaha->produks as $produk)
                            <div class="card overflow-hidden flex flex-col h-full group">
                                <div class="w-full h-48 bg-zinc-100 relative overflow-hidden">
                                    @if($produk->primaryImage)
                                        <img src="{{ Storage::url($produk->primaryImage->file_path) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-zinc-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-5 flex-1 flex flex-col">
                                    <h3 class="text-title-md mb-2 font-semibold text-zinc-900 dark:text-zinc-100">{{ $produk->nama_produk }}</h3>
                                    <p class="text-body-sm text-zinc-500 mb-4 flex-1">{{ $produk->deskripsi }}</p>
                                    
                                    @if($produk->harga)
                                    <div class="mt-auto">
                                        <p class="text-title-lg font-bold" style="color: var(--color-primary);">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                                    </div>
                                    @endif
                                    
                                    @if($usaha->kontak_wa)
                                        @php
                                            $wa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $usaha->kontak_wa));
                                            $text = urlencode("Halo, saya tertarik dengan produk *" . $produk->nama_produk . "* dari " . $usaha->nama_usaha . ".");
                                        @endphp
                                        <a href="https://wa.me/{{ $wa }}?text={{ $text }}" target="_blank" class="mt-4 btn btn-primary w-full py-2 text-sm flex items-center justify-center gap-2" style="background-color: var(--color-primary-container); border-color: var(--color-primary-container); color: var(--color-on-primary-container);">
                                            Pesan Sekarang
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </section>
</x-layouts::public>
