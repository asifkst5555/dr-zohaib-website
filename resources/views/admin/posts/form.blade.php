@extends('admin.layout')
@php $p = $post; $exists = $p->exists; $selected = collect(old('procedures', $p->procedures?->pluck('id')->all() ?? []))->map(fn ($v) => (int) $v)->all(); @endphp
@section('title', $exists ? 'Edit article' : 'New article')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <a href="{{ route('admin.posts.index') }}" class="text-sm text-gray-500 hover:underline">← Blog articles</a>
        <h1 class="font-serif text-3xl text-ink">{{ $exists ? $p->title : 'New article' }}</h1>
    </div>
    @if($exists)<a href="{{ $p->url() }}" target="_blank" rel="noopener" class="a-btn-light">{{ $p->is_published ? 'View article ↗' : 'Preview draft ↗' }}</a>@endif
</div>

<form method="POST" action="{{ $exists ? route('admin.posts.update', $p) : route('admin.posts.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3">
    @csrf
    @if($exists) @method('PUT') @endif
    <div class="space-y-6 lg:col-span-2">
        <section class="a-card grid gap-4">
            <x-admin.input name="title" label="Title (the article's H1)" :value="$p->title" required />
            <x-admin.input name="slug" label="URL slug" :value="$p->slug" required help="The article lives at /blog/{slug}. Changing it creates a 301 redirect." />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input name="category" label="Topic" :value="$p->category" list="topics" help="e.g. Joint Replacement, Sports Injuries" />
                <x-admin.input name="author_name" label="Author" :value="$p->author_name" required />
            </div>
            <datalist id="topics"><option>Joint Replacement</option><option>Revision Surgery</option><option>Sports Injuries</option><option>Recovery &amp; Rehabilitation</option><option>Patient FAQs</option><option>International Patients</option></datalist>
            <x-admin.textarea name="excerpt" label="Excerpt (shown on cards)" :value="$p->excerpt" rows="2" />
            <x-admin.textarea name="body" label="Article (Markdown)" :value="$p->body" rows="20" help="## for section headings, - for bullet lists, > for a quote, [text](/treatments/...) for links. Raw HTML is stripped for safety." />
        </section>
        <x-admin.seo :meta="$p->seo" :url="$exists ? $p->url() : null" :fallback-title="$p->title" />
    </div>

    <div class="space-y-6">
        <section class="a-card space-y-4">
            <x-admin.check name="is_published" label="Published" :checked="$p->is_published" />
            <x-admin.input name="published_at" type="datetime-local" label="Publish date" :value="$p->published_at?->format('Y-m-d\TH:i')" help="Set automatically when first published." />
            <x-admin.input name="medically_reviewed_at" type="date" label="Medically reviewed on" :value="$p->medically_reviewed_at?->toDateString()" />
            @if($p->updated_at)<p class="text-xs text-gray-500">Last modified {{ $p->updated_at->format('j M Y, H:i') }}</p>@endif
            <button class="a-btn w-full justify-center">Save article</button>
        </section>
        <section class="a-card">
            <p class="a-label">Related treatments (internal links)</p>
            <div class="max-h-72 space-y-1 overflow-y-auto text-sm">
                @foreach($procedures as $proc)
                    <label class="flex items-center gap-2"><input type="checkbox" name="procedures[]" value="{{ $proc->id }}" class="h-4 w-4" @checked(in_array($proc->id, $selected, true))> {{ $proc->category->title }} › {{ $proc->title }}</label>
                @endforeach
            </div>
        </section>
        <x-admin.image :path="$p->image_path" :alt="$p->image_alt" label="Featured image" />
    </div>
</form>

@if($exists)
    <form method="POST" action="{{ route('admin.posts.destroy', $p) }}" class="mt-8" onsubmit="return confirm('Delete this article permanently?')">
        @csrf @method('DELETE')
        <button class="a-btn-danger">Delete article</button>
    </form>
@endif
@endsection
