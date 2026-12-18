@props(['testimonials'])
@php use App\Support\Icon; @endphp
@if($testimonials->isNotEmpty())
    <div class="testi-grid">
        @foreach($testimonials as $t)
            <figure class="testi reveal">
                @if($t->treatment_label || $t->procedure)
                    <span class="cat">{{ $t->treatment_label ?: $t->procedure->title }}@if($t->location) · {{ $t->location }}@endif</span>
                @endif
                @if($t->before_text)<p class="testi-before"><strong>Before:</strong> {{ $t->before_text }}</p>@endif
                <blockquote>“{{ $t->quote }}”</blockquote>
                @if($t->after_text)<p class="testi-after"><strong>Now:</strong> {{ $t->after_text }}</p>@endif
                <figcaption class="testi-who">
                    <span class="testi-avatar" aria-hidden="true">{{ mb_substr($t->patient_name, 0, 1) }}</span>
                    <span><strong>{{ $t->patient_name }}</strong>@if($t->location)<span>{{ $t->location }}</span>@endif</span>
                </figcaption>
            </figure>
        @endforeach
    </div>
@endif

@if(!empty($site['marham_url']))
    <div class="reviews-bar">
        <span class="stars" aria-hidden="true">{!! str_repeat(Icon::svg('star'), 5) !!}</span>
        <strong>{{ $site['marham_rating'] ?? '' }}</strong>
        <span>on</span>
        <a class="link-arrow" href="{{ $site['marham_url'] }}" target="_blank" rel="noopener">Marham {{ Icon::svg('external') }}</a>
    </div>
@endif
