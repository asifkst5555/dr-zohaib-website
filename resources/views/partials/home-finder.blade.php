@php
    use App\Support\Icon;
    use App\Support\Text;
    // Admin → Homepage → "Where does it hurt?": Title | Urdu | Symptoms | link | icon | what may help (separated by ;) | spots on the figure
    $areas = array_map(function ($card) {
        [$title, $urdu, $text, $link, $icon, $help, $spots] = array_pad($card, 7, null);

        return [
            'title' => $title, 'urdu' => $urdu, 'text' => $text, 'icon' => $icon ?: 'check',
            'href' => $link ? url('/treatments/'.trim($link, '/')) : route('treatments.index'),
            'help' => array_values(array_filter(array_map('trim', explode(';', (string) $help)))),
            'spots' => array_values(array_filter(array_map('trim', explode(',', (string) $spots)))),
        ];
    }, Text::rows($b('finder.cards')));
    $pins = ['shoulder' => [152, 108, 'Shoulder'], 'hip' => [130, 238, 'Hip'], 'knee' => [131, 334, 'Knee']];
@endphp
<section class="section pf" id="where-it-hurts" aria-labelledby="finder-title" x-data="tabs({{ count($areas) }})">
    <div class="wrap">
        <div class="section-head section-head--wide center reveal">
            <x-ur :text="$b('finder.urdu')" />
            @if(filled($b('finder.eyebrow')))<span class="eyebrow">{{ $b('finder.eyebrow') }}</span>@endif
            <h2 class="one-line" id="finder-title">{{ Text::emphasize($b('finder.title'), $b('finder.title_em')) }}</h2>
        </div>

        <div class="pf-grid reveal">
            <div class="pf-tabs" role="tablist" aria-label="Where does it hurt?" aria-orientation="vertical"
                 @keydown.down.prevent="pick(i + 1, true)" @keydown.up.prevent="pick(i - 1, true)" @keydown.right.prevent="pick(i + 1, true)" @keydown.left.prevent="pick(i - 1, true)">
                @foreach($areas as $k => $a)
                    <button type="button" role="tab" id="pf-tab-{{ $k }}" aria-controls="pf-{{ $k }}" aria-selected="{{ $k ? 'false' : 'true' }}" :aria-selected="(i === {{ $k }}).toString()" :tabindex="i === {{ $k }} ? 0 : -1" @click="pick({{ $k }})">
                        <span class="ico-circle">{{ Icon::svg($a['icon']) }}</span><span>{{ $a['title'] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="pf-body" aria-hidden="true">
                <svg viewBox="20 8 246 448" focusable="false">
                    <g class="pf-figure">
                        <circle cx="110" cy="46" r="27"/>
                        <rect x="71" y="84" width="78" height="168" rx="32"/>
                        <path d="M78 106 L58 178 L52 244" stroke-width="23"/><path d="M142 106 L162 178 L168 244" stroke-width="23"/>
                        <path d="M91 236 L89 334 L88 436" stroke-width="31"/><path d="M129 236 L131 334 L132 436" stroke-width="31"/>
                    </g>
                    @foreach($pins as $spot => [$x, $y, $name])
                        @php
                            $on = array_keys(array_filter($areas, fn ($a) => in_array($spot, $a['spots'], true)));
                            $first = $on[0] ?? 0;
                        @endphp
                        <g @class(['pf-pin', 'is-on' => in_array(0, $on, true)]) :class="{ 'is-on': {{ json_encode($on) }}.includes(i) }" transform="translate({{ $x }} {{ $y }})" @click="pick({{ $first }})">
                            <circle class="pf-hit" r="26"/><circle class="pf-pulse" r="10"/><circle class="pf-dot" r="9"/>
                            <text x="{{ $spot === 'shoulder' ? 34 : 56 }}" y="6">{{ $name }}</text>
                        </g>
                    @endforeach
                </svg>
            </div>

            <div class="pf-panels">
                @foreach($areas as $k => $a)
                    <div @class(['pf-panel', 'is-active' => $k === 0]) :class="{ 'is-active': i === {{ $k }} }" id="pf-{{ $k }}" role="tabpanel" aria-labelledby="pf-tab-{{ $k }}" tabindex="0">
                        @if($a['urdu'])<p class="pf-ur" lang="ur" dir="rtl">{{ $a['urdu'] }}</p>@endif
                        <h3>{{ $a['title'] }}</h3>
                        <p>{{ $a['text'] }}</p>
                        @if($a['help'])
                            <p class="pf-label">What may help</p>
                            <ul>@foreach($a['help'] as $h)<li>{{ Icon::svg('check') }}<span>{{ $h }}</span></li>@endforeach</ul>
                        @endif
                        <div class="pf-actions">
                            <a class="btn btn-primary" href="#callback">{{ Icon::svg('phone') }} Ask about this</a>
                            <a class="link-arrow" href="{{ $a['href'] }}">Read more<span class="sr-only"> about {{ $a['title'] }}</span> {{ Icon::svg('arrow') }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if($intl = \App\Models\Page::where('key', 'international')->where('is_published', true)->value('slug'))
            <a class="finder-card finder-abroad reveal" href="{{ url('/'.$intl) }}">
                <span class="ico-circle">{{ Icon::svg('globe') }}</span>
                <div><h3>I live abroad and want treatment in Pakistan</h3><p>Patients already travel to Dr. Zohaib from the UK, Europe and the Middle East. Send your reports first, then plan your trip.</p></div>
                <span class="link-arrow">International patients {{ Icon::svg('arrow') }}</span>
            </a>
        @endif
    </div>
</section>
