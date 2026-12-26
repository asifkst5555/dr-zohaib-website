{{-- Opens one joint's part of a section; the caller closes the div --}}
@php $partId = \Illuminate\Support\Str::slug($name); @endphp
@if($name !== '')
<div @class(['pt', 'is-active' => $partId === $partIds[0]]) :class="{ 'is-active': part === @js($partId) }"><p class="pt-name">{{ $name }}</p>
@else
<div>
@endif
