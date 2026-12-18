@extends('layouts.app')
@php use App\Support\Icon; @endphp

@section('content')
<x-page-hero :h1="$page->heading()" em="patients really ask" eyebrow="Blog & patient education" urdu="صحت سے متعلق آسان معلومات" :lead="$page->intro" />

<section class="section">
    <div class="wrap">
        @if($categories->isNotEmpty())
            <nav class="cat-row" aria-label="Article topics">
                <a class="chip {{ $category ? '' : 'is-on' }}" href="{{ route('blog.index') }}" @unless($category) aria-current="page" @endunless>All topics</a>
                @foreach($categories as $c)
                    <a class="chip {{ $category === $c ? 'is-on' : '' }}" href="{{ route('blog.index', ['category' => $c]) }}" @if($category === $c) aria-current="page" @endif>{{ $c }}</a>
                @endforeach
            </nav>
        @endif

        @if($posts->isEmpty())
            <div class="note">{{ Icon::svg('file') }}<div><strong>New articles are on their way.</strong> Dr. Zohaib is reviewing the first patient-education articles. In the meantime, explore <a href="{{ route('treatments.index') }}">treatment information</a> or <a href="{{ url('/') }}#callback">request a free first call</a>.</div></div>
        @else
            <div class="post-grid">
                @foreach($posts as $post)
                    @include('blog._card', ['post' => $post])
                @endforeach
            </div>
            @if($posts->hasPages())
                <nav class="pager" aria-label="Pagination">
                    @if($prev = $posts->previousPageUrl())<a href="{{ $prev }}" rel="prev">Previous</a>@endif
                    <span aria-current="page">Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
                    @if($next = $posts->nextPageUrl())<a href="{{ $next }}" rel="next">Next</a>@endif
                </nav>
            @endif
        @endif
    </div>
</section>
@endsection
