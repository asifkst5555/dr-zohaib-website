@extends('admin.layout')
@section('title', 'Pages')
@section('content')
<h1 class="mb-2 font-serif text-3xl text-ink">Pages &amp; homepage</h1>
<p class="mb-6 text-gray-500">Edit headings, introductions, images and SEO for the main pages. The homepage also has editable section copy.</p>
<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>Page</th><th>URL</th><th>SEO title</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        @foreach($pages as $pg)
            <tr>
                <td class="font-semibold text-ink">{{ $pg->title }} @unless($pg->is_published)<span class="a-badge bg-gray-100 text-gray-700">Hidden</span>@endunless</td>
                <td class="text-gray-500">{{ $pg->publicPath() }}</td>
                <td class="text-gray-500">{{ $pg->seo?->meta_title ?? '—' }}</td>
                <td class="text-right"><a class="a-btn-light" href="{{ route('admin.pages.edit', $pg) }}">Edit</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
