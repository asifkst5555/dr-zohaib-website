@extends('layouts.app')
@php use App\Support\Icon; @endphp

@section('content')
<x-page-hero :h1="$page->heading()" em="Let's talk about your care." eyebrow="Specialties & treatments" urdu="علاج کے شعبے" :lead="$page->intro">
    <div class="hero-actions" style="margin-top:28px"><a class="btn btn-primary" href="{{ url('/') }}#callback">Request a consultation {{ Icon::svg('arrow') }}</a></div>
</x-page-hero>

<section class="section">
    <div class="wrap">
        <div class="section-head reveal">
            <span class="eyebrow">Explore by treatment area</span>
            <h2>Three areas of <em>care</em></h2>
        </div>
        <div class="cat-grid">
            @foreach($categories as $cat)
                @include('treatments._category-card', ['cat' => $cat])
            @endforeach
        </div>
    </div>
</section>

<section class="section-sm bg-white">
    <div class="wrap">
        <div class="note reveal">{{ Icon::svg('stethoscope') }}<div><strong>Not sure which treatment applies to you?</strong> That's exactly what a consultation is for. <a href="{{ url('/') }}#callback">Request a free first call</a> and Dr. Zohaib's assistant will guide you.</div></div>
    </div>
</section>
@endsection
