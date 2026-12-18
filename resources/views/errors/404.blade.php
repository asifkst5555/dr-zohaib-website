@php
    $seo = app(\App\Support\Seo::class);
    $seo->title = 'Page not found | '.\App\Support\Seo::SITE_NAME;
    $seo->description = null;
    $seo->noindex();
    $seo->breadcrumbs = [];
    $seo->schema = [];
@endphp
@extends('layouts.app')

@section('content')
<section class="error-page">
    <div class="wrap">
        <p class="code" aria-hidden="true">404</p>
        <h1>We couldn't find that page</h1>
        <p class="lead" style="margin:0 auto 28px">The page may have moved, or the address may be mistyped. These links may help:</p>
        <div class="hero-actions" style="justify-content:center">
            <a class="btn btn-primary" href="{{ url('/') }}">Go to the homepage</a>
            <a class="btn btn-outline" href="{{ route('treatments.index') }}">Browse treatments</a>
            <a class="btn btn-outline" href="{{ url('/') }}#callback">Request a callback</a>
        </div>
    </div>
</section>
@endsection
