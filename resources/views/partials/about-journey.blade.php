@php
    use App\Support\Icon;
    // Training and career, in the order of Dr. Zohaib's CV. x/y = pin on the schematic route map (800 x 520); leg = path from the previous stop.
    $stops = [
        ['place' => 'Semey', 'country' => 'Kazakhstan', 'when' => '2012', 'x' => 470, 'y' => 130, 'leg' => null, 'photo' => null,
            'title' => 'Where medicine began', 'points' => ['MBBS, Semey State Medical University']],
        ['place' => 'Faisalabad', 'country' => 'Pakistan', 'when' => '2014–2022', 'x' => 430, 'y' => 400, 'leg' => 'M470 130 Q380 260 430 400', 'photo' => ['convocation', 'At his convocation'],
            'title' => 'Becoming a surgeon', 'points' => ['House job at Allied Hospital, 2014', 'Residency in general, then orthopedic surgery, 2016–2021', 'Orthopedic surgeon and Deputy Medical Superintendent, THQ Hospital Jaranwala, 2021', 'FCPS in Trauma & Orthopedic Surgery, 2022']],
        ['place' => 'Islamabad', 'country' => 'Pakistan', 'when' => 'Fellowship', 'x' => 480, 'y' => 310, 'leg' => 'M430 400 Q485 365 480 310', 'photo' => ['operating', 'In the operating room'],
            'title' => 'Hip and knee replacement', 'points' => ['Fellowship in hip & knee replacement', 'Shifa International Hospital, a JCI-accredited hospital']],
        ['place' => 'Hamburg', 'country' => 'Germany', 'when' => 'Two fellowships', 'x' => 120, 'y' => 115, 'leg' => 'M480 310 Q310 110 120 115', 'photo' => ['scrubbed-in', 'Scrubbed in and ready for surgery'],
            'title' => 'Mastering revision surgery', 'points' => ['Fellowship in revision joint replacement, Helios ENDO-Klinik', 'Fellowship in sports medicine, arthroscopy & soft tissue reconstruction']],
        ['place' => 'Switzerland', 'country' => 'AO Trauma', 'when' => 'Advanced training', 'x' => 95, 'y' => 225, 'leg' => 'M120 115 Q62 168 95 225', 'photo' => ['trauma-workshop', 'The trauma workshop he directed in Faisalabad, September 2026'],
            'title' => 'Complex fracture care', 'points' => ['AO Trauma & advanced fracture management training', 'Back home, course director of the Clinical Cases & Advanced Trauma Workshop, 2026']],
        ['place' => 'Kyoto', 'country' => 'Japan', 'when' => '2026', 'x' => 720, 'y' => 345, 'leg' => 'M95 225 Q410 -190 720 345', 'photo' => ['sicot-speaking', 'Speaking at the 46th SICOT World Congress, Kyoto', '22% 100%'],
            'title' => 'Faisalabad on the world stage', 'points' => ['Speaker, 46th SICOT World Congress', 'He began by introducing his home city, and patients who kneel, squat and sit on the floor']],
        ['place' => 'Faisalabad', 'country' => 'Pakistan', 'when' => 'Today', 'x' => 430, 'y' => 400, 'leg' => 'M720 345 Q610 490 430 400', 'photo' => ['clinic-sign-portrait', 'At ZNS Orthopedics', '50% 30%'],
            'title' => 'Bringing it all home', 'points' => ['Head of the Orthopedic Department, Shifa International Hospital', 'Founder, ZNS Orthopedics', 'First to introduce robotic-assisted joint replacement in the region']],
    ];
    $n = count($stops);
@endphp
<section class="section bg-ink on-dark jr" id="journey" aria-labelledby="journey-title" x-data="tabs({{ $n }}, true)">
    <div class="wrap">
        <div class="jr-head reveal">
            <span class="eyebrow">Training &amp; experience</span>
            <h2 class="one-line" id="journey-title">Trained by the best in the world, <em>serving humanity in Faisalabad</em></h2>
            {{-- Plays by itself on arrival; keyboard users can reach this to pause it (WCAG 2.2.2). Any click on a stop also stops it. --}}
            <button type="button" class="jr-pause-key" x-cloak x-show="playing" @click="stop(true)">Pause the journey</button>
        </div>

        <div class="jr-stage reveal">
            <div class="jr-map" aria-hidden="true">
                <svg viewBox="10 25 780 470" preserveAspectRatio="xMidYMid meet" focusable="false">
                    <defs>
                        <pattern id="jr-dots" width="16" height="16" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="1.3" fill="#7F9BD1" opacity=".38"/></pattern>
                        <radialGradient id="jr-fade"><stop offset="0" stop-color="#fff"/><stop offset=".65" stop-color="#fff" stop-opacity=".7"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
                        <mask id="jr-mask"><rect width="800" height="520" fill="url(#jr-fade)"/></mask>
                    </defs>
                    <rect width="800" height="520" fill="url(#jr-dots)" mask="url(#jr-mask)"/>
                    @foreach($stops as $k => $s)
                        @if($s['leg'])
                            <path class="jr-leg-base" d="{{ $s['leg'] }}"/>
                            <path class="jr-leg" :class="{ 'is-drawn': i >= {{ $k }} }" d="{{ $s['leg'] }}" pathLength="1"/>
                        @endif
                    @endforeach
                    @foreach($stops as $k => $s)
                        @continue($loop->last) {{-- same pin as the earlier Faisalabad stop --}}
                        @php
                            $home = $s['place'] === 'Faisalabad';
                            $on = $home ? "(i === $k || i === ".($n - 1).')' : "i === $k";
                            $to = $home ? "i === $k ? ".($n - 1)." : $k" : $k;
                        @endphp
                        <g @class(['jr-pin', 'is-home' => $home, 'is-on' => $loop->first]) :class="{ 'is-on': {{ $on }}, 'is-done': i >= {{ $k }} }" transform="translate({{ $s['x'] }} {{ $s['y'] }})" @click="pick({{ $to }})">
                            <circle class="jr-hit" r="30"/><circle class="jr-pulse" r="9"/><circle class="jr-dot" r="8"/>
                            <text @class(['at-side' => $s['place'] === 'Islamabad']) @if($s['place'] === 'Islamabad') x="18" y="6" @else y="{{ in_array($s['place'], ['Faisalabad', 'Switzerland', 'Kyoto']) ? 36 : -20 }}" @endif>{{ $s['place'] }}</text>
                        </g>
                    @endforeach
                </svg>
            </div>

            <div class="jr-panels">
                @foreach($stops as $k => $s)
                    <div @class(['jr-panel', 'is-active' => $loop->first]) :class="{ 'is-active': i === {{ $k }} }" id="stop-{{ $k }}" role="tabpanel" aria-labelledby="stop-tab-{{ $k }}" tabindex="0">
                        @if($s['photo'])
                            <figure><img src="{{ asset('images/dr/'.$s['photo'][0].'.webp') }}" alt="{{ $s['photo'][1] }}" @isset($s['photo'][2]) style="object-position:{{ $s['photo'][2] }}" @endisset width="800" height="500" loading="lazy" decoding="async"><figcaption aria-hidden="true">{{ $s['photo'][1] }}</figcaption></figure>
                        @else
                            <div class="jr-year" aria-hidden="true">{{ $s['when'] }}</div>
                        @endif
                        <div class="jr-body">
                            <p class="jr-when">{{ $s['place'] }}, {{ $s['country'] }} · {{ $s['when'] }}</p>
                            <h3>{{ $s['title'] }}</h3>
                            <ul>@foreach($s['points'] as $point)<li>{{ $point }}</li>@endforeach</ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="jr-tabs" role="tablist" aria-label="Stops on Dr. Zohaib's training journey"
             @keydown.right.prevent="pick(i + 1, true)" @keydown.left.prevent="pick(i - 1, true)" @keydown.home.prevent="pick(0, true)" @keydown.end.prevent="pick({{ $n - 1 }}, true)">
            @foreach($stops as $k => $s)
                <button type="button" role="tab" id="stop-tab-{{ $k }}" aria-controls="stop-{{ $k }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" :aria-selected="(i === {{ $k }}).toString()" :tabindex="i === {{ $k }} ? 0 : -1" :class="{ 'is-done': i >= {{ $k }} }" @click="pick({{ $k }})">
                    <span class="jr-tab-place">{{ $s['place'] }}</span><span class="jr-tab-when">{{ $s['when'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
</section>
