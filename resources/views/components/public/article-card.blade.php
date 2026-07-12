@props(['article'])

<article class="card overflow-hidden group flex flex-col h-full bg-white rounded-lg transition-transform duration-300 hover:-translate-y-1" style="box-shadow: 0px 4px 12px rgba(27, 94, 59, 0.05);" {{ $attributes }}>
    {{-- Card Image --}}
    <div class="relative w-full aspect-video overflow-hidden bg-zinc-100">
        @if($article->primaryImage)
            <img src="{{ Storage::url($article->primaryImage->file_path) }}" 
                 alt="{{ $article->title }}" 
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                 loading="lazy">
        @else
            <div class="w-full h-full flex items-center justify-center text-zinc-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                </svg>
            </div>
        @endif

        {{-- Category Badge overlay --}}
        <div class="absolute top-4 left-4">
            <span class="badge {{ $article->category === 'berita' ? 'badge-umkm' : ($article->category === 'event' ? 'badge-bumdes' : 'bg-blue-100 text-blue-800') }} uppercase tracking-wider text-[11px] font-bold">
                @if($article->category === 'kegiatan')
                    Kegiatan
                @else
                    {{ $article->category }}
                @endif
            </span>
        </div>
    </div>

    {{-- Card Content --}}
    <div class="p-6 flex-1 flex flex-col justify-between">
        <div>
            {{-- Date & Info --}}
            <div class="flex items-center gap-2 mb-3 text-caption" style="color: var(--color-text-muted);">
                <span>{{ $article->created_at->translatedFormat('d M Y') }}</span>
                @if($article->category === 'event' && $article->event_date)
                    <span>•</span>
                    <span class="font-medium text-primary">Event: {{ $article->event_date->translatedFormat('d M Y') }}</span>
                @endif
            </div>

            {{-- Title --}}
            <h3 class="text-title-md font-bold mb-3 line-clamp-2 transition-colors duration-200 group-hover:text-primary-container" style="color: var(--color-on-surface); line-height: 1.4;">
                <a href="{{ route('kegiatan.show', $article->slug) }}" class="hover:underline focus:outline-none">
                    {{ $article->title }}
                </a>
            </h3>

            {{-- Snippet --}}
            <p class="text-body-sm line-clamp-2 mb-4" style="color: var(--color-text-muted);">
                {{ trim(strip_tags(str_replace(['<p>', '<br>', '<br/>', '<ul>', '<li>'], [' ', ' ', ' ', ' ', ' '], $article->content))) }}
            </p>
        </div>

        {{-- Read Link --}}
        <div class="pt-4 border-t border-zinc-100 flex items-center justify-between">
            <a href="{{ route('kegiatan.show', $article->slug) }}" class="text-sm font-semibold flex items-center gap-1 hover:opacity-80 transition-opacity" style="color: var(--color-primary);">
                <span>Selengkapnya</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</article>
