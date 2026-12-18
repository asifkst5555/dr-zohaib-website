@props(['name', 'label', 'value' => null, 'type' => 'text', 'help' => null, 'required' => false, 'dir' => null])
@php
    $key = str_replace(['[', ']'], ['.', ''], $name);
    $id = 'f_'.str_replace(['.', '[', ']'], '_', $name);
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="a-label">{{ $label }}@if($required) <span class="text-red-700" aria-hidden="true">*</span>@endif</label>
    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ old($key, $value) }}" class="a-input" @if($dir) dir="{{ $dir }}" lang="ur" @endif
           @required($required) @error($key) aria-invalid="true" aria-describedby="{{ $id }}_err" @enderror {{ $attributes->except('class') }}>
    @if($help)<p class="a-help">{{ $help }}</p>@endif
    @error($key)<p class="a-error" id="{{ $id }}_err">{{ $message }}</p>@enderror
</div>
