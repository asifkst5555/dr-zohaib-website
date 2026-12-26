@php
    use App\Support\Icon;
    use App\Support\Text;
    $routeName = request()->route()?->getName();
    $current = '/'.trim(request()->path(), '/');
    $staticPages = \Illuminate\Support\Facades\Cache::rememberForever('site.pages.nav', fn () => \App\Models\Page::published()->pluck('slug', 'key')->all());
    $pageUrl = fn ($key) => isset($staticPages[$key]) ? url('/'.$staticPages[$key]) : null;
    $isActive = fn (?string $url) => $url && rtrim(parse_url($url, PHP_URL_PATH) ?: '/', '/') === rtrim($current, '/');
    $inTreatments = str_starts_with((string) $routeName, 'treatments.');
@endphp
<div class="utility">
    <div class="wrap utility-inner">
        <span class="utility-urdu" lang="ur" dir="rtl">آپ کی صحت، ہماری پہلی ترجیح</span>
        <div class="utility-links">
            @if($url = $pageUrl('international'))
                <a href="{{ $url }}">{{ Icon::svg('globe') }} Patients from abroad</a>
            @endif
            @if(!empty($site['helpline']))
                <a href="{{ Text::telHref($site['helpline']) }}">{{ Icon::svg('phone') }} Shifa Helpline {{ $site['helpline'] }}</a>
            @endif
        </div>
    </div>
</div>

<header class="header" data-header x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="wrap header-inner">
        <a class="brand" href="{{ url('/') }}" aria-label="{{ $site['doctor_name'] ?? 'Dr. Zohaib Nadeem Sial' }}, home">
            <picture class="brand-logo">
                <source srcset="{{ asset('images/logo-zns.webp') }}" type="image/webp">
                <img src="{{ asset('images/logo-zns.png') }}" alt="ZNS Orthopedics" width="279" height="128">
            </picture>
            <span class="brand-text">
                <span class="brand-name">{{ $site['doctor_name'] ?? 'Dr. Zohaib Nadeem Sial' }}</span>
                <span class="brand-role">Joint Replacement Surgeon · Faisalabad</span>
            </span>
        </a>

        <nav class="nav" :class="{ 'is-open': open }" id="site-nav" aria-label="Main">
            <a href="{{ url('/') }}" @class(['is-active' => $routeName === 'home']) @if($routeName === 'home') aria-current="page" @endif>Home</a>
            @if($url = $pageUrl('about'))
                <a href="{{ $url }}" @class(['is-active' => $isActive($url)]) @if($isActive($url)) aria-current="page" @endif>About</a>
            @endif

            <div class="nav-drop" x-data="{ sub: false }" @mouseleave="sub = false">
                <a href="{{ route('treatments.index') }}" @class(['is-active' => $inTreatments]) @if($routeName === 'treatments.index') aria-current="page" @endif
                   @focus="sub = true">Treatments <span class="caret" aria-hidden="true"></span></a>
                <div class="drop" role="group" aria-label="Treatment areas">
                    <div class="drop-col">
                        <p class="drop-title">Treatment areas</p>
                        @foreach($navCategories as $cat)
                            <a href="{{ $cat->url() }}">{{ Icon::svg($cat->icon) }}<span>{{ $cat->title }}<small>{{ $cat->kicker }}</small></span></a>
                        @endforeach
                    </div>
                    <div class="drop-col">
                        <p class="drop-title">Popular treatments</p>
                        @php $procTitles = $navCategories->flatMap->publishedProcedures->pluck('title'); @endphp
                        @foreach($navCategories as $cat)
                            {{-- Areas with one group are already in the first column --}}
                            @foreach(count($cat->treatment_groups ?? []) > 1 ? $cat->treatment_groups : [] as $g)
                                @continue($procTitles->contains($g['title']))
                                <a href="{{ $cat->url() }}#{{ \Illuminate\Support\Str::slug($g['title']) }}" class="drop-plain">{{ $g['title'] }}</a>
                            @endforeach
                        @endforeach
                        @foreach($navCategories->flatMap->publishedProcedures->take(6) as $proc)
                            <a href="{{ $proc->url() }}" class="drop-plain">{{ $proc->title }}</a>
                        @endforeach
                        <a href="{{ route('treatments.index') }}" class="drop-all">All treatments {{ Icon::svg('arrow') }}</a>
                    </div>
                </div>
            </div>

            @foreach(['international' => 'International Patients', 'patient-guide' => "Patient's Guide"] as $key => $label)
                @if($url = $pageUrl($key))
                    <a href="{{ $url }}" @class(['is-active' => $isActive($url)]) @if($isActive($url)) aria-current="page" @endif>{{ $label }}</a>
                @endif
            @endforeach
            <a href="{{ route('blog.index') }}" @class(['is-active' => str_starts_with((string) $routeName, 'blog.')]) @if($routeName === 'blog.index') aria-current="page" @endif>Blogs</a>
            @if($url = $pageUrl('contact'))
                <a href="{{ $url }}" @class(['is-active' => $isActive($url)]) @if($isActive($url)) aria-current="page" @endif>Contact</a>
            @endif
            @if($waNav = Text::whatsappUrl($site['whatsapp'] ?? null, 'Assalam o Alaikum, I would like to book a consultation with Dr. Zohaib.'))
                <a href="{{ $waNav }}" class="btn nav-cta nav-cta--wa" target="_blank" rel="noopener">{{ Icon::svg('whatsapp') }} Contact on WhatsApp</a>
            @else
                <a href="{{ url('/') }}#callback" class="btn btn-primary nav-cta">Request a callback</a>
            @endif
        </nav>

        <button class="menu-btn" type="button" @click="open = !open" :aria-expanded="open.toString()" aria-expanded="false" aria-controls="site-nav">
            <span class="sr-only" x-text="open ? 'Close menu' : 'Open menu'">Open menu</span>
            <span x-show="!open">{{ Icon::svg('menu') }}</span>
            <span x-show="open" x-cloak>{{ Icon::svg('close') }}</span>
        </button>
    </div>
</header>
