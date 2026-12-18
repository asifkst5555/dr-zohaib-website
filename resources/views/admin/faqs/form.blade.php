@extends('admin.layout')
@php $exists = $faq->exists; @endphp
@section('title', $exists ? 'Edit FAQ' : 'New FAQ')
@section('content')
<a href="{{ route('admin.faqs.index') }}" class="text-sm text-gray-500 hover:underline">← FAQs</a>
<h1 class="mb-6 font-serif text-3xl text-ink">{{ $exists ? 'Edit FAQ' : 'New FAQ' }}</h1>

<form method="POST" action="{{ $exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="a-card grid max-w-3xl gap-4">
    @csrf
    @if($exists) @method('PUT') @endif
    <x-admin.select name="target" label="Show on" :options="$targets" :value="$target" />
    <x-admin.input name="question" label="Question" :value="$faq->question" required />
    <x-admin.textarea name="answer" label="Answer" :value="$faq->answer" rows="4" required />
    <x-admin.input name="ur_question" label="Question in Urdu" :value="$faq->ur_question" dir="rtl" />
    <x-admin.textarea name="ur_answer" label="Answer in Urdu" :value="$faq->ur_answer" rows="3" dir="rtl" />
    <div class="grid gap-4 sm:grid-cols-3">
        <x-admin.input name="sort_order" type="number" label="Order" :value="$faq->sort_order ?? 0" min="0" />
        <x-admin.check name="show_on_home" label="Show on homepage" :checked="$faq->show_on_home" help="General FAQs only" class="pt-6" />
        <x-admin.check name="is_published" label="Published" :checked="$faq->is_published" class="pt-6" />
    </div>
    <div class="flex gap-3"><button class="a-btn">Save FAQ</button></div>
</form>

@if($exists)
    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="mt-6" onsubmit="return confirm('Delete this FAQ?')">@csrf @method('DELETE')<button class="a-btn-danger">Delete FAQ</button></form>
@endif
@endsection
