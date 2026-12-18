@extends('admin.layout')
@php $t = $testimonial; $exists = $t->exists; @endphp
@section('title', $exists ? 'Edit testimonial' : 'New testimonial')
@section('content')
<a href="{{ route('admin.testimonials.index') }}" class="text-sm text-gray-500 hover:underline">← Testimonials</a>
<h1 class="mb-6 font-serif text-3xl text-ink">{{ $exists ? 'Edit testimonial' : 'New testimonial' }}</h1>

<form method="POST" action="{{ $exists ? route('admin.testimonials.update', $t) : route('admin.testimonials.store') }}" class="a-card grid max-w-3xl gap-4">
    @csrf
    @if($exists) @method('PUT') @endif
    <div class="grid gap-4 sm:grid-cols-2">
        <x-admin.input name="patient_name" label="Patient name or initials" :value="$t->patient_name" required />
        <x-admin.input name="location" label="City / country" :value="$t->location" />
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <x-admin.select name="procedure_id" label="Related procedure page" :options="['' => '— none —'] + $procedures->pluck('title', 'id')->all()" :value="$t->procedure_id" />
        <x-admin.input name="treatment_label" label="Treatment label (optional)" :value="$t->treatment_label" help="e.g. Both knees replaced" />
    </div>
    <x-admin.textarea name="before_text" label="Before (the patient's original concern)" :value="$t->before_text" rows="2" />
    <x-admin.textarea name="quote" label="Testimonial in the patient's words" :value="$t->quote" rows="4" required />
    <x-admin.textarea name="after_text" label="Now (what has changed, in the patient's words)" :value="$t->after_text" rows="2" />
    <x-admin.input name="video_url" type="url" label="Video URL (optional)" :value="$t->video_url" />
    <x-admin.input name="sort_order" type="number" label="Order" :value="$t->sort_order ?? 0" min="0" />
    <div class="rounded-xl bg-copper-soft p-4">
        <x-admin.check name="consent_confirmed" label="Written consent from the patient is on file" :checked="$t->consent_confirmed" />
        <x-admin.check name="is_approved" label="Approved to show on the website" :checked="$t->is_approved" help="Only possible when consent is confirmed." class="mt-3" />
    </div>
    <div><button class="a-btn">Save testimonial</button></div>
</form>
@if($exists)
    <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" class="mt-6" onsubmit="return confirm('Delete this testimonial?')">@csrf @method('DELETE')<button class="a-btn-danger">Delete</button></form>
@endif
@endsection
