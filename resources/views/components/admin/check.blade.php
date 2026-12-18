@props(['name', 'label', 'checked' => false, 'help' => null])
@php $key = str_replace(['[', ']'], ['.', ''], $name); $id = 'f_'.str_replace(['.', '[', ']'], '_', $name); @endphp
<div {{ $attributes->only('class') }}>
    <input type="hidden" name="{{ $name }}" value="0">
    <label for="{{ $id }}" class="flex items-start gap-3">
        <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" class="mt-1 h-5 w-5 accent-[#0B2259]" @checked(old($key, $checked))>
        <span><span class="font-semibold text-ink">{{ $label }}</span>@if($help)<span class="block text-xs text-gray-500">{{ $help }}</span>@endif</span>
    </label>
    @error($key)<p class="a-error">{{ $message }}</p>@enderror
</div>
