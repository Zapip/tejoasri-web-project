{{-- Public Navbar Component --}}
<nav class="navbar" id="public-navbar">
    <div class="container-page h-full flex items-center justify-between">
        {{-- Brand / Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline">
            <img src="{{ asset('logo.webp') }}" alt="Logo Desa Tejoasri" class="w-10 h-10 object-contain" />
            <div>
                <span class="text-label-md block" style="color: var(--color-primary-container);">Portal Ekonomi</span>
                <span class="text-caption block" style="color: var(--color-text-muted);">Desa Tejoasri</span>
            </div>
        </a>

        {{-- Desktop Navigation --}}
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}"
               class="text-label-md no-underline transition-colors duration-200"
               style="color: {{ request()->routeIs('home') ? 'var(--color-primary-container)' : 'var(--color-text-body)' }};">
                Beranda
            </a>
            <a href="{{ route('usaha.index') }}"
               class="text-label-md no-underline transition-colors duration-200 {{ request()->routeIs('usaha.*') ? 'font-bold' : '' }}"
               style="color: {{ request()->routeIs('usaha.*') ? 'var(--color-primary-container)' : 'var(--color-text-body)' }}; {{ request()->routeIs('usaha.*') ? 'text-decoration: underline; text-underline-offset: 6px; text-decoration-thickness: 2px;' : '' }}">
                Usaha
            </a>
            <a href="{{ route('kegiatan.index') }}"
               class="text-label-md no-underline transition-colors duration-200 {{ request()->routeIs('kegiatan.*') ? 'font-bold' : '' }}"
               style="color: {{ request()->routeIs('kegiatan.*') ? 'var(--color-primary-container)' : 'var(--color-text-body)' }}; {{ request()->routeIs('kegiatan.*') ? 'text-decoration: underline; text-underline-offset: 6px; text-decoration-thickness: 2px;' : '' }}">
                Kegiatan Ekonomi
            </a>

            {{-- Login Admin Button
            <a href="{{ route('login') }}"
               class="btn btn-secondary btn-sm"
               style="border-color: var(--color-primary); color: var(--color-primary); gap: 6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" x2="3" y1="12" y2="12"/>
                </svg>
                Login Admin
            </a> --}}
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
            {{-- <a href="{{ route('login') }}" class="btn btn-secondary btn-sm mt-2 text-center">Login Admin</a> --}}
        </div>
    </div>
</nav>
