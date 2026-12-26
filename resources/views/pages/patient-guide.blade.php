@extends('layouts.app')
@php use App\Support\Icon; @endphp

@section('content')
<x-page-hero :h1="$page->heading()" em="every step of the way" eyebrow="Patient guide" urdu="مریضوں کے لیے رہنمائی" :lead="$page->intro" portrait
             :image="$page->image_path ?: '/images/dr/clinic-sign-portrait.webp'"
             :image-alt="$page->image_alt ?: 'Dr. Zohaib Nadeem Sial at the ZNS Orthopedics clinic'" />

<section class="section">
    <div class="wrap">
        <div class="section-head reveal"><span class="eyebrow">Preparing &amp; recovering</span><h2>Your treatment, <em>step by step</em></h2></div>
        <div class="grid-3">
            <div class="card reveal"><h3>Before your consultation</h3><ul class="check-list" style="margin-top:14px">
                <li>{{ Icon::svg('check') }}<span>Bring X-rays, MRI or CT scans and previous reports</span></li>
                <li>{{ Icon::svg('check') }}<span>Bring operation notes if you've had surgery before</span></li>
                <li>{{ Icon::svg('check') }}<span>Bring a list of your medicines</span></li>
                <li>{{ Icon::svg('check') }}<span>Note your questions, and bring a family member if you wish</span></li></ul></div>
            <div class="card reveal"><h3>Preparing for surgery</h3><ul class="check-list" style="margin-top:14px">
                <li>{{ Icon::svg('check') }}<span>Follow advice on blood sugar and blood pressure</span></li>
                <li>{{ Icon::svg('check') }}<span>Prepare a chair-height seat and clear walkways at home</span></li>
                <li>{{ Icon::svg('check') }}<span>Arrange for someone to help in the first weeks</span></li></ul></div>
            <div class="card reveal"><h3>Recovering at home</h3><ul class="check-list" style="margin-top:14px">
                <li>{{ Icon::svg('check') }}<span>Keep up the exercises your physiotherapist gives you</span></li>
                <li>{{ Icon::svg('check') }}<span>Ask about stairs, bathroom use and praying in the early weeks</span></li>
                <li>{{ Icon::svg('check') }}<span>Contact the team about fever, wound redness or calf pain</span></li></ul></div>
        </div>
    </div>
</section>

<section class="section bg-sand">
    <div class="wrap">
        <div class="section-head center reveal"><x-ur text="مریضوں کے تجربات" /><span class="eyebrow">Patient experiences</span><h2>In their <em>own words</em></h2>
            <p class="lead">Every patient's journey is different. Experiences are shared with permission.</p></div>
        <x-testimonials :testimonials="$testimonials" />
    </div>
</section>

@if($faqs->isNotEmpty())
    <section class="section bg-white">
        <div class="wrap faq-wrap">
            <div class="reveal">
                <x-ur text="آپ کے سوالات، ہمارے جوابات" />
                <span class="eyebrow">Patient FAQs</span>
                <h2>Your questions, <em>answered</em></h2>
                <a class="btn btn-dark" href="{{ url('/') }}#callback">{{ Icon::svg('phone') }} Ask us directly</a>
            </div>
            <div class="reveal"><x-faq-list :faqs="$faqs" /></div>
        </div>
    </section>
@endif

@include('partials.read-next', ['skip' => 'patient-guide'])
@endsection
