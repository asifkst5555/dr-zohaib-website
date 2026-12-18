@php
    use App\Support\Icon;
    use App\Support\Text;
    $staticPages = \Illuminate\Support\Facades\Cache::rememberForever('site.pages.nav', fn () => \App\Models\Page::published()->pluck('slug', 'key')->all());
    $wa = Text::whatsappUrl($site['whatsapp'] ?? null, 'Assalam o Alaikum, I would like to book a consultation with Dr. Zohaib.');
@endphp
<footer class="footer">
    <div class="wrap">
        <div class="footer-cta">
            <div>
                <h2>Not sure what you need? <em>Start with a conversation.</em></h2>
                <p>Your first call is free. Dr. Zohaib's assistant will listen to your concern and guide you on the next step, whether you are in Faisalabad or abroad.</p>
            </div>
            <div class="footer-cta-actions">
                <a class="btn btn-light" href="{{ url('/') }}#callback">{{ Icon::svg('phone') }} Request a callback</a>
                @if($wa)
                    <a class="btn btn-ghost-light" href="{{ $wa }}" target="_blank" rel="noopener">{{ Icon::svg('whatsapp') }} WhatsApp us</a>
                @endif
            </div>
        </div>

        <div class="footer-grid">
            <div class="footer-about">
                <a class="footer-logo" href="{{ url('/') }}" aria-label="ZNS Orthopedics, home">
                    <picture>
                        <source srcset="{{ asset('images/logo-zns-full.webp') }}" type="image/webp">
                        <img src="{{ asset('images/logo-zns-full.png') }}" alt="ZNS Orthopedics: Advanced Hip &amp; Knee Replacement Specialist" width="574" height="300" loading="lazy">
                    </picture>
                </a>
                <p class="footer-doctor"><strong>{{ $site['doctor_name'] ?? '' }}</strong><span>{{ $site['doctor_title'] ?? '' }}</span></p>
                <p>{{ $site['qualifications'] ?? '' }}. Hip and knee replacement, revision surgery and sports injuries at {{ $locations->first()?->name ?? 'Shifa International Hospital' }}, Faisalabad.</p>
                <div class="footer-social">
                    @foreach(['facebook_url' => ['facebook', 'Facebook'], 'instagram_url' => ['instagram', 'Instagram'], 'linkedin_url' => ['linkedin', 'LinkedIn']] as $key => [$icon, $label])
                        @if(!empty($site[$key]))
                            <a href="{{ $site[$key] }}" target="_blank" rel="noopener me" aria-label="Dr. Zohaib on {{ $label }}">{{ Icon::svg($icon) }}</a>
                        @endif
                    @endforeach
                </div>
            </div>
            <div>
                <h2 class="footer-h">Treatments</h2>
                @foreach($navCategories as $cat)
                    <a href="{{ $cat->url() }}">{{ $cat->title }}</a>
                @endforeach
                <a href="{{ route('treatments.index') }}">All treatments</a>
            </div>
            <div>
                <h2 class="footer-h">For patients</h2>
                @foreach(['international' => 'International patients', 'patient-guide' => 'Patient guide & FAQs', 'about' => 'About Dr. Zohaib', 'contact' => 'Contact & OPD timings'] as $key => $label)
                    @isset($staticPages[$key])<a href="{{ url('/'.$staticPages[$key]) }}">{{ $label }}</a>@endisset
                @endforeach
                <a href="{{ route('blog.index') }}">Blog &amp; education</a>
            </div>
            <div>
                <h2 class="footer-h">Contact</h2>
                @if(!empty($site['helpline']))<a href="{{ Text::telHref($site['helpline']) }}">{{ Icon::svg('phone') }} Shifa Helpline {{ $site['helpline'] }}</a>@endif
                @if(!empty($site['phone']))<a href="{{ Text::telHref($site['phone']) }}">{{ Icon::svg('phone') }} {{ $site['phone'] }}</a>@endif
                @if($wa)<a href="{{ $wa }}" target="_blank" rel="noopener">{{ Icon::svg('whatsapp') }} WhatsApp</a>@endif
                @if(!empty($site['email']))<a href="mailto:{{ $site['email'] }}">{{ Icon::svg('mail') }} {{ $site['email'] }}</a>@endif
                @foreach($locations as $loc)
                    <a href="{{ $loc->mapsUrl() }}" target="_blank" rel="noopener">{{ Icon::svg('map') }} {{ $loc->name }}, {{ $loc->city }}</a>
                @endforeach
            </div>
        </div>

        <div class="footer-base">
            <span>© {{ date('Y') }} {{ $site['doctor_name'] ?? '' }}. All rights reserved.</span>
            <span>Information on this website is general education and does not replace a personal medical consultation.</span>
        </div>
    </div>
</footer>

@if($wa)
    <a class="wa-float" href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Chat with Dr. Zohaib's team on WhatsApp">{{ Icon::svg('whatsapp') }}<span>Chat with us</span></a>
@endif
