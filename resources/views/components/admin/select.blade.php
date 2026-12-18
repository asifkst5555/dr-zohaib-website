@props(['name', 'label', 'options' => [], 'value' => null, 'help' => null, 'required' => false])
@php $key = str_replace(['[', ']'], ['.', ''], $name); $id = 'f_'.str_replace(['.', '[', ']'], '_', $name); $current = (string) old($key, $value); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="a-label">{{ $label }}</label>
    <select id="{{ $id }}" name="{{ $name }}" class="a-input" @required($required)>
        @foreach($options as $v => $l)<option value="{{ $v }}" @selected($current === (string) $v)>{{ $l }}</option>@endforeach
    </select>
    @if($help)<p class="a-help">{{ $help }}</p>@endif
    @error($key)<p class="a-error">{{ $message }}</p>@enderror
</div>
