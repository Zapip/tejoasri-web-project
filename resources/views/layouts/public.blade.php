<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    @stack('head')
</head>
<body class="min-h-screen bg-background text-body-md" style="color: var(--color-text-body);">

    {{-- Navbar --}}
    <x-public.navbar />

    {{-- Main Content --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <x-public.footer />

    @fluxScripts
    @stack('scripts')
</body>
</html>
