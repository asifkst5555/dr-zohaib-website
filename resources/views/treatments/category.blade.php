@extends('layouts.app')
@php use App\Support\Icon; @endphp

@section('content')
<x-page-hero large :h1="$category->heading()" :eyebrow="$category->kicker" :urdu="$category->urdu_title" :lead="$category->intro ?: $category->summary"
             :image="$category->image_path" :image-alt="$category->image_alt ?: $category->title">
    <div class="hero-actions" style="margin:0">
        <a class="btn btn-primary" href="{{ url('/') }}#callback">{{ Icon::svg('calendar') }} Book a consultation</a>
    </div>
</x-page-hero>

@if($category->treatment_groups)
    @include('treatments._groups')
@endif

@if($category->treatment_groups && ! $category->ur_summary && ! $category->who && ! $category->options && ! $category->steps && $category->faqs->isEmpty())
<section class="section">
    <div class="wrap">
        <div class="decide-second tg-help reveal">
            <span class="ico-circle">{{ Icon::svg('chat') }}</span>
            <p><strong>Not sure which one you need?</strong> You don't have to know. Tell us what hurts, and Dr. Zohaib's assistant will guide you.</p>
            <a class="btn btn-primary" href="{{ url('/') }}#callback">Request a callback {{ Icon::svg('arrow') }}</a>
        </div>
        @if($others->isNotEmpty())
            <nav class="tg-others" aria-label="Other treatment areas">
                <span>Other treatment areas:</span>
                @foreach($others as $o)<a class="link-arrow" href="{{ $o->url() }}">{{ $o->title }} {{ Icon::svg('arrow') }}</a>@endforeach
            </nav>
        @endif
    </div>
</section>
@else
<section class="section">
    <div class="wrap t-layout">
        <article>
            @if($category->ur_summary)
                <div class="ur-box" lang="ur" dir="rtl"><h2 class="ur-box-h">مختصراً: {{ $category->urdu_title }}</h2><p>{{ $category->ur_summary }}</p></div>
            @endif

            @if(! $category->treatment_groups && $category->publishedProcedures->isNotEmpty())
                <div class="t-section" id="procedures">
                    <span class="eyebrow">Treatments in this area</span>
                    <h2>{{ $category->title }}: <em>treatments</em></h2>
                    <div class="options">
                        @foreach($category->publishedProcedures as $proc)
                            <a class="option option-link" href="{{ $proc->url() }}">
                                <b aria-hidden="true">{{ Icon::svg($proc->icon) }}</b>
                                <div><h3>{{ $proc->title }}</h3><p>{{ $proc->kicker }}</p><span class="link-arrow">Read about {{ \Illuminate\Support\Str::lower($proc->title) }} {{ Icon::svg('arrow') }}</span></div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($category->who)
                <div class="t-section" id="who">
                    <span class="eyebrow">Is this for you?</span>
                    <h2>{{ $category->who_heading ?: 'When should you get checked?' }}</h2>
                    <ul class="check-list">@foreach($category->who as $w)<li>{{ Icon::svg('check') }}<span>{{ $w }}</span></li>@endforeach</ul>
                </div>
            @endif

            @if($category->options)
                <div class="t-section" id="options">
                    <span class="eyebrow">Your options</span>
                    <h2>How these problems are treated</h2>
                    <div class="options">
                        @foreach($category->options as $i => $o)
                            <div class="option"><b>{{ sprintf('%02d', $i + 1) }}</b><div><h3>{{ $o['title'] }}</h3><p>{{ $o['text'] }}</p></div></div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($category->steps)
                <div class="t-section" id="process">
                    <span class="eyebrow">What to expect</span>
                    <h2>From assessment to recovery</h2>
                    <div class="timeline">@foreach($category->steps as $s)<div class="tl-item"><h3>{{ $s['title'] }}</h3><p>{{ $s['text'] }}</p></div>@endforeach</div>
                </div>
            @endif

            @if($category->faqs->isNotEmpty())
                <div class="t-section" id="faqs">
                    <span class="eyebrow">Questions</span>
                    <h2>Frequently asked questions</h2>
                    <x-faq-list :faqs="$category->faqs" />
                </div>
            @endif
        </article>

        <aside class="t-side" aria-label="Get in touch">
            <div class="card t-side-cta">
                <h2 class="t-side-h">Speak to Dr. Zohaib</h2>
                <p>Get a clear, honest opinion about your bone or joint problem. Your first call is free.</p>
                <a class="btn btn-primary" href="{{ url('/') }}#callback">Request a callback</a>
            </div>
            @if($others->isNotEmpty())
                <nav class="card t-toc" aria-label="Other treatment areas">
                    <p class="drop-title">Other treatment areas</p>
                    @foreach($others as $o)<a href="{{ $o->url() }}">{{ $o->title }}</a>@endforeach
                </nav>
            @endif
        </aside>
    </div>
</section>
@endif

@include('partials.read-next', ['skip' => 'treatments'])
@endsection
