@props(['name', 'label', 'value' => null, 'rows' => 4, 'help' => null, 'required' => false, 'dir' => null])
@php
    $key = str_replace(['[', ']'], ['.', ''], $name);
    $id = 'f_'.str_replace(['.', '[', ']'], '_', $name);
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="a-label">{{ $label }}@if($required) <span class="text-red-700" aria-hidden="true">*</span>@endif</label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" class="a-input" @if($dir) dir="{{ $dir }}" lang="ur" @endif
              @required($required) @error($key) aria-invalid="true" @enderror {{ $attributes->except('class') }}>{{ old($key, $value) }}</textarea>
    @if($help)<p class="a-help">{{ $help }}</p>@endif
    @error($key)<p class="a-error">{{ $message }}</p>@enderror
</div>
