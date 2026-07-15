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
            <a href="{{ route('produk.index') }}"
               class="text-label-md no-underline transition-colors duration-200 {{ request()->routeIs('produk.*') ? 'font-bold' : '' }}"
               style="color: {{ request()->routeIs('produk.*') ? 'var(--color-primary-container)' : 'var(--color-text-body)' }}; {{ request()->routeIs('produk.*') ? 'text-decoration: underline; text-underline-offset: 6px; text-decoration-thickness: 2px;' : '' }}">
                Produk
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
            id="mobile-menu-btn"
            class="md:hidden p-2 rounded-md focus:outline-none flex items-center justify-center w-10 h-10"
            style="color: var(--color-on-surface);"
            aria-label="Toggle menu"
            aria-expanded="false"
        >
            <div class="relative w-6 h-6 flex items-center justify-center">
                <span id="hamburger-line-1" class="block w-6 h-0.5 bg-current rounded absolute transition-all duration-300 ease-in-out transform -translate-y-1.5"></span>
                <span id="hamburger-line-2" class="block w-6 h-0.5 bg-current rounded absolute transition-all duration-300 ease-in-out"></span>
                <span id="hamburger-line-3" class="block w-6 h-0.5 bg-current rounded absolute transition-all duration-300 ease-in-out transform translate-y-1.5"></span>
            </div>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="md:hidden border-t overflow-hidden transition-all duration-300 ease-in-out max-h-0 opacity-0 pointer-events-none" style="background-color: var(--color-surface-container-lowest); border-color: transparent;">
        <div class="container-page py-4 flex flex-col gap-3">
            <a href="{{ route('home') }}" class="text-label-md py-2 no-underline transition-colors duration-200" style="color: var(--color-text-body);">Beranda</a>
            <a href="{{ route('usaha.index') }}" class="text-label-md py-2 no-underline transition-colors duration-200" style="color: var(--color-text-body);">Usaha</a>
            <a href="{{ route('produk.index') }}" class="text-label-md py-2 no-underline transition-colors duration-200" style="color: var(--color-text-body);">Produk</a>
            <a href="{{ route('kegiatan.index') }}" class="text-label-md py-2 no-underline transition-colors duration-200" style="color: var(--color-text-body);">Kegiatan Ekonomi</a>
            {{-- <a href="{{ route('login') }}" class="btn btn-secondary btn-sm mt-2 text-center">Login Admin</a> --}}
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const line1 = document.getElementById('hamburger-line-1');
        const line2 = document.getElementById('hamburger-line-2');
        const line3 = document.getElementById('hamburger-line-3');

        if (btn && menu && line1 && line2 && line3) {
            btn.addEventListener('click', () => {
                const isExpanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', !isExpanded);

                if (!isExpanded) {
                    // Open Menu
                    menu.classList.remove('max-h-0', 'opacity-0', 'pointer-events-none');
                    menu.classList.add('max-h-60', 'opacity-100', 'pointer-events-auto');
                    menu.style.borderColor = 'var(--color-border)';

                    // Animate Hamburger to X
                    line1.classList.remove('-translate-y-1.5');
                    line1.classList.add('translate-y-0', 'rotate-45');

                    line2.classList.add('opacity-0');

                    line3.classList.remove('translate-y-1.5');
                    line3.classList.add('translate-y-0', '-rotate-45');
                } else {
                    // Close Menu
                    menu.classList.remove('max-h-60', 'opacity-100', 'pointer-events-auto');
                    menu.classList.add('max-h-0', 'opacity-0', 'pointer-events-none');
                    menu.style.borderColor = 'transparent';

                    // Animate Hamburger back to default
                    line1.classList.remove('translate-y-0', 'rotate-45');
                    line1.classList.add('-translate-y-1.5');

                    line2.classList.remove('opacity-0');

                    line3.classList.remove('translate-y-0', '-rotate-45');
                    line3.classList.add('translate-y-1.5');
                }
            });
        }
    });
</script>
