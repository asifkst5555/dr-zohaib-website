@extends('layouts.app')
@php use App\Support\Icon; @endphp

@section('content')
<section class="page-hero">
    <div class="wrap">
        <x-breadcrumbs :items="$seo->breadcrumbs" />
        @if($post->category)<span class="eyebrow">{{ $post->category }}</span>@endif
        <h1 style="font-size:clamp(2rem,4vw,3.2rem)">{{ $post->title }}</h1>
        <p class="post-meta" style="font-size:15.5px">
            By {{ $post->author_name }}
            @if($post->published_at) · <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>@endif
            · {{ $post->readingMinutes() }} min read
            @if($post->updated_at && $post->published_at && $post->updated_at->gt($post->published_at->copy()->addDay()))
                · Updated <time datetime="{{ $post->updated_at->toDateString() }}">{{ $post->updated_at->format('j F Y') }}</time>
            @endif
        </p>
    </div>
</section>

<section class="section">
    <div class="wrap t-layout">
        <article class="prose">
            @if($post->image_path)
                <img src="{{ \App\Support\Seo::imageUrl($post->image_path) }}" alt="{{ $post->image_alt ?: '' }}" width="900" height="560" fetchpriority="high">
            @endif
            {{ $post->bodyHtml() }}

            <div class="author">
                <span class="brand-mark" aria-hidden="true">Z</span>
                <div>
                    <strong>Written by {{ $post->author_name }}</strong>
                    <span>{{ $site['doctor_title'] ?? '' }} · {{ $locations->first()?->name }}, Faisalabad</span>
                    @if($post->medically_reviewed_at)<span>Medically reviewed on <time datetime="{{ $post->medically_reviewed_at->toDateString() }}">{{ $post->medically_reviewed_at->format('j F Y') }}</time></span>@endif
                </div>
            </div>
            <p style="font-size:15px;color:var(--muted);margin-top:20px">This article is general information and does not replace a personal consultation.</p>
        </article>

        <aside class="t-side" aria-label="Related information">
            <div class="card t-side-cta">
                <h2 class="t-side-h">Have a question about your joints?</h2>
                <p>Your first call is free. Dr. Zohaib's assistant will guide you on the next step.</p>
                <a class="btn btn-primary" href="{{ url('/') }}#callback">Request a callback</a>
            </div>
            @if($post->procedures->isNotEmpty())
                <nav class="card t-toc" aria-label="Related treatments">
                    <p class="drop-title">Related treatments</p>
                    @foreach($post->procedures as $proc)<a href="{{ $proc->url() }}">{{ $proc->title }}</a>@endforeach
                </nav>
            @endif
        </aside>
    </div>
</section>

@if($more->isNotEmpty())
    <section class="section bg-sand">
        <div class="wrap">
            <div class="section-head reveal"><span class="eyebrow">Keep reading</span><h2>More from the <em>blog</em></h2></div>
            <div class="post-grid">@foreach($more as $m) @include('blog._card', ['post' => $m]) @endforeach</div>
        </div>
    </section>
@endif
@endsection
