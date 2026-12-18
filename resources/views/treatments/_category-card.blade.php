@php use App\Support\Icon; @endphp
<article @class(['cat-card reveal', 'cat-featured' => $cat->is_featured])>
    <div class="cat-top">
        <span class="ico-circle">{{ Icon::svg($cat->icon) }}</span>
        @if($cat->urdu_title)<span class="cat-ur" lang="ur" dir="rtl">{{ $cat->urdu_title }}</span>@endif
    </div>
    @if($cat->is_featured)<span class="cat-main">Main specialty</span>@endif
    <h3><a href="{{ $cat->url() }}" class="cat-title-link">{{ $cat->title }}</a></h3>
    <p>{{ $cat->summary }}</p>
    @if($cat->publishedProcedures->isNotEmpty())
        <ul class="cat-list">
            @foreach($cat->publishedProcedures as $proc)
                <li><a href="{{ $proc->url() }}">{{ $proc->title }} {{ Icon::svg('arrow') }}</a></li>
            @endforeach
        </ul>
    @else
        <div class="cat-list" style="border:0"></div>
    @endif
    <a @class(['btn cat-cta', 'btn-primary' => $cat->is_featured, 'btn-outline' => ! $cat->is_featured]) href="{{ $cat->url() }}">
        Explore {{ \Illuminate\Support\Str::lower($cat->title) }} {{ Icon::svg('arrow') }}<span class="sr-only"> ({{ $cat->title }})</span>
    </a>
</article>
