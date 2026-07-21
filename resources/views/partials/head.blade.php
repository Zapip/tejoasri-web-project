<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title . ' - ' . config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
</title>

{{-- SEO Meta Tags --}}
<meta name="description"
    content="{{ $meta_description ?? $site_setting->deskripsi_situs ?? 'Portal Ekonomi Desa Tejoasri — platform digital untuk mempromosikan unit usaha BUMDes, UMKM, dan kegiatan ekonomi desa.' }}">
<meta name="keywords" content="tejoasri, desa tejoasri, BUMDes, UMKM, keramba, keramba perorangan, keramba desa, petani kerambah, ikan tambak,laren, lamongan, pemerintah desa tejoasri, tejoasri laren, tejoasri lamongan, tejoasri laren lamongan, warga tejoasri, dayung, lomba dayung, lomba dayung tejoasri, tejoasri dayung, sungai bengawan solo">
<link rel="canonical" href="{{ $meta_canonical ?? url()->current() }}">


{{-- Open Graph --}}
<meta property="og:type" content="{{ $meta_og_type ?? 'website' }}">
<meta property="og:site_name" content="{{ config('app.name', 'Portal Ekonomi Desa Tejoasri') }}">
<meta property="og:title" content="{{ $meta_title ?? ($title ?? config('app.name', 'Portal Ekonomi Desa Tejoasri')) }}">
<meta property="og:description"
    content="{{ $meta_description ?? $site_setting->deskripsi_situs ?? 'Portal Ekonomi Desa Tejoasri — platform digital untuk mempromosikan unit usaha BUMDes, UMKM, dan kegiatan ekonomi desa.' }}">
<meta property="og:url" content="{{ $meta_canonical ?? url()->current() }}">
@if(!empty($meta_image))
    <meta property="og:image" content="{{ $meta_image }}">
@else
    <meta property="og:image" content="{{ asset('logo.webp') }}">
@endif

{{-- Twitter Card --}}
<meta name="twitter:card" content="{{ !empty($meta_image) ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title"
    content="{{ $meta_title ?? ($title ?? config('app.name', 'Portal Ekonomi Desa Tejoasri')) }}">
<meta name="twitter:description"
    content="{{ $meta_description ?? $site_setting->deskripsi_situs ?? 'Portal Ekonomi Desa Tejoasri — platform digital untuk mempromosikan unit usaha BUMDes, UMKM, dan kegiatan ekonomi desa.' }}">
@if(!empty($meta_image))
    <meta name="twitter:image" content="{{ $meta_image }}">
@else
    <meta name="twitter:image" content="{{ asset('logo.webp') }}">
@endif

{{-- Favicon --}}
<link rel="icon" href="{{ asset('logo.webp') }}" type="image/webp">
<link rel="apple-touch-icon" href="{{ asset('logo.webp') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
    rel="stylesheet">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance