@extends('admin.layout')
@section('title', 'Blog articles')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="font-serif text-3xl text-ink">Blog articles</h1>
    <a href="{{ route('admin.posts.create') }}" class="a-btn">+ New article</a>
</div>
<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>Title</th><th>Topic</th><th>Status</th><th>Reviewed</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        @forelse($posts as $p)
            <tr>
                <td class="font-semibold text-ink">{{ $p->title }}<span class="block text-xs font-normal text-gray-500">{{ $p->publicPath() }}</span></td>
                <td>{{ $p->category ?? '—' }}</td>
                <td>@if($p->is_published)<span class="a-badge bg-green-100 text-green-800">Published {{ $p->published_at?->format('j M Y') }}</span>@else<span class="a-badge bg-gray-100 text-gray-700">Draft</span>@endif</td>
                <td>{{ $p->medically_reviewed_at?->format('j M Y') ?? '—' }}</td>
                <td class="text-right"><a class="a-btn-light" href="{{ route('admin.posts.edit', $p) }}">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-gray-500">No articles yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $posts->links() }}</div>
@endsection
