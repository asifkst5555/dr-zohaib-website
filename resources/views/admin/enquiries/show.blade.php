@extends('admin.layout')
@php use App\Models\Enquiry; $e = $enquiry; $wa = \App\Support\Text::whatsappUrl($e->phone, 'Assalam o Alaikum '.$e->name.", this is Dr. Zohaib's assistant regarding your inquiry."); @endphp
@section('title', 'Inquiry from '.$e->name)
@section('content')
<a href="{{ route('admin.enquiries.index') }}" class="text-sm text-gray-500 hover:underline">← Inquiries</a>
<h1 class="mb-6 font-serif text-3xl text-ink">{{ $e->name }}</h1>

<div class="grid gap-6 lg:grid-cols-3">
    <section class="a-card lg:col-span-2">
        <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2">
            @foreach([
                'Type' => $e->typeLabel(),
                'Received' => $e->created_at->format('j M Y, H:i'),
                'Phone / WhatsApp' => $e->phone,
                'Email' => $e->email,
                'Concern' => $e->concern,
                'Based in' => ['local' => 'Faisalabad & nearby', 'travel' => 'Another city', 'abroad' => 'Outside Pakistan'][$e->patient_type] ?? null,
                'Preferred day' => $e->preferred_day,
                'Preferred time' => $e->preferred_time,
                'City / country' => trim($e->city.' '.$e->country) ?: null,
                'Sent from page' => $e->source_page,
            ] as $label => $value)
                @if($value)<div><dt class="text-xs uppercase tracking-wide text-gray-500">{{ $label }}</dt><dd class="text-ink break-words">{{ $value }}</dd></div>@endif
            @endforeach
        </dl>
        @if($e->message)
            <div class="mt-5"><p class="text-xs uppercase tracking-wide text-gray-500">Message</p><p class="mt-1 whitespace-pre-line text-ink">{{ $e->message }}</p></div>
        @endif
        <div class="mt-6 flex flex-wrap gap-2">
            <a class="a-btn" href="tel:{{ preg_replace('/[^\d+]/', '', $e->phone) }}">Call {{ $e->phone }}</a>
            @if($wa)<a class="a-btn-light" href="{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a>@endif
        </div>
    </section>

    <form method="POST" action="{{ route('admin.enquiries.update', $e) }}" class="a-card space-y-4">
        @csrf @method('PATCH')
        <x-admin.select name="status" label="Status" :options="Enquiry::STATUSES" :value="$e->status" />
        <x-admin.textarea name="admin_notes" label="Internal notes" :value="$e->admin_notes" rows="6" />
        @if($e->contacted_at)<p class="text-xs text-gray-500">First marked contacted {{ $e->contacted_at->format('j M Y, H:i') }}</p>@endif
        <button class="a-btn w-full justify-center">Update</button>
    </form>
</div>

<form method="POST" action="{{ route('admin.enquiries.destroy', $e) }}" class="mt-8" onsubmit="return confirm('Delete this inquiry permanently? This removes the patient\'s details.')">
    @csrf @method('DELETE')
    <button class="a-btn-danger">Delete inquiry</button>
</form>
@endsection
