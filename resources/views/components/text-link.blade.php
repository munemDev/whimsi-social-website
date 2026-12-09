@props(['href', 'tone' => 'brand'])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'text-link text-link--'.$tone]) }}><span>{{ $slot }}</span><x-icon name="arrow-up-right" size="16" /></a>
