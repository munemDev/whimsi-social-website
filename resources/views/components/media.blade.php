@props([
    'src',                 // public path, e.g. assets/images/hero/hero-poster.webp
    'width',               // intrinsic width (px)
    'height',              // intrinsic height (px)
    'alt' => '',
    'loading' => 'lazy',
    'fetchpriority' => null,
    'sizes' => null,
    'fit' => 'cover',
    'label' => null,       // placeholder label override
])
@php
    // Final asset present → real <img>. Missing → neutral placeholder with the
    // exact aspect ratio, so dropping the final file in place needs no code change.
    $exists = $src && is_file(public_path($src));
    $ratio = $width.' / '.$height;
@endphp
@if ($exists)
    <img {{ $attributes->merge(['class' => 'media media--'.$fit]) }}
         src="{{ asset($src) }}" width="{{ $width }}" height="{{ $height }}" alt="{{ $alt }}"
         loading="{{ $loading }}" decoding="async"
         @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
         @if($sizes) sizes="{{ $sizes }}" @endif
         style="aspect-ratio: {{ $ratio }}">
@else
    <span {{ $attributes->merge(['class' => 'media media--placeholder']) }}
          role="img" aria-label="{{ $alt ?: 'Image coming soon' }}"
          style="aspect-ratio: {{ $ratio }}" data-asset="{{ $src }}">
        <span class="media__ph-label">
            <span>{{ $label ?? str(basename($src))->beforeLast('.') }}</span>
            <span>{{ $width }}×{{ $height }}</span>
        </span>
    </span>
@endif
