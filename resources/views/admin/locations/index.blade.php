@extends('admin.layout')
@section('title', 'Locations')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="font-serif text-3xl text-ink">Locations &amp; OPD timings</h1>
    <a href="{{ route('admin.locations.create') }}" class="a-btn">+ New location</a>
</div>
<div class="grid gap-4 sm:grid-cols-2">
    @foreach($locations as $l)
        <div class="a-card">
            <h2 class="font-serif text-xl text-ink">{{ $l->name }} @unless($l->is_published)<span class="a-badge bg-gray-100 text-gray-700">Hidden</span>@endunless</h2>
            <p class="text-sm text-gray-600">{{ $l->address }}, {{ $l->city }}<br>{{ $l->days }} · {{ $l->hours }}</p>
            <a class="a-btn-light mt-3" href="{{ route('admin.locations.edit', $l) }}">Edit</a>
        </div>
    @endforeach
</div>
@endsection
