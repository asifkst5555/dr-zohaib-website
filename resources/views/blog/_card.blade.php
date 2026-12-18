<article class="post-card reveal">
    @if($post->image_path)
        <img class="card-img" src="{{ \App\Support\Seo::imageUrl($post->image_path) }}" alt="{{ $post->image_alt ?: '' }}" loading="lazy" decoding="async" width="600" height="375" style="aspect-ratio:16/10">
    @endif
    <div class="post-body">
        @if($post->category)<span class="cat">{{ $post->category }}</span>@endif
        <h3><a href="{{ $post->url() }}" class="stretched">{{ $post->title }}</a></h3>
        @if($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
        <span class="post-meta">
            @if($post->published_at)<time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j M Y') }}</time> · @endif
            {{ $post->readingMinutes() }} min read
        </span>
    </div>
</article>
