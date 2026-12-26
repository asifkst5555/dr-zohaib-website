@extends('layouts.app')
@php use App\Support\Icon; @endphp

@section('content')
<x-page-hero :h1="$page->heading()" em="Let's talk about your care." eyebrow="Specialties & treatments" urdu="علاج کے شعبے" :lead="$page->intro" bg-image="/images/hero-consultation.webp" center>
    <div class="hero-actions" style="margin-top:28px"><a class="btn btn-primary" href="{{ url('/') }}#callback">{{ Icon::svg('calendar') }} Book a consultation</a></div>
</x-page-hero>

<section class="section">
    <div class="wrap">
        <div class="section-head section-head--wide center reveal">
            <h2 class="one-line">Find the right treatment for your <em>bones and joints</em></h2>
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
