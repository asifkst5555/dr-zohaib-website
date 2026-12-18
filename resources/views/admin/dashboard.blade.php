@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<h1 class="mb-6 font-serif text-3xl text-ink">Dashboard</h1>

<div class="mb-8 grid gap-4 sm:grid-cols-3">
    <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="a-card hover:border-ink">
        <p class="text-sm text-gray-500">New callback requests</p><p class="font-serif text-4xl text-ink">{{ $newEnquiries }}</p>
    </a>
    <a href="{{ route('admin.procedures.index') }}" class="a-card hover:border-ink">
        <p class="text-sm text-gray-500">Draft procedure pages</p><p class="font-serif text-4xl text-ink">{{ $drafts->count() }}</p>
    </a>
    <a href="{{ route('admin.testimonials.index') }}" class="a-card hover:border-ink">
        <p class="text-sm text-gray-500">Testimonials awaiting approval</p><p class="font-serif text-4xl text-ink">{{ $pendingTestimonials }}</p>
    </a>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="a-card">
        <h2 class="mb-3 font-serif text-xl text-ink">Latest inquiries</h2>
        @forelse($recent as $e)
            <a href="{{ route('admin.enquiries.show', $e) }}" class="flex justify-between border-b border-line py-2 last:border-0 hover:text-copper">
                <span><strong>{{ $e->name }}</strong> · {{ $e->typeLabel() }}</span>
                <span class="text-sm text-gray-500">{{ $e->created_at->diffForHumans() }}</span>
            </a>
        @empty
            <p class="text-gray-500">No inquiries yet.</p>
        @endforelse
    </section>

    <section class="a-card">
        <h2 class="mb-1 font-serif text-xl text-ink">Content waiting for Dr. Zohaib</h2>
        <p class="mb-3 text-sm text-gray-500">Medical content should be reviewed before (or soon after) publishing. Set the "medically reviewed" date once approved.</p>
        @if($unreviewed->isNotEmpty())
            <p class="text-sm font-semibold text-ink">Published, not yet marked as reviewed</p>
            <ul class="mb-4 list-disc pl-5">@foreach($unreviewed as $p)<li><a class="underline" href="{{ route('admin.procedures.edit', $p) }}">{{ $p->category->title }} › {{ $p->title }}</a></li>@endforeach</ul>
        @endif
        @if($drafts->isNotEmpty())
            <p class="text-sm font-semibold text-ink">Draft procedure pages (need content)</p>
            <ul class="mb-4 list-disc pl-5">@foreach($drafts as $p)<li><a class="underline" href="{{ route('admin.procedures.edit', $p) }}">{{ $p->category->title }} › {{ $p->title }}</a></li>@endforeach</ul>
        @endif
        @if($draftPosts->isNotEmpty())
            <p class="text-sm font-semibold text-ink">Draft articles</p>
            <ul class="list-disc pl-5">@foreach($draftPosts as $p)<li><a class="underline" href="{{ route('admin.posts.edit', $p) }}">{{ $p->title }}</a></li>@endforeach</ul>
        @endif
    </section>
</div>
@endsection
