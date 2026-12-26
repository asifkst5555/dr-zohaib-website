@extends('admin.layout')
@php use App\Support\Icon; use App\Support\Text; $p = $procedure; $exists = $p->exists; @endphp
@section('title', $exists ? 'Edit '.$p->title : 'New procedure')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <a href="{{ route('admin.procedures.index') }}" class="text-sm text-gray-500 hover:underline">← Procedures</a>
        <h1 class="font-serif text-3xl text-ink">{{ $exists ? $p->title : 'New procedure page' }}</h1>
    </div>
    @if($exists)<a href="{{ $p->url() }}" target="_blank" rel="noopener" class="a-btn-light">{{ $p->is_published ? 'View page ↗' : 'Preview draft ↗' }}</a>@endif
</div>

<div class="mb-6 rounded-xl bg-copper-soft px-4 py-3 text-sm text-ink">
    Medical content should be written or approved by Dr. Zohaib. Sections left empty are hidden on the page; nothing is filled in automatically.
</div>

<form method="POST" action="{{ $exists ? route('admin.procedures.update', $p) : route('admin.procedures.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3">
    @csrf
    @if($exists) @method('PUT') @endif
    <div class="space-y-6 lg:col-span-2">
        <section class="a-card grid gap-4">
            <x-admin.select name="service_category_id" label="Service category" :options="$categories->pluck('title', 'id')->all()" :value="$p->service_category_id" required help="Moving a procedure to another category changes its URL; a 301 redirect is created automatically." />
            <x-admin.input name="title" label="Title" :value="$p->title" required />
            <x-admin.input name="slug" label="URL slug" :value="$p->slug" required help="The page lives at /treatments/{category}/{slug}." />
            <x-admin.input name="h1" label="Primary H1 heading" :value="$p->h1" help="e.g. 'Knee Replacement in Faisalabad'. Defaults to the title." />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input name="urdu_title" label="Urdu title" :value="$p->urdu_title" dir="rtl" />
                <x-admin.select name="icon" label="Icon" :options="array_combine(Icon::names(), Icon::names())" :value="$p->icon" />
            </div>
            <x-admin.input name="kicker" label="Short tagline" :value="$p->kicker" />
            <x-admin.textarea name="summary" label="Summary (page introduction)" :value="$p->summary" rows="3" />
            <x-admin.textarea name="ur_summary" label="Urdu 'In short' box" :value="$p->ur_summary" rows="3" dir="rtl" />
        </section>

        <section class="a-card grid gap-4">
            <h2 class="font-serif text-xl text-ink">Page sections</h2>
            <p class="text-sm text-gray-500">Page about two joints? In the three lists below, start each joint's lines with its name on a line of its own, for example <strong># Knee</strong> and <strong># Shoulder</strong>. Visitors then get a switch between them.</p>
            <x-admin.input name="who_heading" label="'Who may need it' heading" :value="$p->who_heading" />
            <x-admin.textarea name="who_text" label="Who may need it (one per line)" :value="implode("\n", $p->who ?? [])" rows="4" />
            <x-admin.textarea name="options_text" label="Surgical & non-surgical options (one per line: Title | Explanation)" :value="Text::pairsToText($p->options)" rows="5" />
            <x-admin.textarea name="steps_text" label="Procedure & recovery steps (one per line: Title | Explanation)" :value="Text::pairsToText($p->steps)" rows="5" />
            <x-admin.textarea name="risks_text" label="Risks & limitations (one per line)" :value="implode("\n", $p->risks ?? [])" rows="4" help="Required by the content brief before launch. Please write with Dr. Zohaib." />
            <x-admin.textarea name="body" label="Additional content (Markdown, optional)" :value="$p->body" rows="8" help="Use ## for sub-headings (the page H1 is already set). Raw HTML is not allowed." />
            @if($exists)
                <div>
                    <p class="a-label">FAQs on this page</p>
                    <ul class="list-disc pl-5 text-sm">@forelse($p->faqs as $f)<li><a class="underline" href="{{ route('admin.faqs.edit', $f) }}">{{ $f->question }}</a></li>@empty<li class="text-gray-500">None yet.</li>@endforelse</ul>
                    <a class="a-btn-light mt-2" href="{{ route('admin.faqs.create', ['target' => 'procedure:'.$p->id]) }}">+ Add FAQ</a>
                </div>
            @endif
        </section>

        <x-admin.seo :meta="$p->seo" :url="$exists ? $p->url() : null" :fallback-title="$p->title" />
    </div>

    <div class="space-y-6">
        <section class="a-card space-y-4">
            <x-admin.check name="is_published" label="Published" :checked="$p->is_published" help="Drafts are hidden from visitors, menus and the sitemap (admins can preview)." />
            <x-admin.input name="medically_reviewed_at" type="date" label="Medically reviewed on" :value="$p->medically_reviewed_at?->toDateString()" help="Shown on the page as 'Medically reviewed by Dr. Zohaib'. Only set after his approval." />
            <x-admin.input name="sort_order" type="number" label="Order" :value="$p->sort_order ?? 0" min="0" />
            @if($p->updated_at)<p class="text-xs text-gray-500">Last modified {{ $p->updated_at->format('j M Y, H:i') }}</p>@endif
            <button class="a-btn w-full justify-center">Save procedure</button>
        </section>
        <x-admin.image :path="$p->image_path" :alt="$p->image_alt" label="Page image" />
    </div>
</form>

@if($exists)
    <form method="POST" action="{{ route('admin.procedures.destroy', $p) }}" class="mt-8" onsubmit="return confirm('Delete this procedure page permanently?')">
        @csrf @method('DELETE')
        <button class="a-btn-danger">Delete procedure</button>
    </form>
@endif
@endsection
