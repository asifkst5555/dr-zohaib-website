@extends('layouts.app')

@php
    use App\Support\Icon;
    use App\Support\Text;
    // Editable homepage copy, falling back to the approved defaults in config/home.php.
    $b = function (string $key) use ($page) {
        [$g, $f] = explode('.', $key, 2);
        return $page->block($key, config("home.$g.fields.$f.2"));
    };
    $heroImage = $page->image_path ?: '/images/dr/hero-solo-wide.webp';
    $credentials = Text::rows($site['credentials'] ?? '');
    $location = $locations->first();
@endphp

@section('content')

{{-- 1. HERO --}}
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <x-ur :text="$b('hero.urdu')" class="hero-urdu" />
            {{-- Each "·"-separated part stays on one line, so the eyebrow only wraps between parts. --}}
            <span class="eyebrow"><span>@foreach(explode(' · ', $b('hero.eyebrow')) as $part)@if(!$loop->first) · @endif<span class="eyebrow-part">{{ $part }}</span>@endforeach</span></span>
            <h1>{{ Text::emphasize($page->heading(), $b('hero.h1_em')) }}</h1>
            <p class="hero-sub">{{ $b('hero.sub') }}</p>
            <p class="lead hero-moments">{{ $b('hero.moments') }}</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="#callback">{{ Icon::svg('phone') }} {{ $b('hero.cta_primary') }}</a>
                <a class="btn btn-outline" href="{{ route('treatments.index') }}">{{ $b('hero.cta_secondary') }} {{ Icon::svg('arrow') }}</a>
            </div>
            @if($b('hero.note'))<p class="hero-note">{{ Icon::svg('chat') }} {{ $b('hero.note') }}</p>@endif
        </div>
        <div class="hero-visual">
            <div class="hero-photo hero-photo-wide">
                @php $heroAlt = $page->image_alt ?: 'Dr. Zohaib Nadeem Sial smiling beside the ZNS Orthopedics sign at his clinic'; @endphp
                @if($page->image_path)
                    <img src="{{ \App\Support\Seo::imageUrl($heroImage) }}" alt="{{ $heroAlt }}" width="1200" height="800" fetchpriority="high" decoding="async">
                @else
                    {{-- Desktop: square crop; tablets and phones: 3:2 crop --}}
                    <picture>
                        <source media="(min-width: 1101px)" srcset="{{ asset('images/dr/hero-solo-square.webp') }}" width="960" height="960">
                        <img src="{{ asset('images/dr/hero-solo-wide.webp') }}" alt="{{ $heroAlt }}" width="960" height="640" fetchpriority="high" decoding="async">
                    </picture>
                @endif
            </div>
            {{-- Quick authority cards around the image --}}
            @if($location)
                <div class="float-card fc-1"><span class="ico-circle">{{ Icon::svg('building') }}</span><span><strong>{{ $location->name }}</strong>{{ $location->city }}</span></div>
            @endif
            @if(!empty($site['qualifications']))
                <div class="float-card fc-2"><span class="ico-circle">{{ Icon::svg('award') }}</span><span><strong>{{ $site['qualifications'] }}</strong>Fellowship-trained in Germany</span></div>
            @endif
            @foreach(array_slice(Text::rows($b('hero.tags')), 0, 2) as $k => $tag)
                <a class="float-card fc-tag fc-{{ $k + 4 }}" href="{{ url('/treatments/'.trim($tag[2] ?? '', '/')) }}"><span class="ico-circle">{{ Icon::svg(($tag[1] ?? '') ?: 'check') }}</span><strong>{{ $tag[0] }}</strong></a>
            @endforeach
            @if(!empty($site['marham_rating']))
                <div class="float-card fc-3"><span><span class="stars" aria-hidden="true">{!! str_repeat(Icon::svg('star'), 5) !!}</span><strong>{{ $site['marham_rating'] }} on Marham</strong></span></div>
            @endif
        </div>
    </div>
</section>

{{-- 1b. DOES THIS SOUND LIKE YOU? Auto-advancing slides, pausable (WCAG 2.2.2), still for reduced-motion users. --}}
@php
    $slides = collect(range(1, 4))->map(fn ($n) => [
        'image' => $b("identify$n.image"), 'alt' => $b("identify$n.image_alt"), 'urdu' => $b("identify$n.urdu"),
        'title' => $b("identify$n.title"), 'points' => Text::lines($b("identify$n.points")), 'note' => $b("identify$n.note"),
        'link' => $b("identify$n.link"), 'link_label' => $b("identify$n.link_label"), 'icon' => $b("identify$n.icon"),
    ])->filter(fn ($s) => $s['title'])->values();
@endphp
@if($slides->isNotEmpty())
<section class="section identify" aria-labelledby="identify-title">
    <div class="wrap">
        <div class="section-head section-head--wide center reveal">
            <x-ur :text="$b('identify.urdu')" />
            @if(filled($b('identify.eyebrow')))<span class="eyebrow">{{ $b('identify.eyebrow') }}</span>@endif
            <h2 class="one-line" id="identify-title">{{ Text::emphasize($b('identify.title'), $b('identify.title_em')) }}</h2>
            @if(filled($b('identify.lead')))<p class="lead identify-lead">{{ $b('identify.lead') }}</p>@endif
        </div>

        <div class="id-carousel reveal" role="region" aria-roledescription="carousel" aria-label="Common joint problems"
             x-data="{
                i: 0, n: {{ $slides->count() }}, playing: true, timer: null,
                init() { if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.playing = false; this.start(); },
                start() { clearInterval(this.timer); if (this.playing) this.timer = setInterval(() => this.go(this.i + 1), 7000); },
                go(k) { this.i = (k + this.n) % this.n; },
                pick(k) { this.go(k); this.start(); },
                toggle() { this.playing = !this.playing; this.start(); }
             }"
             @mouseenter="clearInterval(timer)" @mouseleave="start()" @focusin="clearInterval(timer)" @focusout="start()">
            <div class="id-media">
                @foreach($slides as $k => $s)
                    <div @class(['id-img', 'is-on' => $k === 0]) :class="{ 'is-on': i === {{ $k }} }">
                        @if($s['image'])
                            <img src="{{ \App\Support\Seo::imageUrl($s['image']) }}" alt="{{ $s['alt'] }}" width="900" height="1000" loading="{{ $k === 0 ? 'eager' : 'lazy' }}" decoding="async">
                        @else
                            {{-- Placeholder until a photo is uploaded in Admin → Pages → Homepage --}}
                            <div class="id-ph" role="img" aria-label="{{ $s['alt'] }}">{{ Icon::svg($s['icon'] ?: 'bone') }}</div>
                        @endif
                    </div>
                @endforeach
                <div class="id-controls">
                    <button type="button" class="id-pause" @click="toggle()" :aria-label="playing ? 'Pause slideshow' : 'Play slideshow'">
                        <span x-show="playing" aria-hidden="true">❚❚</span><span x-show="!playing" x-cloak aria-hidden="true">▶</span>
                    </button>
                    <div class="id-dots" role="group" aria-label="Choose a slide">
                        @foreach($slides as $k => $s)
                            <button type="button" @click="pick({{ $k }})" :aria-current="i === {{ $k }} ? 'true' : 'false'" aria-label="Slide {{ $k + 1 }}: {{ $s['title'] }}"></button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="id-copy">
                {{-- All slides share one grid cell, so the card keeps the height of the longest slide and never jumps.
                     Announce changes only when the visitor is in control (not while auto-playing). --}}
                <div class="id-stack" :aria-live="playing ? 'off' : 'polite'">
                @foreach($slides as $k => $s)
                    <div @class(['id-slide', 'is-on' => $k === 0]) role="group" aria-roledescription="slide" aria-label="{{ $k + 1 }} of {{ $slides->count() }}"
                         :class="{ 'is-on': i === {{ $k }} }" :aria-hidden="(i !== {{ $k }}).toString()" :inert="i !== {{ $k }}" @if($k > 0) aria-hidden="true" inert @endif>
                        @if($s['urdu'])<p class="id-ur" lang="ur" dir="rtl">{{ $s['urdu'] }}</p>@endif
                        <h3>{{ $s['title'] }}</h3>
                        <ul class="id-points">
                            @foreach($s['points'] as $p)<li>{{ Icon::svg('check') }}<span>{{ $p }}</span></li>@endforeach
                        </ul>
                        @if($s['note'])<p class="id-note">{{ $s['note'] }}</p>@endif
                        <div class="id-actions">
                            <a class="btn btn-primary" href="#callback">{{ Icon::svg('phone') }} Yes, this is me</a>
                            @if($s['link'])<a class="link-arrow" href="{{ url('/treatments/'.trim($s['link'], '/')) }}">{{ $s['link_label'] ?: 'Learn more' }} {{ Icon::svg('arrow') }}</a>@endif
                        </div>
                    </div>
                @endforeach
                </div>
                <div class="id-nav">
                    <button type="button" class="id-arrow" @click="pick(i - 1)" aria-label="Previous slide">{{ Icon::svg('arrow') }}</button>
                    <span class="id-count" aria-hidden="true"><span x-text="i + 1">1</span> / {{ $slides->count() }}</span>
                    <button type="button" class="id-arrow id-next" @click="pick(i + 1)" aria-label="Next slide">{{ Icon::svg('arrow') }}</button>
                </div>
            </div>
        </div>
        @if($b('identify.footnote'))<p class="id-foot reveal">{{ $b('identify.footnote') }}</p>@endif
    </div>
</section>
@endif

{{-- 2. CALLBACK --}}
<section class="callback" id="callback" aria-labelledby="callback-title">
    <div class="wrap callback-grid">
        <div class="callback-intro">
            @if(filled($b('callback.eyebrow')))<span class="eyebrow">{{ $b('callback.eyebrow') }}</span>@endif
            <h2 id="callback-title">{{ Text::emphasize($b('callback.title'), $b('callback.title_em')) }}</h2>
            <p class="lead">{{ $b('callback.text') }}</p>
            <ul class="callback-points">
                @foreach(Text::lines($b('callback.points')) as $point)
                    <li>{{ Icon::svg('check') }} {{ $point }}</li>
                @endforeach
            </ul>
        </div>
        <x-callback-card />
    </div>
</section>

{{-- 3. STATS (only verified figures entered in the dashboard) --}}
@php $stats = Text::rows($b('stats.items')); @endphp
@if($stats)
    <section class="trust" aria-label="Key facts">
        <div class="wrap trust-grid" style="grid-template-columns: repeat({{ min(count($stats), 4) }}, 1fr)">
            @foreach($stats as $s)
                <div class="trust-item"><div class="trust-num">{{ $s[0] }}</div><div class="trust-label">{{ $s[1] ?? '' }}</div></div>
            @endforeach
        </div>
    </section>
@endif

{{-- 4. MEET DR. ZOHAIB --}}
<section class="section meet" id="meet" aria-labelledby="meet-title">
    {{-- A short, patient-focused introduction. Full story lives on the About page. --}}
    @php
        $proof = Text::rows($b('meet.proof'));
        if ($surgeries = trim((string) $b('meet.surgeries'))) {
            array_unshift($proof, [$surgeries, 'Joint replacements performed']);
        }
    @endphp
    <div class="wrap meet-grid">
        @if(!empty($site['intro_video_url']))
            <div class="reveal"><x-intro-video /></div>
        @else
            {{-- The photo makes way for the intro video once its link is added in Admin → Settings --}}
            <figure class="meet-photo reveal">
                <img src="{{ asset('images/dr/meet-consultation.webp') }}" alt="Dr. Zohaib showing a patient his X-ray and explaining what it means" width="730" height="585" loading="lazy" decoding="async">
                <figcaption>Discussing a patient's X-ray with him</figcaption>
            </figure>
        @endif
        <div class="meet-copy reveal">
            @if(filled($b('meet.eyebrow')))<span class="eyebrow">{{ $b('meet.eyebrow') }}</span>@endif
            <h2 id="meet-title">{{ Text::emphasize($b('meet.title'), $b('meet.title_em')) }}</h2>
            <p class="meet-lead">{{ $b('meet.lead') }}</p>
            <p class="meet-text">{{ $b('meet.text') }}</p>
            @if($proof)
                <ul class="meet-proof">
                    @foreach($proof as $p)
                        <li><strong>{{ $p[0] }}</strong>@if(!empty($p[1]))<span>{{ $p[1] }}</span>@endif</li>
                    @endforeach
                </ul>
            @endif

        {{-- Independent profiles (open in a new tab) and the About page --}}
        @php
            $profileUrl = $b('meet.link1_url') ?: ($site['linkedin_url'] ?? null);
            $clinicUrl = $b('meet.link2_url');
            $about = \App\Models\Page::where('key', 'about')->where('is_published', true)->value('slug');
        @endphp
        <div class="meet-links">
            @if($profileUrl)
                <a class="meet-link" href="{{ $profileUrl }}" target="_blank" rel="noopener">{{ $b('meet.link1_label') }} <span class="sr-only">(opens in a new tab)</span><span aria-hidden="true">↗</span></a>
            @endif
            @if($clinicUrl)
                <a class="meet-link" href="{{ $clinicUrl }}" target="_blank" rel="noopener">{{ $b('meet.link2_label') }} <span class="sr-only">(opens in a new tab)</span><span aria-hidden="true">↗</span></a>
            @endif
            @if($about)
                <a class="meet-link meet-link-main" href="{{ url('/'.$about) }}">{{ $b('meet.link3_label') }} <span aria-hidden="true">→</span></a>
            @endif
        </div>
        </div>
    </div>
</section>

{{-- 4b. WHY PATIENTS TRUST DR. ZOHAIB: verified authority points --}}
@php $trust = Text::rows($b('trust.items')); @endphp
@if($trust)
<section class="trust-band" aria-labelledby="trust-title">
    <div class="wrap">
        <h2 id="trust-title" class="trust-band-title one-line reveal">{{ Text::emphasize($b('trust.title'), $b('trust.title_em')) }}</h2>
        <ul class="trust-band-grid" style="--n: {{ count($trust) === 6 ? 3 : min(count($trust), 5) }}">
            @foreach($trust as $row)
                @php [$big, $small, $icon] = array_pad($row, 3, null); @endphp
                <li class="trust-band-item reveal">
                    <span class="trust-band-ico">{{ Icon::svg($icon ?: 'award') }}</span>
                    <strong>{{ $big }}</strong>
                    <span>{{ $small }}</span>
                </li>
            @endforeach
        </ul>
        @if(($aboutSlug = \App\Models\Page::where('key', 'about')->where('is_published', true)->value('slug')) && filled($b('trust.link_label')))
            <p class="trust-band-link reveal"><a href="{{ url('/'.$aboutSlug) }}#training">{{ $b('trust.link_label') }} <span aria-hidden="true">→</span></a></p>
        @endif
    </div>
</section>
@endif

{{-- 5. WHERE DOES IT HURT? Interactive body map --}}
@include('partials.home-finder')

{{-- 6. DO I REALLY NEED SURGERY? --}}
<section class="section bg-white decide" aria-labelledby="decide-title">
    @if($philosophy = Text::rows($b('decide.philosophy')))
        <div class="wrap">
            <ul class="philosophy reveal" aria-label="Dr. Zohaib's treatment philosophy">
                @foreach($philosophy as $row)<li><strong>{{ $row[0] }}</strong>{{ $row[1] ?? '' }}</li>@endforeach
            </ul>
        </div>
    @endif
    <div class="wrap decide-grid">
        <div class="decide-intro reveal">
            <x-ur :text="$b('decide.urdu')" />
            @if(filled($b('decide.eyebrow')))<span class="eyebrow">{{ $b('decide.eyebrow') }}</span>@endif
            <h2 id="decide-title">{{ Text::emphasize($b('decide.title'), $b('decide.title_em')) }}</h2>
            <p class="lead">{{ $b('decide.lead') }}</p>
            <p class="decide-sub">{{ $b('decide.sub') }}</p>
            @if($decidePhoto = $b('decide.photo'))
                <img class="decide-photo" src="{{ \App\Support\Seo::imageUrl($decidePhoto) }}" alt="{{ $b('decide.photo_alt') }}" width="1200" height="800" loading="lazy" decoding="async">
            @endif
        </div>
        <ol class="decide-steps">
            @foreach(Text::rows($b('decide.steps')) as $i => $step)
                <li class="decide-step reveal">
                    <span class="decide-num" aria-hidden="true">{{ $i + 1 }}</span>
                    <div><h3>{{ $step[0] }}</h3><p>{{ $step[1] ?? '' }}</p></div>
                </li>
            @endforeach
        </ol>
    </div>
    <div class="wrap">
        @if($preserve = Text::rows($b('decide.preserve')))
            <div class="preserve reveal">
                <h3>{{ $b('decide.preserve_title') }}</h3>
                <ul class="preserve-grid">
                    @foreach($preserve as $row)<li class="glow"><strong>{{ $row[0] }}</strong><span>{{ $row[1] ?? '' }}</span></li>@endforeach
                </ul>
                @if($navCategories->contains('slug', 'joint-preservation'))
                    <a class="link-arrow preserve-more" href="{{ route('treatments.category', 'joint-preservation') }}">See all joint preservation treatments {{ Icon::svg('arrow') }}</a>
                @endif
            </div>
        @endif
        <div class="decide-second reveal">
            <span class="ico-circle">{{ Icon::svg('chat') }}</span>
            <p>{{ $b('decide.second') }}</p>
            <a class="btn btn-primary" href="#callback">{{ $b('decide.second_cta') }} {{ Icon::svg('arrow') }}</a>
        </div>
    </div>
</section>

{{-- 8. WHAT HAPPENS NEXT --}}
<section class="section bg-ink on-dark" aria-labelledby="journey-title">
    <div class="wrap">
        <div class="section-head section-head--wide center reveal">
            <x-ur :text="$b('journey.urdu')" />
            @if(filled($b('journey.eyebrow')))<span class="eyebrow">{{ $b('journey.eyebrow') }}</span>@endif
            <h2 class="one-line" id="journey-title">{{ Text::emphasize($b('journey.title'), $b('journey.title_em')) }}</h2>
            <p class="lead">{{ $b('journey.lead') }}</p>
        </div>
        <ol class="journey">
            @foreach(Text::rows($b('journey.steps')) as $i => $step)
                <li class="journey-step reveal"><span class="num" aria-hidden="true">{{ $i + 1 }}</span><div><h3>{{ $step[0] }}</h3><p>{{ $step[1] ?? '' }}</p></div></li>
            @endforeach
        </ol>
        <div class="bring reveal">
            <span class="ico-circle">{{ Icon::svg('file') }}</span>
            <p><strong>Bring to your first visit:</strong> {{ $b('journey.bring') }}</p>
            <a class="btn btn-primary" href="#callback">{{ Icon::svg('phone') }} Request a callback</a>
        </div>
    </div>
</section>

{{-- 9. PATIENT EXPERIENCES --}}
<section class="section bg-sand" aria-labelledby="exp-title">
    <div class="wrap">
        <div class="section-head section-head--wide center reveal">
            <x-ur :text="$b('experiences.urdu')" />
            @if(filled($b('experiences.eyebrow')))<span class="eyebrow">{{ $b('experiences.eyebrow') }}</span>@endif
            <h2 class="one-line" id="exp-title">{{ Text::emphasize($b('experiences.title'), $b('experiences.title_em')) }}</h2>
            <p class="lead">{{ $b('experiences.lead') }}</p>
        </div>
        <x-testimonials :testimonials="$testimonials" />
    </div>
</section>

{{-- 10. FAQ --}}
@if($faqs->isNotEmpty())
    <section class="section bg-white" aria-labelledby="faq-title">
        <div class="wrap faq-wrap">
            <div class="reveal">
                <x-ur :text="$b('faq.urdu')" />
                @if(filled($b('faq.eyebrow')))<span class="eyebrow">{{ $b('faq.eyebrow') }}</span>@endif
                <h2 id="faq-title">{{ Text::emphasize($b('faq.title'), $b('faq.title_em')) }}</h2>
                <p class="lead">Can't find your answer? Ask us directly. We're happy to help.</p>
                <a class="btn btn-dark" href="#callback">{{ Icon::svg('phone') }} Request a callback</a>
            </div>
            <div class="reveal"><x-faq-list :faqs="$faqs" /></div>
        </div>
    </section>
@endif
@endsection