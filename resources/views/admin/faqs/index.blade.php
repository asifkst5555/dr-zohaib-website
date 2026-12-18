@extends('admin.layout')
@section('title', 'FAQs')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="font-serif text-3xl text-ink">FAQs</h1>
    <a href="{{ route('admin.faqs.create') }}" class="a-btn">+ New FAQ</a>
</div>
<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>Question</th><th>Shown on</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        @foreach($faqs as $f)
            <tr>
                <td class="text-ink">{{ $f->question }}@if($f->ur_question)<span class="block text-xs text-gray-500" dir="rtl" lang="ur">{{ $f->ur_question }}</span>@endif</td>
                <td class="text-gray-600">{{ $f->faqable ? class_basename($f->faqable_type) === 'Procedure' ? 'Procedure: '.$f->faqable->title : 'Category: '.$f->faqable->title : 'General'.($f->show_on_home ? ' + homepage' : '') }}</td>
                <td>@if($f->is_published)<span class="a-badge bg-green-100 text-green-800">Published</span>@else<span class="a-badge bg-gray-100 text-gray-700">Hidden</span>@endif</td>
                <td class="whitespace-nowrap text-right"><a class="a-btn-light" href="{{ route('admin.faqs.edit', $f) }}">Edit</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
