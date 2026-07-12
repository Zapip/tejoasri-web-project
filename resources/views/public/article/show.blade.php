<x-layouts::public>
    {{-- Reading Progress Bar --}}
    <div x-data="{ 
            percent: 0,
            updateProgress() {
                const scrollTop = window.scrollY || document.documentElement.scrollTop;
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                this.percent = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
            }
         }"
         @scroll.window="updateProgress()"
         x-init="updateProgress()"
         class="fixed top-0 left-0 w-full h-1 z-50 pointer-events-none bg-transparent">
        <div class="h-full transition-all duration-75"
             :style="`width: ${percent}%; background-color: var(--color-primary-container);`"
             style="width: 0%;"></div>
    </div>

    <div x-data="{ activeImage: '{{ $article->primaryImage ? Storage::url($article->primaryImage->file_path) : '' }}', fullscreenOpen: false }">
        {{-- Hero Image Section --}}
        <section class="relative w-full" style="height: 480px; background-color: var(--color-surface-container-high);">
            @if($article->primaryImage)
                <img :src="activeImage" src="{{ Storage::url($article->primaryImage->file_path) }}"
                     alt="{{ $article->title }}"
                     class="w-full h-full object-cover cursor-zoom-in hover:opacity-95 transition-opacity"
                     @click="fullscreenOpen = true">
            @else
                <div class="w-full h-full flex items-center justify-center text-zinc-300 bg-zinc-100 dark:bg-zinc-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                    </svg>
                </div>
            @endif
        </section>

        {{-- Fullscreen Lightbox Modal --}}
        @if($article->primaryImage)
            <div x-show="fullscreenOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @keydown.escape.window="fullscreenOpen = false"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
                 style="display: none;">
                
                {{-- Close button --}}
                <button @click="fullscreenOpen = false" 
                        class="absolute top-4 right-4 text-white hover:text-gray-300 transition-colors p-2 focus:outline-none"
                        aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                {{-- Fullscreen Image --}}
                <img :src="activeImage" 
                     src="{{ Storage::url($article->primaryImage->file_path) }}"
                     alt="{{ $article->title }}"
                     class="max-w-full max-h-full object-contain rounded-lg shadow-2xl"
                     @click.away="fullscreenOpen = false">
            </div>
        @endif

        {{-- Content Section --}}
        <section class="section-spacing" style="background-color: var(--color-surface-container-lowest); margin-top: -80px; position: relative; z-index: 10;">
            <div class="container-page">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                    {{-- Left: Main Article Content --}}
                    <div class="lg:col-span-2 bg-white rounded-xl p-8 md:p-10" style="box-shadow: var(--shadow-lg); margin-top: -60px;">
                        
                        {{-- Meta Badges --}}
                        <div class="flex items-center gap-3 mb-5 flex-wrap"
                            data-aos="fade-up" data-aos-delay="100">
                            <span class="badge {{ $article->category === 'berita' ? 'badge-umkm' : ($article->category === 'event' ? 'badge-bumdes' : 'bg-blue-100 text-blue-800') }} uppercase tracking-wider text-[11px] font-bold">
                                @if($article->category === 'kegiatan')
                                    Kegiatan
                                @else
                                    {{ $article->category }}
                                @endif
                            </span>

                            <span class="text-caption" style="color: var(--color-text-muted);">
                                {{ $article->created_at->translatedFormat('d M Y H:i') }} WIB
                            </span>
                        </div>

                        {{-- Title --}}
                        <h1 class="text-display-lg-mobile md:text-display-lg mb-6 leading-tight" style="color: var(--color-on-surface); font-weight: 700;"
                            data-aos="fade-up" data-aos-delay="200">
                            {{ $article->title }}
                        </h1>

                        {{-- Event Info Box if category is event --}}
                        @if($article->category === 'event' && $article->event_date)
                            <div class="p-4 rounded-lg mb-8 flex items-center gap-3 border" style="background-color: var(--color-surface-container-low); border-color: var(--color-outline-variant);"
                                 data-aos="fade-up" data-aos-delay="300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Tanggal Pelaksanaan</p>
                                    <p class="text-body-md font-bold" style="color: var(--color-on-surface);">{{ $article->event_date->translatedFormat('l, d F Y') }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Rich Text Content --}}
                        <article class="prose prose-zinc dark:prose-invert max-w-none mb-10" style="line-height: 1.8;"
                                 data-aos="fade-up" data-aos-delay="400">
                            {!! $article->content !!}
                        </article>

                        {{-- Thumbnail Gallery (if multiple images) --}}
                        @if($article->gallery->count() > 1)
                            <div class="mt-8 pt-8 border-t" style="border-color: var(--color-border);">
                                <h3 class="text-title-md font-semibold mb-4" style="color: var(--color-on-surface);">Galeri Dokumentasi</h3>
                                <div class="flex gap-4 overflow-x-auto pb-2" style="scrollbar-width: thin;">
                                    @foreach($article->gallery as $media)
                                        @php $imageUrl = Storage::url($media->file_path); @endphp
                                        <div @click="activeImage = '{{ $imageUrl }}'; window.scrollTo({top: 0, behavior: 'smooth'});"
                                             class="w-28 h-28 shrink-0 rounded-lg overflow-hidden cursor-pointer border-2 transition-all duration-200 hover:opacity-80 {{ $media->is_primary ? 'border-primary' : 'border-transparent' }}"
                                             :class="activeImage === '{{ $imageUrl }}' ? 'border-primary' : 'border-transparent'"
                                             style="{{ $media->is_primary ? 'border-color: var(--color-primary-container);' : 'border-color: transparent;' }}"
                                             :style="activeImage === '{{ $imageUrl }}' ? 'border-color: var(--color-primary-container);' : 'border-color: transparent;'">
                                            <img src="{{ $imageUrl }}" alt="Dokumentasi {{ $article->title }}" class="w-full h-full object-cover" loading="lazy">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Right: Sidebar --}}
                    <div class="lg:col-span-1">
                        <div class="space-y-8 sticky top-24">
                            
                            {{-- Back to List Card --}}
                            <div class="bg-white rounded-xl p-6 border" style="box-shadow: var(--shadow-sm); border-color: var(--color-outline-variant);"
                                 data-aos="fade-up" data-aos-delay="300" data-aos-offset="50">
                                <h3 class="text-title-md font-semibold mb-4" style="color: var(--color-on-surface);">Navigasi</h3>
                                <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary w-full flex items-center justify-center gap-2" style="border-color: var(--color-outline-variant); color: var(--color-on-surface);">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                    </svg>
                                    Kembali ke Kabar Desa
                                </a>
                            </div>

                            {{-- Recent Activities --}}
                            @if($recentArticles->isNotEmpty())
                                <div class="bg-white rounded-xl p-6 border" style="box-shadow: var(--shadow-sm); border-color: var(--color-outline-variant);"
                                     data-aos="fade-up" data-aos-delay="400" data-aos-offset="50">
                                    <h3 class="text-title-md font-semibold mb-4 border-b pb-3" style="color: var(--color-on-surface); border-color: var(--color-border);">Kabar Terbaru Lainnya</h3>
                                    
                                    <div class="space-y-4">
                                        @foreach($recentArticles as $recent)
                                            <div class="flex items-start gap-3">
                                                {{-- Mini Thumbnail --}}
                                                <div class="w-16 h-16 shrink-0 rounded-lg overflow-hidden bg-zinc-100">
                                                    @if($recent->primaryImage)
                                                        <img src="{{ Storage::url($recent->primaryImage->file_path) }}" alt="{{ $recent->title }}" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-zinc-300">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Mini Title & Info --}}
                                                <div class="flex-1 min-w-0">
                                                    <a href="{{ route('kegiatan.show', $recent->slug) }}" class="text-sm font-semibold line-clamp-2 hover:underline transition-colors hover:text-primary" style="color: var(--color-on-surface); line-height: 1.4;">
                                                        {{ $recent->title }}
                                                    </a>
                                                    <span class="text-caption block mt-1" style="color: var(--color-text-muted);">
                                                        {{ $recent->created_at->translatedFormat('d M Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
</x-layouts::public>
