@extends('admin.layout')
@section('title', 'Testimonials')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="font-serif text-3xl text-ink">Testimonials</h1>
    <a href="{{ route('admin.testimonials.create') }}" class="a-btn">+ New testimonial</a>
</div>
<p class="mb-4 text-sm text-gray-500">Only genuine patient experiences with recorded written consent can be approved. Approved testimonials appear on the homepage, patient guide and related procedure pages.</p>
<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>Patient</th><th>Treatment</th><th>Consent</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        @forelse($testimonials as $t)
            <tr>
                <td class="font-semibold text-ink">{{ $t->patient_name }}<span class="block text-xs font-normal text-gray-500">{{ \Illuminate\Support\Str::limit($t->quote, 80) }}</span></td>
                <td>{{ $t->treatment_label ?: $t->procedure?->title ?? '—' }}</td>
                <td>{{ $t->consent_confirmed ? 'Yes' : 'No' }}</td>
                <td>@if($t->is_approved)<span class="a-badge bg-green-100 text-green-800">Approved</span>@else<span class="a-badge bg-gray-100 text-gray-700">Not shown</span>@endif</td>
                <td class="text-right"><a class="a-btn-light" href="{{ route('admin.testimonials.edit', $t) }}">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-gray-500">No testimonials yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
