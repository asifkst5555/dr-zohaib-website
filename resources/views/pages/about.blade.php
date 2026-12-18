@extends('layouts.app')
@php
    use App\Support\Icon;
    use App\Support\Text;
    $credentials = Text::rows($site['credentials'] ?? '');
    $message = $page->block('message');   // Dr. Zohaib's personal message, in his own words (admin → Pages → About)
@endphp

@section('content')
<x-page-hero :h1="$page->heading()" em="A doctor's care." eyebrow="About Dr. Zohaib" urdu="ڈاکٹر زوہیب کے بارے میں" :lead="$page->intro"
             :image="$page->image_path ?: '/images/dr/about-hero.webp'" portrait
             :image-alt="$page->image_alt ?: ($site['doctor_name'] ?? 'Dr. Zohaib Nadeem Sial').' at The Knee Meeting, an orthopedic conference'" />

@if($message)
    <section class="section">
        <div class="wrap two-col" style="align-items:start">
            <div class="reveal"><span class="eyebrow">A personal message</span><h2>In his <em>own words</em></h2></div>
            <div class="prose reveal">
                @foreach(Text::lines($message) as $para)<p>{{ $para }}</p>@endforeach
                <p style="font-family:var(--serif);font-style:italic;font-size:1.3rem;color:var(--ink)">{{ $site['doctor_name'] ?? '' }}</p>
            </div>
        </div>
    </section>
@endif

<section class="section bg-sand">
    <div class="wrap two-col" style="align-items:start">
        <div class="reveal">
            <span class="eyebrow">Training &amp; credentials</span>
            <h2>Qualifications you can <em>verify</em></h2>
            <p class="lead">{{ $site['doctor_name'] ?? '' }} is {{ \Illuminate\Support\Str::lower($site['doctor_title'] ?? 'an orthopedic surgeon') }} at {{ $locations->first()?->name ?? 'Shifa International Hospital' }}, Faisalabad.</p>
            @if($credentials)
                <ul class="cred-list">
                    @foreach($credentials as $c)
                        <li>{{ Icon::svg('award') }}<div><strong>{{ $c[0] }}</strong>@if(!empty($c[1]))<span>{{ $c[1] }}</span>@endif</div></li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="reveal" style="display:grid;gap:16px">
            <div class="card">
                <h3>{{ Icon::svg('award') }} Areas of special interest</h3>
                <ul class="check-list" style="margin-top:14px">
                    @foreach($navCategories as $cat)
                        <li>{{ Icon::svg('check') }}<a href="{{ $cat->url() }}">{{ $cat->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            <x-intro-video />
        </div>
    </div>
</section>

<section class="section" id="training">
    <div class="wrap">
        <div class="section-head center reveal">
            <span class="eyebrow">Training &amp; conferences</span>
            <h2>Always learning, always <em>sharing</em></h2>
            <p class="lead">Dr. Zohaib attends and presents at national and international orthopedic meetings, and brings what he learns back to his patients in Faisalabad.</p>
        </div>
        @php
            $gallery = [
                ['conf-presenting', 'Presenting his research on knee replacement at the 1st International Pak Arthroplasty Conference, Karachi, December 2023'],
                ['conf-podium', 'At the podium, 1st International Pak Arthroplasty Conference, Karachi'],
                ['conf-sportscon', 'Speaking at the 3rd International Pak Sportscon, 2024'],
                ['conf-seniors', 'With senior orthopedic surgeons at the 1st International Pak Arthroplasty Conference'],
                ['conf-group', 'With fellow surgeons at the 1st International Pak Arthroplasty Conference, Karachi'],
                ['conf-certificate', '6th International Foot & Ankle Week, Ghurki Trust Teaching Hospital, Lahore, 2024'],
                ['or-team', 'With his surgical team in the operating room'],
                ['operating', 'Operating'],
                ['convocation', 'At his convocation'],
            ];
        @endphp
        <div class="photo-grid">
            @foreach($gallery as [$file, $caption])
                <figure class="photo-tile reveal">
                    <img src="{{ asset('images/dr/'.$file.'.webp') }}" alt="{{ $caption }}" width="1200" height="900" loading="lazy" decoding="async">
                    <figcaption>{{ $caption }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

<section class="section bg-sand">
    <div class="wrap">
        <div class="section-head center reveal"><span class="eyebrow">How he practices</span><h2>Principles that guide <em>every decision</em></h2></div>
        <div class="grid-3">
            <div class="card reveal"><span class="ico-circle" style="background:var(--copper-soft);color:var(--copper);margin-bottom:16px">{{ Icon::svg('heart') }}</span><h3>Treatment without surgery first</h3><p>Surgery is recommended when it offers a clear benefit over medicines, physiotherapy or injections.</p></div>
            <div class="card reveal"><span class="ico-circle" style="background:var(--copper-soft);color:var(--copper);margin-bottom:16px">{{ Icon::svg('chat') }}</span><h3>Honest conversations</h3><p>Realistic expectations about results, risks, recovery and cost, before any decision is made.</p></div>
            <div class="card reveal"><span class="ico-circle" style="background:var(--copper-soft);color:var(--copper);margin-bottom:16px">{{ Icon::svg('users') }}</span><h3>Families welcome</h3><p>Many decisions are made together. Bring a family member to your consultation if you wish.</p></div>
        </div>
        <p style="text-align:center;margin-top:40px"><a class="btn btn-primary" href="{{ url('/') }}#callback">{{ Icon::svg('phone') }} Request a free first call</a></p>
    </div>
</section>
@endsection
