@props(['text' => 'Placeholder'])
<span {{ $attributes->merge(['class' => 'ph-badge']) }} title="Development placeholder — replace with verified content before launch">{{ $text }}</span>
