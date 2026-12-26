@extends('layouts.app')
@php
    use App\Support\Icon;
    use App\Support\Text;
    $credentials = Text::rows($site['credentials'] ?? '');
    $specialties = Text::lines($site['specialties'] ?? '');    // Admin → Settings → Areas of specialization
    $memberships = Text::rows($site['memberships'] ?? '');     // Admin → Settings → Professional affiliations
    $message = $page->block('message');   // Dr. Zohaib's personal message, in his own words (admin → Pages → About)
@endphp

@section('content')
<x-page-hero :h1="$page->heading()" :image="$page->image_path ?: '/images/dr/about-hero.webp'" portrait
             :image-alt="$page->image_alt ?: ($site['doctor_name'] ?? 'Dr. Zohaib Nadeem Sial').' at The Knee Meeting, an orthopedic conference'">
    <p class="about-role">Founder, ZNS Orthopedics</p>
    <p class="about-mission">{{ $page->intro }}</p>
    <figure class="belief">
        <figcaption>He believes</figcaption>
        <blockquote>&ldquo;Every patient deserves attention, respect and care first. Treatment is the second step.&rdquo;</blockquote>
    </figure>
    <p class="as-featured">{{ Icon::svg('file') }}<span>As featured in <a href="https://thepakistanstories.com.pk/dr-zohaib-nadeem-sial-bringing-international-standards-of-advanced-joint-replacement-sports-surgery-to-shifa-international-hospital-faisalabad-founder-zns-orthopedics/" target="_blank" rel="noopener">The Pakistan Stories<span class="sr-only"> (opens in a new tab)</span></a></span></p>
</x-page-hero>

{{-- Who he is: opening paragraph, then text left / photo right at equal height, then closing paragraph.
     Trainings and certifications are highlighted in red (.hl), roles in blue (.hl-ink). --}}
<section class="section">
    <div class="wrap">
        <div class="who-intro prose reveal">
            <span class="eyebrow">Who he is</span>
            <h2>A surgeon with international training <em>in Advanced Joint Replacement</em></h2>
            <p class="who-lead">Dr. Zohaib Nadeem Sial is an internationally trained orthopedic surgeon, highly regarded for his expertise in hip, knee and shoulder replacement, complex revision surgery and sports surgery. Today he heads the <strong class="hl-ink">Orthopedic Department at Shifa International Hospital, Faisalabad</strong>, a JCI-accredited institution.</p>
        </div>
        <div class="who-grid">
            <div class="who-text prose reveal">
                <p>Building on his <strong class="hl">FCPS in Trauma &amp; Orthopedic Surgery</strong>, he completed a <strong class="hl">fellowship in hip and knee replacement</strong> at Shifa International Hospital, Islamabad.</p>
                <p>He then moved to Hamburg, Germany, for a <strong class="hl">fellowship in revision joint replacement</strong> at the renowned Helios ENDO-Klinik and a second <strong class="hl">fellowship in sports medicine, arthroscopy and soft tissue reconstruction</strong>. <strong class="hl">AO Trauma training</strong> in Switzerland rounded out his skills in advanced fracture care.</p>
                <p>He saves the natural joint whenever possible, with <strong class="hl">partial knee replacement</strong>, <strong class="hl">PRP</strong> and joint injections. He was also the first surgeon to introduce <strong class="hl">robotic-assisted joint replacement</strong> in the region, at Shifa International Hospital, Faisalabad.</p>
            </div>
            <figure class="who-figure reveal">
                <img src="{{ asset('images/dr/clinic-consultation.webp') }}" alt="Dr. Zohaib talking with a patient at his desk, with hip X-rays on the screen behind him" width="720" height="950" loading="lazy" decoding="async">
                <figcaption>In consultation at his clinic</figcaption>
            </figure>
        </div>
        <p class="who-close reveal">Above all, he is known for his empathy. Patients and their families value his warmth and patience as much as his surgical skill, and he has brought international standards of care home to Faisalabad.</p>
    </div>
</section>

{{-- Beyond the operating room: from The Pakistan Stories profile, 14 December 2026 --}}
<section class="section bg-white">
    <div class="wrap">
        <div class="section-head section-head--wide center reveal">
            <span class="eyebrow">His wider work</span>
            <h2 class="one-line">International-standard medical care, <em>now in Pakistan</em></h2>
        </div>
        <div class="grid-3">
            <div class="card reveal"><h3>{{ Icon::svg('plane') }} Patients from abroad</h3><p>People travel from the United Kingdom, Europe and the Middle East to have a hip or knee replaced by Dr. Zohaib, then return home after treatment. Their trust is helping put Faisalabad on the map for specialist orthopedic care.</p></div>
            <div class="card reveal"><h3>{{ Icon::svg('mic') }} Teaching other surgeons</h3><p>As a national faculty member and international conference presenter, he shares what he has learned with fellow surgeons and keeps pace with new developments in joint replacement.</p></div>
            <div class="card reveal"><h3>{{ Icon::svg('heart') }} Why he founded ZNS</h3><p>ZNS Orthopedics is built around one aim: restoring movement, so people can get back to the everyday things they love with greater confidence.</p></div>
        </div>
    </div>
</section>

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

@include('partials.about-journey')
@include('partials.about-expertise')

@if(!empty($site['intro_video_url']))
    <section class="section"><div class="wrap" style="max-width:860px"><x-intro-video /></div></section>
@endif

<section class="section" id="training">
    <div class="wrap">
        <div class="section-head section-head--wide center reveal">
            <span class="eyebrow">Training &amp; conferences</span>
            <h2 class="one-line">Teaching and learning, <em>from Karachi to Kyoto</em></h2>
            <p class="lead">Dr. Zohaib attends and presents at national and international orthopedic meetings, and brings what he learns back to his patients in Faisalabad.</p>
        </div>
        @php
            $gallery = [
                ['knee-meeting-podium', 'Speaking at The Knee Meeting 2026, Lahore'],
                ['sicot-delegate', 'At an international orthopedic congress, 2026'],
                ['conf-presenting', 'Presenting his research on knee replacement at the 1st International Pak Arthroplasty Conference, Karachi, December 2023'],
                ['knee-meeting-team', 'With fellow surgeons at The Knee Meeting 2026, Lahore'],
                ['conf-sportscon', 'Speaking at the 3rd International Pak Sportscon, 2024'],
                ['knee-meeting-stage', 'On stage at The Knee Meeting 2026'],
                ['conf-seniors', 'With senior orthopedic surgeons at the 1st International Pak Arthroplasty Conference'],
                ['conf-certificate', '6th International Foot & Ankle Week, Ghurki Trust Teaching Hospital, Lahore, 2024'],
                ['or-team', 'With his surgical team in the operating room'],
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
        <div class="section-head section-head--wide center reveal"><span class="eyebrow">How he practices</span><h2 class="one-line">Honest advice first, <em>surgery only when it helps</em></h2></div>
        <div class="grid-3">
            <div class="card reveal"><span class="ico-circle" style="background:var(--copper-soft);color:var(--copper);margin-bottom:16px">{{ Icon::svg('heart') }}</span><h3>Treatment without surgery first</h3><p>Surgery is recommended when it offers a clear benefit over medicines, physiotherapy or injections.</p></div>
            <div class="card reveal"><span class="ico-circle" style="background:var(--copper-soft);color:var(--copper);margin-bottom:16px">{{ Icon::svg('chat') }}</span><h3>Honest conversations</h3><p>Realistic expectations about results, risks, recovery and cost, before any decision is made.</p></div>
            <div class="card reveal"><span class="ico-circle" style="background:var(--copper-soft);color:var(--copper);margin-bottom:16px">{{ Icon::svg('users') }}</span><h3>Families welcome</h3><p>Many decisions are made together. Bring a family member to your consultation if you wish.</p></div>
        </div>
        <p class="about-tagline reveal">Advanced expertise. Personalized care. Restoring mobility. <em>Transforming lives.</em></p>
        <p style="text-align:center;margin-top:24px"><a class="btn btn-primary" href="{{ url('/') }}#callback">{{ Icon::svg('phone') }} Request a free first call</a></p>
    </div>
</section>

@include('partials.read-next', ['skip' => 'about'])
@endsection
