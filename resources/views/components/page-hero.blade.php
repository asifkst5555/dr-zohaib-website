@props(['h1', 'em' => null, 'eyebrow' => null, 'urdu' => null, 'lead' => null, 'image' => null, 'imageAlt' => '', 'imageSrcset' => null, 'wide' => false, 'portrait' => false, 'large' => false, 'aside' => null, 'bgImage' => null, 'center' => false])
<section @class(['page-hero', 'page-hero--photo' => $bgImage, 'page-hero--center' => $center])>
    @if($bgImage)
        <img class="page-hero-bg" src="{{ \App\Support\Seo::imageUrl($bgImage) }}" alt="" aria-hidden="true" width="1536" height="1024" fetchpriority="high" decoding="async">
    @endif
    <div @class(['wrap', 'page-hero-grid' => $image || isset($aside), 'page-hero-grid--wide' => $wide && $image, 'page-hero-grid--portrait' => $portrait && $image, 'page-hero-grid--large' => $large && $image])>
        <div>
            <x-breadcrumbs :items="$seo->breadcrumbs" />
            <x-ur :text="$urdu" />
            @if($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endif
            <h1>{{ \App\Support\Text::emphasize($h1, $em) }}</h1>
            @if($lead)<p class="lead">{{ $lead }}</p>@endif
            {{ $slot }}
        </div>
        @if($image)
            <img @class(['page-hero-img', 'page-hero-img--wide' => $wide, 'page-hero-img--portrait' => $portrait, 'page-hero-img--large' => $large]) src="{{ \App\Support\Seo::imageUrl($image) }}" @if($imageSrcset) srcset="{{ $imageSrcset }}" sizes="(max-width: 1100px) 100vw, 620px" @endif alt="{{ $imageAlt }}" width="{{ $wide ? 1536 : ($portrait ? 960 : 1200) }}" height="{{ $wide ? 1024 : ($portrait ? 1200 : 900) }}" fetchpriority="high" decoding="async">
        @elseif(isset($aside))
            <div>{{ $aside }}</div>
        @endif
    </div>
</section>
