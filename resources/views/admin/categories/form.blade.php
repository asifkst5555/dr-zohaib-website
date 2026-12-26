@extends('admin.layout')
@php use App\Support\Icon; use App\Support\Text; $c = $category; $exists = $c->exists; @endphp
@section('title', $exists ? 'Edit '.$c->title : 'New category')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500 hover:underline">← Service categories</a>
        <h1 class="font-serif text-3xl text-ink">{{ $exists ? $c->title : 'New service category' }}</h1>
    </div>
    @if($exists)<a href="{{ $c->url() }}{{ $c->is_published ? '' : '?preview=1' }}" target="_blank" rel="noopener" class="a-btn-light">View page ↗</a>@endif
</div>

<form method="POST" action="{{ $exists ? route('admin.categories.update', $c) : route('admin.categories.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3">
    @csrf
    @if($exists) @method('PUT') @endif
    <div class="space-y-6 lg:col-span-2">
        <section class="a-card grid gap-4">
            <x-admin.input name="title" label="Title" :value="$c->title" required />
            <x-admin.input name="slug" label="URL slug" :value="$c->slug" required help="Lowercase letters, numbers and hyphens. The page lives at /treatments/{slug}. Changing it creates a 301 redirect automatically." />
            <x-admin.input name="h1" label="Primary H1 heading" :value="$c->h1" help="The main heading on the page. Defaults to the title." />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input name="urdu_title" label="Urdu title" :value="$c->urdu_title" dir="rtl" />
                <x-admin.select name="icon" label="Icon" :options="array_combine(Icon::names(), Icon::names())" :value="$c->icon" />
            </div>
            <x-admin.input name="kicker" label="Short tagline" :value="$c->kicker" />
            <x-admin.textarea name="summary" label="Card summary (homepage & treatments page)" :value="$c->summary" rows="2" />
            <x-admin.textarea name="intro" label="Page introduction" :value="$c->intro" rows="3" />
            <x-admin.textarea name="ur_summary" label="Urdu 'In short' box" :value="$c->ur_summary" rows="3" dir="rtl" />
        </section>
        <section class="a-card grid gap-4">
            <h2 class="font-serif text-xl text-ink">Page sections <span class="text-sm font-sans text-gray-500">(leave empty to hide a section)</span></h2>
            <x-admin.textarea name="groups_text" label="Treatment groups" :value="Text::groupsToText($c->treatment_groups)" rows="10" help="Start a group with # Title | icon | Text. Add its treatments below it, one per line: Title | Text | link (category/procedure, or category/procedure#section) | icon. Leave the link empty when the treatment has no detailed section: the card then shows no Read more button. When filled in, this replaces the plain list of treatment pages." />
            <x-admin.input name="who_heading" label="'Who should get checked' heading" :value="$c->who_heading" />
            <x-admin.textarea name="who_text" label="'Who should get checked' list (one per line)" :value="implode("\n", $c->who ?? [])" rows="4" />
            <x-admin.textarea name="options_text" label="Treatment options (one per line: Title | Explanation)" :value="Text::pairsToText($c->options)" rows="5" />
            <x-admin.textarea name="steps_text" label="What to expect steps (one per line: Title | Explanation)" :value="Text::pairsToText($c->steps)" rows="5" />
            @if($exists)<p class="text-sm text-gray-500">FAQs for this page are managed in <a class="underline" href="{{ route('admin.faqs.create', ['target' => 'servicecategory:'.$c->id]) }}">FAQs → add for this category</a>.</p>@endif
        </section>
        <x-admin.seo :meta="$c->seo" :url="$exists ? $c->url() : url('/treatments/your-slug')" :fallback-title="$c->title" />
    </div>

    <div class="space-y-6">
        <section class="a-card space-y-4">
            <x-admin.check name="is_published" label="Published" :checked="$c->is_published" help="Drafts are hidden from visitors, menus and the sitemap." />
            <x-admin.check name="is_featured" label="Main specialty (highlighted card)" :checked="$c->is_featured" />
            <x-admin.input name="sort_order" type="number" label="Order" :value="$c->sort_order ?? 0" min="0" />
            @if($c->updated_at)<p class="text-xs text-gray-500">Last modified {{ $c->updated_at->format('j M Y, H:i') }}</p>@endif
            <button class="a-btn w-full justify-center">Save category</button>
        </section>
        <x-admin.image :path="$c->image_path" :alt="$c->image_alt" label="Page image" />
        @if($exists && $c->procedures->isNotEmpty())
            <section class="a-card">
                <h2 class="mb-2 font-serif text-lg text-ink">Procedures</h2>
                <ul class="space-y-1 text-sm">@foreach($c->procedures as $p)<li><a class="underline" href="{{ route('admin.procedures.edit', $p) }}">{{ $p->title }}</a> @unless($p->is_published)<span class="text-gray-500">(draft)</span>@endunless</li>@endforeach</ul>
                <a class="a-btn-light mt-3" href="{{ route('admin.procedures.create', ['category' => $c->id]) }}">+ Add procedure</a>
            </section>
        @endif
    </div>
</form>

@if($exists)
    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="mt-8" onsubmit="return confirm('Delete this category permanently?')">
        @csrf @method('DELETE')
        <button class="a-btn-danger">Delete category</button>
    </form>
@endif
@endsection
