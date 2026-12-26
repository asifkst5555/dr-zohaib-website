@extends('layouts.app')
@php
    use App\Support\Icon;
    use App\Support\Text;
    $p = $procedure;
    $sections = array_filter([
        'who' => $p->who ? ($p->who_heading ?: 'Who may need '.\Illuminate\Support\Str::lower($p->title).'?') : null,
        'options' => $p->options ? 'Surgical and non-surgical choices' : null,
        'process' => $p->steps ? 'The procedure & recovery' : null,
        'risks' => $p->risks ? 'Risks & limitations' : null,
        'more' => $p->body ? 'More information' : null,
        'faqs' => $p->faqs->isNotEmpty() ? 'Frequently asked questions' : null,
    ]);
    // Pages covering two joints: "# Knee" / "# Shoulder" lines in the lists become a switch at the top
    $parts = array_values(array_filter(array_unique([...array_keys(Text::parts($p->who)), ...array_keys(Text::parts($p->options)), ...array_keys(Text::parts($p->steps))])));
    $partIds = array_map(fn ($name) => \Illuminate\Support\Str::slug($name), $parts);
    $wa = Text::whatsappUrl($site['whatsapp'] ?? null, 'Assalam o Alaikum, I would like advice about '.$p->title.'.');
@endphp

@section('content')
<x-page-hero large :h1="$p->heading()" :eyebrow="$p->kicker" :urdu="$p->urdu_title" :lead="$p->summary" :image="$p->image_path" :image-alt="$p->image_alt ?: $p->title">
    <div class="hero-actions" style="margin:0">
        <a class="btn btn-primary" href="{{ url('/') }}#callback">{{ Icon::svg('calendar') }} Book a consultation</a>
        @if($wa)<a class="btn btn-outline" href="{{ $wa }}" target="_blank" rel="noopener">{{ Icon::svg('whatsapp') }} Ask a question</a>@endif
    </div>
    @if($p->medically_reviewed_at)
        <p class="reviewed">{{ Icon::svg('shield') }} Medically reviewed by Dr. Zohaib Nadeem Sial on <time datetime="{{ $p->medically_reviewed_at->toDateString() }}">{{ $p->medically_reviewed_at->format('j F Y') }}</time></p>
    @endif
</x-page-hero>

<section class="section">
    <div class="wrap t-layout">
        <article @if($parts) x-data="{ part: @js($partIds[0]), sync() { const id = location.hash.slice(1); if (@js($partIds).includes(id)) this.part = id } }" x-init="sync()" @hashchange.window="sync()" @endif>
            @if($parts)
                <div class="pt-switch" role="group" aria-label="Which joint would you like to read about?">
                    <span class="pt-label">Which joint hurts?</span>
                    @foreach($parts as $k => $name)
                        <button type="button" id="{{ $partIds[$k] }}" aria-pressed="{{ $k ? 'false' : 'true' }}" :aria-pressed="(part === @js($partIds[$k])).toString()" @click="part = @js($partIds[$k])">{{ $name }}</button>
                    @endforeach
                </div>
            @endif
            @if($p->ur_summary)
                <div class="ur-box" lang="ur" dir="rtl"><h2 class="ur-box-h">مختصراً: {{ $p->urdu_title }}</h2><p>{{ $p->ur_summary }}</p></div>
            @endif

            @if($p->who)
                <div class="t-section" id="who">
                    <span class="eyebrow">Is this for you?</span>
                    <h2>{{ $sections['who'] }}</h2>
                    @foreach(Text::parts($p->who) as $name => $rows)
                        @include('treatments._part-open')
                        <ul class="check-list">@foreach($rows as $w)<li>{{ Icon::svg('check') }}<span>{{ $w }}</span></li>@endforeach</ul>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($p->options)
                <div class="t-section" id="options">
                    <span class="eyebrow">Your options</span>
                    <h2>{{ $sections['options'] }}</h2>
                    <p class="lead">Every patient is different. Dr. Zohaib will explain which options suit your condition, age and lifestyle, starting with the least invasive.</p>
                    @foreach(Text::parts($p->options) as $name => $rows)
                        @include('treatments._part-open')
                        <div class="options">
                            @foreach($rows as $i => $o)
                                <div class="option" @if($name === '') id="{{ \Illuminate\Support\Str::slug($o['title']) }}" @endif><b>{{ sprintf('%02d', $i + 1) }}</b><div><h3>{{ $o['title'] }}</h3><p>{{ $o['text'] }}</p></div></div>
                            @endforeach
                        </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($p->steps)
                <div class="t-section" id="process">
                    <span class="eyebrow">What to expect</span>
                    <h2>{{ $sections['process'] }}</h2>
                    @foreach(Text::parts($p->steps) as $name => $rows)
                        @include('treatments._part-open')
                        <div class="timeline">@foreach($rows as $s)<div class="tl-item"><h3>{{ $s['title'] }}</h3><p>{{ $s['text'] }}</p></div>@endforeach</div>
                        </div>
                    @endforeach
                    <div class="note">{{ Icon::svg('heart') }}<div>Recovery times are a general guide and vary from person to person. You'll receive a personal recovery plan at your consultation.</div></div>
                </div>
            @endif

            @if($p->risks)
                <div class="t-section" id="risks">
                    <span class="eyebrow">Being informed</span>
                    <h2>{{ $sections['risks'] }}</h2>
                    <ul class="check-list">@foreach($p->risks as $r)<li>{{ Icon::svg('shield') }}<span>{{ $r }}</span></li>@endforeach</ul>
                </div>
            @endif

            @if($p->body)
                <div class="t-section prose" id="more">
                    {!! \Illuminate\Support\Str::markdown($p->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
                </div>
            @endif

            @if($p->faqs->isNotEmpty())
                <div class="t-section" id="faqs">
                    <span class="eyebrow">Questions</span>
                    <h2>{{ $sections['faqs'] }}</h2>
                    <x-faq-list :faqs="$p->faqs" />
                </div>
            @endif

            @if($p->posts->isNotEmpty())
                <div class="t-section" id="reading">
                    <span class="eyebrow">Further reading</span>
                    <h2>Articles about {{ \Illuminate\Support\Str::lower($p->title) }}</h2>
                    <ul class="related-links">
                        @foreach($p->posts as $post)<li><a href="{{ $post->url() }}">{{ $post->title }}</a></li>@endforeach
                    </ul>
                </div>
            @endif
        </article>

        <aside class="t-side" aria-label="On this page and related treatments">
            <div class="card t-side-cta">
                <h2 class="t-side-h">Speak to Dr. Zohaib</h2>
                <p>Get a clear, honest opinion on whether surgery is right for you.</p>
                <a class="btn btn-primary" href="{{ url('/') }}#callback">Request a callback</a>
                @if($wa)<a class="btn btn-ghost-light" href="{{ $wa }}" target="_blank" rel="noopener">{{ Icon::svg('whatsapp') }} WhatsApp</a>@endif
            </div>
            @if(count($sections) > 1)
                <nav class="card t-toc" aria-label="On this page">
                    <p class="drop-title">On this page</p>
                    @foreach($sections as $id => $label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach
                </nav>
            @endif
            <nav class="card t-toc" aria-label="Related treatments">
                <p class="drop-title">{{ $category->title }}</p>
                <a href="{{ $category->url() }}">Overview: {{ $category->title }}</a>
                @foreach($related as $r)<a href="{{ $r->url() }}">{{ $r->title }}</a>@endforeach
            </nav>
        </aside>
    </div>
</section>

@if($testimonials->isNotEmpty())
    <section class="section bg-sand">
        <div class="wrap">
            <div class="section-head center reveal"><span class="eyebrow">Patient experiences</span><h2>In their <em>own words</em></h2></div>
            <x-testimonials :testimonials="$testimonials" />
        </div>
    </section>
@endif

@include('partials.read-next', ['skip' => 'treatments'])
@endsection
