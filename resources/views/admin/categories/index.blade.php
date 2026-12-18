@extends('admin.layout')
@section('title', 'Service categories')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="font-serif text-3xl text-ink">Service categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="a-btn">+ New category</a>
</div>
<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>Category</th><th>URL</th><th>Procedures</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        @foreach($categories as $c)
            <tr>
                <td class="font-semibold text-ink">{{ $c->title }}@if($c->is_featured) <span class="a-badge bg-copper-soft text-copper">Main</span>@endif</td>
                <td class="text-gray-500">{{ $c->publicPath() }}</td>
                <td>{{ $c->published_procedures_count }} published / {{ $c->procedures_count }}</td>
                <td>@if($c->is_published)<span class="a-badge bg-green-100 text-green-800">Published</span>@else<span class="a-badge bg-gray-100 text-gray-700">Draft</span>@endif</td>
                <td class="whitespace-nowrap text-right"><a class="a-btn-light" href="{{ route('admin.categories.edit', $c) }}">Edit</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
