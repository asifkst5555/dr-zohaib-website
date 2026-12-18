@props(['items' => []])
@if(count($items) > 1)
    <nav class="crumbs" aria-label="Breadcrumb">
        <ol>
            @foreach($items as [$label, $url])
                <li>
                    @if($url && ! $loop->last)
                        <a href="{{ $url }}">{{ $label }}</a>
                    @else
                        <span aria-current="page">{{ $label }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
