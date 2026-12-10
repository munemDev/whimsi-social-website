@props(['variant' => 'primary'])
@php $file = brand('logo.'.$variant); @endphp
<img src="{{ asset($file) }}" alt="{{ brand('name') }}" loading="lazy" {{ $attributes->merge(['class' => 'logo logo--'.$variant]) }}
     width="{{ $variant === 'primary' ? 150 : 180 }}" height="{{ $variant === 'primary' ? 96 : 72 }}">
