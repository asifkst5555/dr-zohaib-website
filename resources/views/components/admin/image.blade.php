@props(['path' => null, 'alt' => null, 'label' => 'Image', 'name' => 'image', 'help' => 'JPG, PNG or WebP up to 5 MB. Saved as an optimized WebP.'])
<div class="rounded-xl border border-line p-4" {{ $attributes }}>
    <p class="a-label">{{ $label }}</p>
    @if($path)
        <img src="{{ \App\Support\Seo::imageUrl($path) }}" alt="" class="mb-3 h-32 w-auto rounded-lg object-cover">
        <label class="mb-3 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_{{ $name }}" value="1" class="h-4 w-4"> Remove this image</label>
    @endif
    <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm" aria-label="Upload {{ strtolower($label) }}">
    <p class="a-help">{{ $help }}</p>
    @error($name)<p class="a-error">{{ $message }}</p>@enderror
    <div class="mt-3">
        <x-admin.input :name="$name.'_alt'" label="Alt text (describe the image for screen readers and Google)" :value="$alt" />
    </div>
</div>
