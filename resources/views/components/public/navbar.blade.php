{{-- Public Navbar Component --}}
<nav class="navbar" id="public-navbar">
    <div class="container-page h-full flex items-center justify-between">
        {{-- Brand / Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline">
            {{-- Logo placeholder — akan diganti dari Settings --}}
            <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: var(--color-primary-container);">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/>
                </svg>
            </div>
            <div>
                <span class="text-label-md block" style="color: var(--color-primary-container);">Portal Ekonomi</span>
                <span class="text-caption block" style="color: var(--color-text-muted);">Desa Tejoasri</span>
            </div>
        </a>

        {{-- Desktop Navigation --}}
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}"
               class="text-label-md no-underline transition-colors duration-200 {{ request()->routeIs('home') ? '' : '' }}"
               style="color: {{ request()->routeIs('home') ? 'var(--color-primary-container)' : 'var(--color-text-body)' }};">
                Beranda
            </a>
            <a href="{{ route('usaha.index') }}"
               class="text-label-md no-underline transition-colors duration-200"
               style="color: {{ request()->routeIs('usaha.*') ? 'var(--color-primary-container)' : 'var(--color-text-body)' }};">
                Usaha
            </a>
            <a href="{{ route('kegiatan.index') }}"
               class="text-label-md no-underline transition-colors duration-200"
               style="color: {{ request()->routeIs('kegiatan.*') ? 'var(--color-primary-container)' : 'var(--color-text-body)' }};">
                Kegiatan Ekonomi
            </a>
        </div>

        {{-- Mobile Toggle --}}
        <button
            class="md:hidden p-2 rounded-md"
            style="color: var(--color-on-surface);"
            onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
            aria-label="Toggle menu"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="4" x2="20" y1="12" y2="12"/>
                <line x1="4" x2="20" y1="6" y2="6"/>
                <line x1="4" x2="20" y1="18" y2="18"/>
            </svg>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden md:hidden border-t" style="background-color: var(--color-surface-container-lowest); border-color: var(--color-border);">
        <div class="container-page py-4 flex flex-col gap-3">
            <a href="{{ route('home') }}" class="text-label-md py-2 no-underline" style="color: var(--color-text-body);">Beranda</a>
            <a href="{{ route('usaha.index') }}" class="text-label-md py-2 no-underline" style="color: var(--color-text-body);">Usaha</a>
            <a href="{{ route('kegiatan.index') }}" class="text-label-md py-2 no-underline" style="color: var(--color-text-body);">Kegiatan Ekonomi</a>
        </div>
    </div>
</nav>
