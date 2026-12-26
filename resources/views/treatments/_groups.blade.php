{{-- Treatment groups: Admin → Service categories → Treatment groups --}}
@php use App\Support\Icon; use Illuminate\Support\Str; @endphp
@foreach($category->treatment_groups as $n => $g)
    <section @class(['section tg', 'tg--dark bg-ink on-dark' => $n % 2]) id="{{ Str::slug($g['title']) }}" aria-labelledby="tg-{{ $n }}">
        <div class="wrap tg-grid">
            <div class="tg-head reveal">
                <span class="ico-circle">{{ Icon::svg($g['icon'] ?: $category->icon) }}</span>
                <h2 id="tg-{{ $n }}">{{ $g['title'] }}</h2>
                <p class="lead">{{ $g['text'] }}</p>
                <a class="btn btn-primary" href="{{ url('/') }}#callback">{{ Icon::svg('phone') }} Request a free first call</a>
            </div>
            <ul class="tg-list">
                @foreach($g['items'] as $item)
                    <li class="reveal">
                        {{-- Only treatments with their own section on the site get a link --}}
                        @if($item['link'])<a class="tg-card glow" href="{{ url('/treatments/'.ltrim($item['link'], '/')) }}">@else<div class="tg-card tg-card--info">@endif
                            <span class="ico-circle">{{ Icon::svg($item['icon'] ?: 'check') }}</span>
                            <span class="tg-body">
                                <h3>{{ $item['title'] }}</h3>
                                <span class="tg-text">{{ $item['text'] }}</span>
                                @if($item['link'])<span class="link-arrow">Read more<span class="sr-only">: {{ $item['title'] }}</span> {{ Icon::svg('arrow') }}</span>@endif
                            </span>
                        @if($item['link'])</a>@else</div>@endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endforeach
