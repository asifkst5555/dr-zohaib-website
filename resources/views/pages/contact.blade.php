@extends('layouts.app')
@php
    use App\Support\Icon;
    use App\Support\Text;
    $wa = Text::whatsappUrl($site['whatsapp'] ?? null, 'Assalam o Alaikum, I would like to book a consultation with Dr. Zohaib.');
    $waUr = Text::whatsappUrl($site['whatsapp'] ?? null, 'السلام علیکم، مجھے ڈاکٹر زوہیب سے مشورے کے لیے وقت درکار ہے۔');
@endphp

@section('content')
<x-page-hero :h1="$page->heading()" em="how we can help" eyebrow="Contact & appointments" urdu="ہم سے رابطہ کریں" :lead="$page->intro" wide
    :image="$page->image_path ?: '/images/contact-hero.webp'"
    :image-srcset="$page->image_path ? null : asset('images/contact-hero-768.webp').' 768w, '.asset('images/contact-hero.webp').' 1536w'"
    :image-alt="$page->image_alt ?: 'An older woman explaining her concern to a staff member at a hospital reception desk'" />

<section class="section">
    <div class="wrap contact-grid">
        <div class="card" id="enquiry-sent" style="padding:36px">
            <h2 style="font-size:1.8rem">Request an appointment</h2>
            @if(session('enquiry_sent'))
                <div class="alert-success" role="status">{{ Icon::svg('check') }}<div><strong>Your request has been received.</strong><br>{{ session('enquiry_sent') }}</div></div>
            @else
                <p class="callback-desc">Tell us a little about your concern. Dr. Zohaib's assistant will call you back. This is a request, not a confirmed appointment.</p>
                <x-enquiry-form type="contact" submit="Send request" id-prefix="ct" />
            @endif
        </div>

        <div class="contact-methods">
            @if(!empty($site['helpline']))
                <a class="cm" href="{{ Text::telHref($site['helpline']) }}"><span class="ico-circle">{{ Icon::svg('phone') }}</span><span><strong>Shifa Helpline {{ $site['helpline'] }}</strong><span>Information: {{ $site['phone'] ?? '' }}</span></span></a>
            @endif
            @if($wa)
                <a class="cm" href="{{ $wa }}" target="_blank" rel="noopener"><span class="ico-circle" style="background:#DDF3E6;color:#137A3D">{{ Icon::svg('whatsapp') }}</span><span><strong>WhatsApp</strong><span>Quickest way to share reports &amp; X-rays</span></span></a>
                <a class="cm" href="{{ $waUr }}" target="_blank" rel="noopener"><span class="ico-circle" style="background:#DDF3E6;color:#137A3D">{{ Icon::svg('whatsapp') }}</span><span><strong lang="ur" style="font-family:var(--urdu-text)">اردو میں بات کریں</strong><span>Prefer Urdu? Start a WhatsApp chat in Urdu</span></span></a>
            @endif
            @if(!empty($site['email']))
                <a class="cm" href="mailto:{{ $site['email'] }}"><span class="ico-circle">{{ Icon::svg('mail') }}</span><span><strong>{{ $site['email'] }}</strong><span>For detailed reports &amp; international inquiries</span></span></a>
            @endif
        </div>
    </div>
</section>

@if($locations->isNotEmpty())
    <section class="section bg-sand">
        <div class="wrap">
            <div class="section-head reveal"><x-ur text="پتہ اور اوقات" /><span class="eyebrow">Locations &amp; timings</span><h2>Where to <em>find us</em></h2></div>
            <div class="grid-2">
                @foreach($locations as $loc)
                    <div class="card loc-card reveal">
                        @if($loc->image_path)<img src="{{ \App\Support\Seo::imageUrl($loc->image_path) }}" alt="{{ $loc->image_alt ?: $loc->name }}" loading="lazy" style="border-radius:var(--r);margin-bottom:20px">@endif
                        <h3>{{ $loc->name }}</h3>
                        <div class="loc-meta">
                            @if($loc->address)<span>{{ Icon::svg('map') }} {{ $loc->address }}, {{ $loc->city }}</span>@endif
                            @if($loc->days)<span>{{ Icon::svg('calendar') }} {{ $loc->days }}</span>@endif
                            @if($loc->hours)<span>{{ Icon::svg('clock') }} {{ $loc->hours }}</span>@endif
                            @if($loc->role)<span>{{ Icon::svg('stethoscope') }} {{ $loc->role }}</span>@endif
                        </div>
                        <a class="link-arrow" href="{{ $loc->mapsUrl() }}" target="_blank" rel="noopener">Get directions {{ Icon::svg('arrow') }}</a>
                    </div>
                @endforeach
            </div>
            @php $first = $locations->first(); @endphp
            <div class="map reveal" style="margin-top:24px" x-data="{ show: false }">
                <template x-if="show"><iframe title="Map to {{ $first->name }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="{{ $first->mapsEmbedUrl() }}"></iframe></template>
                <div x-show="!show" style="padding:40px;text-align:center">
                    <button type="button" class="btn btn-outline" @click="show = true">{{ Icon::svg('map') }} Show map</button>
                </div>
            </div>
        </div>
    </section>
@endif
@endsection
