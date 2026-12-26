@php
    use App\Support\Icon;
    // All three lists are edited in Admin → Settings
    $tabs = array_filter(['What he treats' => $specialties, 'Qualifications' => $credentials, 'Memberships' => $memberships]);
@endphp
@if($tabs)
<section class="section bg-sand ex" id="expertise" aria-labelledby="expertise-title" x-data="tabs({{ count($tabs) }})">
    <div class="wrap">
        <div class="section-head section-head--wide center reveal">
            <span class="eyebrow">Expertise</span>
            <h2 class="one-line" id="expertise-title">Hip, knee and sports injury care, <em>backed by three fellowships</em></h2>
        </div>
        <div class="ex-tabs" role="tablist" aria-label="Expertise" @keydown.right.prevent="pick(i + 1, true)" @keydown.left.prevent="pick(i - 1, true)">
            @foreach(array_keys($tabs) as $k => $label)
                <button type="button" role="tab" id="ex-tab-{{ $k }}" aria-controls="ex-{{ $k }}" aria-selected="{{ $k ? 'false' : 'true' }}" :aria-selected="(i === {{ $k }}).toString()" :tabindex="i === {{ $k }} ? 0 : -1" @click="pick({{ $k }})">{{ $label }}</button>
            @endforeach
        </div>
        @foreach($tabs as $label => $rows)
            @php $k = $loop->index; @endphp
            <div @class(['ex-panel', 'is-active' => $loop->first]) :class="{ 'is-active': i === {{ $k }} }" id="ex-{{ $k }}" role="tabpanel" aria-labelledby="ex-tab-{{ $k }}" tabindex="0">
                @if($label === 'What he treats')
                    <ul class="ex-grid">
                        @foreach($rows as $s)
                            <li class="ex-card glow" style="--d:{{ $loop->index }}"><span class="ex-num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span><strong>{{ $s }}</strong></li>
                        @endforeach
                        <li class="ex-card ex-ask" style="--d:{{ count($rows) }}"><a href="{{ url('/') }}#callback"><strong>Not sure what you need?</strong><span>Ask on a free first call {{ Icon::svg('arrow') }}</span></a></li>
                    </ul>
                @elseif($label === 'Qualifications')
                    <ul class="ex-grid ex-grid--two">
                        @foreach($rows as $c)
                            <li class="ex-card glow" style="--d:{{ $loop->index }}"><span class="ico-circle">{{ Icon::svg('award') }}</span><div><strong>{{ $c[0] }}</strong>@if(!empty($c[1]))<span>{{ $c[1] }}</span>@endif</div></li>
                        @endforeach
                    </ul>
                @else
                    <ul class="ex-grid ex-grid--two">
                        @foreach($rows as $m)
                            @php $short = preg_match('/^(.*?)\s*\(([A-Z]{2,8})\)$/', $m[0], $x) ? $x[2] : null; @endphp
                            <li class="ex-card ex-member glow" style="--d:{{ $loop->index }}">
                                @if($short)<span class="ex-badge">{{ $short }}</span>@else<span class="ico-circle">{{ Icon::svg('mic') }}</span>@endif
                                <div><strong>{{ $short ? $x[1] : $m[0] }}</strong>@if(!empty($m[1]))<span>{{ $m[1] }}</span>@endif</div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endif
