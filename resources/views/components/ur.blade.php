@props(['text' => null])
@if(filled($text))
    <p {{ $attributes->merge(['class' => 'ur-kicker']) }} lang="ur" dir="rtl">{{ $text }}</p>
@endif
