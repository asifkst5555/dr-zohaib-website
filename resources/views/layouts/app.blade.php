@php
    use App\Support\SchemaFactory;
    $schemaNodes = array_merge(
        [SchemaFactory::website(), SchemaFactory::physician()],
        $seo->breadcrumbs ? [SchemaFactory::breadcrumbs($seo->breadcrumbs)] : [],
        $seo->schema,
    );
@endphp
<!DOCTYPE html>
<html lang="en-PK">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo->title }}</title>
    @if($seo->description)<meta name="description" content="{{ $seo->description }}">@endif
    <meta name="robots" content="{{ $seo->robots() }}">
    <link rel="canonical" href="{{ $seo->canonicalUrl() }}">

    {{-- Social sharing --}}
    <meta property="og:type" content="{{ $seo->ogType }}">
    <meta property="og:site_name" content="{{ App\Support\Seo::BRAND }}">
    <meta property="og:title" content="{{ $seo->ogTitle ?? $seo->title }}">
    @if($seo->description)<meta property="og:description" content="{{ $seo->description }}">@endif
    <meta property="og:url" content="{{ $seo->canonicalUrl() }}">
    <meta property="og:locale" content="en_PK">
    @if($seo->ogImage)<meta property="og:image" content="{{ $seo->ogImage }}">@endif
    <meta name="twitter:card" content="{{ $seo->ogImage ? 'summary_large_image' : 'summary' }}">
    @if($seo->modified)<meta property="article:modified_time" content="{{ $seo->modified->toAtomString() }}">@endif
    @if($seo->published)<meta property="article:published_time" content="{{ $seo->published->toAtomString() }}">@endif
    @if(!empty($site['google_site_verification']))<meta name="google-site-verification" content="{{ $site['google_site_verification'] }}">@endif

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta name="theme-color" content="#0B2259">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json">{!! json_encode(SchemaFactory::graph($schemaNodes), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
</head>
<body class="{{ ($site['stethoscope_cursor'] ?? '1') === '1' ? 'steth-cursor' : '' }}">
    <a class="skip" href="#main">Skip to main content</a>

    @include('partials.header')

    <main id="main" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
