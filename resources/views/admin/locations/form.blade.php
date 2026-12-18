@extends('admin.layout')
@php $l = $location; $exists = $l->exists; @endphp
@section('title', $exists ? 'Edit location' : 'New location')
@section('content')
<a href="{{ route('admin.locations.index') }}" class="text-sm text-gray-500 hover:underline">← Locations</a>
<h1 class="mb-6 font-serif text-3xl text-ink">{{ $exists ? $l->name : 'New location' }}</h1>

<form method="POST" action="{{ $exists ? route('admin.locations.update', $l) : route('admin.locations.store') }}" enctype="multipart/form-data" class="grid max-w-3xl gap-6">
    @csrf
    @if($exists) @method('PUT') @endif
    <section class="a-card grid gap-4">
        <x-admin.input name="name" label="Hospital / clinic name" :value="$l->name" required />
        <x-admin.input name="role" label="What happens here" :value="$l->role" help="e.g. Outpatient consultations (OPD) & surgery" />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin.input name="address" label="Street address" :value="$l->address" />
            <x-admin.input name="city" label="City" :value="$l->city" required />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin.input name="days" label="OPD days" :value="$l->days" />
            <x-admin.input name="hours" label="OPD hours" :value="$l->hours" />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin.input name="phone" label="Phone" :value="$l->phone" />
            <x-admin.input name="map_query" label="Google Maps search text" :value="$l->map_query" help="Used for 'Get directions' and the map." />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin.input name="sort_order" type="number" label="Order" :value="$l->sort_order ?? 0" min="0" />
            <x-admin.check name="is_published" label="Show on website" :checked="$l->is_published" class="pt-6" />
        </div>
    </section>
    <x-admin.image :path="$l->image_path" :alt="$l->image_alt" label="Photo of the hospital / clinic" />
    <div><button class="a-btn">Save location</button></div>
</form>
@if($exists)
    <form method="POST" action="{{ route('admin.locations.destroy', $l) }}" class="mt-6" onsubmit="return confirm('Delete this location?')">@csrf @method('DELETE')<button class="a-btn-danger">Delete</button></form>
@endif
@endsection
