@props(['href' => null, 'variant' => 'accent', 'size' => 'md', 'type' => 'button', 'icon' => null])
@php $classes = "btn btn--{$variant} btn--{$size}"; @endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}><span>{{ $slot }}</span>@if($icon)<x-icon :name="$icon" size="18" />@endif</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}><span>{{ $slot }}</span>@if($icon)<x-icon :name="$icon" size="18" />@endif</button>
@endif
