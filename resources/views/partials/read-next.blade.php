{{-- Links to the other main pages, so no page is a dead end for patients or search engines --}}
@php
    use App\Support\Icon;
    $slugs = \Illuminate\Support\Facades\Cache::rememberForever('site.pages.nav', fn () => \App\Models\Page::published()->pluck('slug', 'key')->all());
    $next = [
        'about' => ['stethoscope', 'About Dr. Zohaib', 'His training, experience and approach'],
        'treatments' => ['knee', 'All treatments', 'Knee, hip, shoulder, sports injuries and more'],
        'patient-guide' => ['file', "Patient's Guide", 'How to prepare, and what happens after surgery'],
        'international' => ['globe', 'International patients', 'Plan your treatment from abroad'],
        'contact' => ['map', 'Contact and clinic timings', 'Find the hospital or ask a question'],
    ];
    $next = array_slice(array_filter($next, fn ($key) => isset($slugs[$key]) && ! in_array($key, (array) ($skip ?? []), true), ARRAY_FILTER_USE_KEY), 0, 4, true);
@endphp
<nav class="section-sm rn" aria-labelledby="rn-title">
    <div class="wrap">
        <h2 id="rn-title">You may also want to read</h2>
        <ul>
            @foreach($next as $key => [$icon, $title, $text])
                <li><a href="{{ url('/'.$slugs[$key]) }}"><span class="ico-circle">{{ Icon::svg($icon) }}</span><span><strong>{{ $title }}</strong><small>{{ $text }}</small></span></a></li>
            @endforeach
        </ul>
    </div>
</nav>
