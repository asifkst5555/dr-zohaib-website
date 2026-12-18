{{-- Intro video: YouTube loads only after the visitor presses play (fast pages, no tracking until then). --}}
@php
    use App\Support\Icon;
    $url = $site['intro_video_url'] ?? '';
    preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})~', $url, $m);
    $videoId = $m[1] ?? null;
    // A proper landscape thumbnail fills the frame; the portrait fallback sits on a branded panel instead of being stretched.
    $hasPoster = !empty($site['intro_video_poster']);
    $poster = \App\Support\Seo::imageUrl($hasPoster ? $site['intro_video_poster'] : ($site['doctor_photo'] ?? '/images/dr/headshot.jpg'));
    $title = $site['intro_video_title'] ?? 'Meet Dr. Zohaib';
@endphp
<div @class(['meet-video', 'is-portrait' => !$hasPoster]) x-data="{ playing: false }">
    <template x-if="playing">
        <iframe src="https://www.youtube-nocookie.com/embed/{{ $videoId }}?autoplay=1&rel=0" title="{{ $title }}" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen style="position:absolute;inset:0;width:100%;height:100%;border:0;z-index:3"></iframe>
    </template>
    <img src="{{ $poster }}" alt="" loading="lazy" decoding="async" width="560" height="700">
    @if($videoId)
        <button type="button" class="meet-play" @click="playing = true" aria-label="Play video: {{ $title }}">{{ Icon::svg('play') }}</button>
    @else
        <span class="meet-video-soon">Introductory video coming soon</span>
    @endif
    <span class="meet-video-cap"><strong>Meet Dr. Zohaib</strong>{{ $title }}</span>
</div>
