@extends('layouts.app')
@php use App\Support\Icon; @endphp

@section('content')
{{-- Hero: full-width heading, then photo left / text right --}}
<section class="page-hero intl-hero">
    <div class="wrap">
        <x-breadcrumbs :items="$seo->breadcrumbs" />
        <x-ur text="بیرونِ ملک مقیم پاکستانیوں کے لیے" />
        <span class="eyebrow">For overseas Pakistanis</span>
        <h1 style="max-width:none">{{ \App\Support\Text::emphasize($page->heading(), 'from abroad?') }}</h1>
        <div class="intl-hero-grid">
            <img class="intl-hero-img" src="{{ \App\Support\Seo::imageUrl($page->image_path ?: '/images/international-hero.webp') }}"
                 @unless($page->image_path) srcset="{{ asset('images/international-hero-800.webp') }} 800w, {{ asset('images/international-hero.webp') }} 1672w" sizes="(max-width: 900px) 100vw, 640px" @endunless
                 alt="{{ $page->image_alt ?: 'A family at home abroad on a video consultation with an orthopedic surgeon, beside an older relative resting in bed' }}" width="1672" height="941" fetchpriority="high" decoding="async">
            <div class="intl-hero-copy">
                @foreach(\App\Support\Text::lines($page->intro) as $para)
                    <p @class(['lead' => $loop->first])>{{ $para }}</p>
                @endforeach
                <div class="hero-actions">
                    <a class="btn btn-primary" href="{{ url('/') }}#callback">{{ Icon::svg('calendar') }} Book a consultation</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="wrap">
        <div class="section-head center reveal">
            <span class="eyebrow">Why patients come home</span>
            <h2>Why choose Pakistan <em>for your surgery?</em></h2>
            <p class="lead">Patients travel to Dr. Zohaib from the United Kingdom, Europe and the Middle East for hip and knee replacement, then return home after their treatment. Here is why they choose Faisalabad.</p>
        </div>
        <div class="grid-3">
            <div class="card reveal"><h3>{{ Icon::svg('clock') }} See a specialist without waiting</h3><p>Abroad, it can take months to see a specialist and months more to get a date for surgery, while the pain keeps getting worse. Here you can book an appointment with Dr. Zohaib directly, with no referral needed. If you need surgery, it can be planned around your travel dates.</p></div>
            <div class="card reveal"><h3>{{ Icon::svg('shield') }} International standard, lower cost</h3><p>Private joint replacement abroad is expensive, and insurance doesn't always cover it. At Shifa International Hospital, you receive care to an international standard, and the overall cost, including your hospital stay and physiotherapy, is usually much lower.</p></div>
            <div class="card reveal"><h3>{{ Icon::svg('heart') }} Family by your side</h3><p>Instead of facing surgery alone in a foreign hospital, you recover surrounded by the people who love you, with family visiting every day and the comfort of home-cooked food.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="section-head center reveal"><span class="eyebrow">Planning from abroad</span><h2>What you can arrange <em>before you travel</em></h2></div>
        <div class="grid-3">
            <div class="card reveal"><h3>{{ Icon::svg('file') }} Share your reports</h3><p>Send recent X-rays, scans and a list of your medicines, so the first conversation is based on your actual condition.</p></div>
            <div class="card reveal"><h3>{{ Icon::svg('video') }} Consultation by call</h3><p>Discuss your case with Dr. Zohaib by phone or video before you book flights. Your first call is free.</p></div>
            <div class="card reveal"><h3>{{ Icon::svg('users') }} Family in Pakistan</h3><p>Relatives in Pakistan can attend with your reports while you join by call, which helps when you are arranging care for a parent.</p></div>
        </div>
    </div>
</section>

<section class="section bg-ink on-dark">
    <div class="wrap">
        <div class="section-head center reveal"><span class="eyebrow">Step by step</span><h2>How your treatment is <em>planned</em></h2></div>
        <ol class="journey">
            @foreach([
                ['Send your reports', 'X-rays, MRI and medical history via the callback form or WhatsApp.'],
                ['Consultation call', 'Dr. Zohaib explains his opinion and your options.'],
                ['Plan & estimate', 'A treatment plan, an estimate of costs and suggested travel dates.'],
                ['Treatment in Faisalabad', 'Hospital stay, physiotherapy and a review before you fly.'],
                ['Recovery at home', 'Follow-up arranged with you, including by video where suitable.'],
            ] as $i => $s)
                <li class="journey-step reveal"><span class="num" aria-hidden="true">{{ $i + 1 }}</span><div><h3>{{ $s[0] }}</h3><p>{{ $s[1] }}</p></div></li>
            @endforeach
        </ol>
    </div>
</section>

<section class="section">
    <div class="wrap two-col" style="align-items:start">
        <div class="reveal">
            <span class="eyebrow">Planning your trip</span>
            <h2>How long should you <em>stay?</em></h2>
            <p class="lead">A general guide to help you plan leave and flights. Your own plan is confirmed after your consultation.</p>
            <div class="note" style="margin-top:24px">{{ Icon::svg('plane') }}<div><strong>Flying after surgery:</strong> you'll receive guidance on reducing the risk of blood clots during the journey home.</div></div>
        </div>
        <div class="table-wrap reveal">
            <table class="table">
                <caption class="sr-only">Typical hospital stay and recommended time in Pakistan by procedure</caption>
                <thead><tr><th scope="col">Procedure</th><th scope="col">Typical hospital stay</th><th scope="col">Suggested time in Pakistan</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Knee replacement</th><td>3–4 days</td><td>About 3 weeks</td></tr>
                    <tr><th scope="row">Hip replacement</th><td>3–4 days</td><td>About 3 weeks</td></tr>
                    <tr><th scope="row">Revision replacement</th><td>4–7 days</td><td>4–5 weeks</td></tr>
                    <tr><th scope="row">Arthroscopy / ACL</th><td>0–1 day</td><td>10–14 days</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section bg-sand">
    <div class="wrap two-col" style="align-items:start">
        <div class="reveal">
            <span class="eyebrow">Costs</span>
            <h2>What affects <em>the cost?</em></h2>
            <p class="lead">Every estimate is personal. These are the main factors to ask about before you travel.</p>
        </div>
        <ul class="check-list reveal">
            <li>{{ Icon::svg('check') }}<span>Hospital and room category</span></li>
            <li>{{ Icon::svg('check') }}<span>Implant type</span></li>
            <li>{{ Icon::svg('check') }}<span>One joint or both</span></li>
            <li>{{ Icon::svg('check') }}<span>First-time or revision surgery</span></li>
            <li>{{ Icon::svg('check') }}<span>Length of hospital stay and physiotherapy</span></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="wrap two-col" style="align-items:start">
        <div class="reveal">
            <span class="eyebrow">Get started</span>
            <h2>Talk to us <em>before you book</em></h2>
            <p class="lead">Request a consultation call and Dr. Zohaib's assistant will arrange a time that works across time zones.</p>
        </div>
        <x-callback-card />
    </div>
</section>

@include('partials.read-next', ['skip' => 'international'])
@endsection
