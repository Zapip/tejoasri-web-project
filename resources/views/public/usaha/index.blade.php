<x-layouts::public>
    <section class="section-spacing" style="background-color: var(--color-surface-container-lowest);">
        <div class="container-page">
            <div class="text-center mb-12">
                <h1 class="text-display-md md:text-display-lg" style="color: var(--color-primary);">Unit Usaha Desa Tejoasri</h1>
                <p class="text-body-lg mt-4 mx-auto" style="max-width: 600px; color: var(--color-text-body);">
                    Menampilkan daftar lengkap usaha milik BUMDes maupun UMKM dari warga Desa Tejoasri.
                </p>
            </div>

            {{-- Section BUMDes --}}
            <div class="mb-16">
                <h2 class="text-headline-md mb-6" style="color: var(--color-on-surface); border-left: 4px solid var(--color-primary); padding-left: 12px;">Usaha BUMDes</h2>
                
                @if($bumdes->isEmpty())
                    <p class="text-body-md" style="color: var(--color-text-muted);">Belum ada unit usaha BUMDes.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($bumdes as $usaha)
                            <a href="{{ route('usaha.show', $usaha->slug) }}" class="card no-underline group block h-full flex flex-col">
                                <div class="w-full h-48 bg-zinc-200 overflow-hidden relative">
                                    @if($usaha->primaryImage)
                                        <img src="{{ Storage::url($usaha->primaryImage->file_path) }}" alt="{{ $usaha->nama_usaha }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-zinc-200 text-zinc-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="absolute top-3 right-3">
                                        <span class="badge badge-bumdes shadow-sm">BUMDes</span>
                                    </div>
                                </div>
                                <div class="p-5 flex-1 flex flex-col">
                                    <h3 class="text-title-lg mb-2 group-hover:text-primary transition-colors" style="color: var(--color-on-surface);">{{ $usaha->nama_usaha }}</h3>
                                    <p class="text-body-md line-clamp-2 mb-4" style="color: var(--color-text-body);">{{ $usaha->deskripsi }}</p>
                                    <div class="mt-auto flex items-center text-sm font-medium" style="color: var(--color-primary);">
                                        Lihat Detail 
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Section UMKM --}}
            <div>
                <h2 class="text-headline-md mb-6" style="color: var(--color-on-surface); border-left: 4px solid var(--color-primary-container); padding-left: 12px;">UMKM Warga</h2>
                
                @if($umkm->isEmpty())
                    <p class="text-body-md" style="color: var(--color-text-muted);">Belum ada UMKM yang terdaftar.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($umkm as $usaha)
                            <a href="{{ route('usaha.show', $usaha->slug) }}" class="card no-underline group block h-full flex flex-col">
                                <div class="w-full h-40 bg-zinc-200 overflow-hidden relative">
                                    @if($usaha->primaryImage)
                                        <img src="{{ Storage::url($usaha->primaryImage->file_path) }}" alt="{{ $usaha->nama_usaha }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-zinc-200 text-zinc-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="absolute top-2 right-2">
                                        <span class="badge badge-umkm shadow-sm text-xs py-0.5 px-2">UMKM</span>
                                    </div>
                                </div>
                                <div class="p-4 flex-1 flex flex-col">
                                    <h3 class="text-title-md mb-1 group-hover:text-primary transition-colors" style="color: var(--color-on-surface);">{{ $usaha->nama_usaha }}</h3>
                                    <p class="text-body-sm line-clamp-2 mb-3" style="color: var(--color-text-muted);">{{ $usaha->deskripsi }}</p>
                                    <div class="mt-auto flex items-center text-xs font-medium uppercase tracking-wide" style="color: var(--color-primary-container);">
                                        Lihat Detail &rarr;
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    
                    @if($umkm->hasPages())
                        <div class="mt-10 flex justify-center">
                            {{ $umkm->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </section>
</x-layouts::public>
