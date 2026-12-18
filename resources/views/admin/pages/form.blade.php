@extends('admin.layout')
@section('title', 'Edit '.$page->title)
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <a href="{{ route('admin.pages.index') }}" class="text-sm text-gray-500 hover:underline">← Pages</a>
        <h1 class="font-serif text-3xl text-ink">{{ $page->title }}</h1>
    </div>
    <a href="{{ $page->url() }}" target="_blank" rel="noopener" class="a-btn-light">View page ↗</a>
</div>

<form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3">
    @csrf @method('PUT')
    <div class="space-y-6 lg:col-span-2">
        <section class="a-card grid gap-4">
            <x-admin.input name="title" label="Page name (used in menus & breadcrumbs)" :value="$page->title" required />
            @if($page->hasFixedSlug())
                <div><p class="a-label">URL</p><p class="text-gray-600">{{ $page->publicPath() }} <span class="text-xs">(fixed by the site structure)</span></p></div>
            @else
                <x-admin.input name="slug" label="URL slug" :value="$page->slug" required help="Changing it creates a 301 redirect from the old address automatically." />
            @endif
            <x-admin.input name="h1" label="Primary H1 heading" :value="$page->h1" required />
            @if($page->key !== 'home')
                <x-admin.textarea name="intro" label="Introduction" :value="$page->intro" rows="3" />
            @endif
            @if($page->key === 'about')
                <x-admin.textarea name="content[message]" label="Personal message from Dr. Zohaib (one paragraph per line)" :value="$page->block('message')" rows="8"
                                  help="In his own words only. The section is hidden while this is empty." />
            @endif
        </section>

        @if($homeFields)
            @foreach($homeFields as $group => $def)
                <details class="a-card" @if($loop->first) open @endif>
                    <summary class="cursor-pointer font-serif text-xl text-ink">{{ $def['label'] }}</summary>
                    <div class="mt-4 grid gap-4">
                        @foreach($def['fields'] as $field => [$label, $type, $default])
                            @php $name = "content[$group][$field]"; $value = $page->block("$group.$field", $default); $rtl = str_contains(strtolower($label), 'urdu') && $type === 'text'; @endphp
                            @if($type === 'image')
                                <div class="rounded-xl border border-line p-4">
                                    <p class="a-label">{{ $label }}</p>
                                    @if($value)
                                        <img src="{{ \App\Support\Seo::imageUrl($value) }}" alt="" class="mb-2 h-28 rounded object-cover">
                                        <label class="mb-2 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_block_image[{{ $group }}][{{ $field }}]" value="1" class="h-4 w-4"> Remove</label>
                                    @endif
                                    <input type="file" name="block_image[{{ $group }}][{{ $field }}]" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm" aria-label="Upload {{ $label }}">
                                    @error("block_image.$group.$field")<p class="a-error">{{ $message }}</p>@enderror
                                </div>
                            @elseif($type === 'text')
                                <x-admin.input :name="$name" :label="$label" :value="$value" :dir="$rtl ? 'rtl' : null" />
                            @else
                                <x-admin.textarea :name="$name" :label="$label" :value="$value" :rows="$type === 'lines' ? 6 : 3" />
                            @endif
                        @endforeach
                    </div>
                </details>
            @endforeach
        @endif

        <x-admin.seo :meta="$page->seo" :url="$page->url()" :fallback-title="$page->title" />
    </div>

    <div class="space-y-6">
        <section class="a-card space-y-4">
            @if($page->key !== 'home')
                <x-admin.check name="is_published" label="Published" :checked="$page->is_published" />
            @endif
            <p class="text-xs text-gray-500">Last modified {{ $page->updated_at?->format('j M Y, H:i') }}</p>
            <button class="a-btn w-full justify-center">Save page</button>
        </section>
        <x-admin.image :path="$page->image_path" :alt="$page->image_alt" :label="$page->key === 'home' ? 'Hero photo' : 'Page image'" />
    </div>
</form>
@endsection
