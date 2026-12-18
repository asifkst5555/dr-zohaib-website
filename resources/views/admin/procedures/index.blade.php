@extends('admin.layout')
@section('title', 'Procedures')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="font-serif text-3xl text-ink">Procedures</h1>
    <a href="{{ route('admin.procedures.create', ['category' => request('category')]) }}" class="a-btn">+ New procedure</a>
</div>
<form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
    <x-admin.select name="category" label="Filter by category" :options="['' => 'All categories'] + $categories->pluck('title', 'id')->all()" :value="request('category')" />
    <button class="a-btn-light">Filter</button>
</form>
<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>Procedure</th><th>Category</th><th>URL</th><th>Status</th><th>Reviewed</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        @foreach($procedures as $p)
            <tr>
                <td class="font-semibold text-ink">{{ $p->title }}</td>
                <td>{{ $p->category->title }}</td>
                <td class="text-gray-500">{{ $p->publicPath() }}</td>
                <td>@if($p->is_published)<span class="a-badge bg-green-100 text-green-800">Published</span>@else<span class="a-badge bg-gray-100 text-gray-700">Draft</span>@endif</td>
                <td>{{ $p->medically_reviewed_at?->format('j M Y') ?? '—' }}</td>
                <td class="whitespace-nowrap text-right"><a class="a-btn-light" href="{{ route('admin.procedures.edit', $p) }}">Edit</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
