@props(['meta' => null, 'url' => null, 'fallbackTitle' => ''])
{{-- Shared SEO panel: every page, category, procedure and article has its own values. --}}
<section class="a-card" x-data="{ t: @js(old('seo.meta_title', $meta?->meta_title ?? '')), d: @js(old('seo.meta_description', $meta?->meta_description ?? '')) }" aria-labelledby="seo-h">
    <h2 id="seo-h" class="mb-1 font-serif text-xl text-ink">Search &amp; sharing (SEO)</h2>
    <p class="mb-5 text-sm text-gray-500">Titles and descriptions must be unique to this page. Leave blank to use the page title{{ $fallbackTitle ? ' ("'.$fallbackTitle.'")' : '' }}.</p>

    @if($url)
        <div class="mb-5 rounded-xl bg-cream p-4" aria-hidden="true">
            <p class="text-xs text-gray-500">Google preview</p>
            <p class="truncate text-sm text-green-800">{{ $url }}</p>
            <p class="truncate text-lg text-blue-800" x-text="t || @js($fallbackTitle.' | Dr. Zohaib Nadeem Sial')"></p>
            <p class="line-clamp-2 text-sm text-gray-600" x-text="d || 'Google will choose a snippet from the page.'"></p>
        </div>
    @endif

    <div class="grid gap-4">
        <div>
            <x-admin.input name="seo[meta_title]" label="SEO title" :value="$meta?->meta_title" maxlength="160" x-model="t" />
            <p class="a-help"><span x-text="t.length"></span> characters (aim for 50–60)</p>
        </div>
        <div>
            <x-admin.textarea name="seo[meta_description]" label="Meta description" :value="$meta?->meta_description" rows="3" maxlength="320" x-model="d" />
            <p class="a-help"><span x-text="d.length"></span> characters (aim for 120–158)</p>
        </div>
        <x-admin.input name="seo[og_title]" label="Social sharing title (optional)" :value="$meta?->og_title" maxlength="160" help="Shown on WhatsApp / Facebook previews. Defaults to the SEO title." />
        <div class="rounded-xl border border-line p-4">
            <p class="a-label">Social sharing image</p>
            @if($meta?->og_image_path)
                <img src="{{ \App\Support\Seo::imageUrl($meta->og_image_path) }}" alt="" class="mb-2 h-24 rounded">
                <label class="mb-2 flex items-center gap-2 text-sm"><input type="checkbox" name="seo_remove_og_image" value="1" class="h-4 w-4"> Remove</label>
            @endif
            <input type="file" name="seo_og_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm" aria-label="Upload social sharing image">
            <p class="a-help">1200 × 630 px recommended. Defaults to the page image, then to Dr. Zohaib's photo (Settings).</p>
            @error('seo_og_image')<p class="a-error">{{ $message }}</p>@enderror
        </div>
        <x-admin.input name="seo[canonical_url]" label="Canonical URL (advanced)" type="url" :value="$meta?->canonical_url" help="Leave blank — the page's own address is used. Only set this if the content officially lives at another URL." />
        <div class="grid gap-3 sm:grid-cols-2">
            <x-admin.check name="seo[robots_index]" label="Allow search engines to index this page" :checked="$meta?->robots_index ?? true" />
            <x-admin.check name="seo[robots_follow]" label="Allow search engines to follow links" :checked="$meta?->robots_follow ?? true" />
        </div>
    </div>
</section>
