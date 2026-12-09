@props(['items' => [], 'variant' => 'words', 'speed' => 34, 'reverse' => false])
{{-- CSS-driven seamless marquee: the track is duplicated, the second copy is aria-hidden. --}}
<div {{ $attributes->merge(['class' => 'marquee marquee--'.$variant.($reverse ? ' marquee--reverse' : '')]) }} style="--marquee-duration: {{ $speed }}s" data-marquee>
    @foreach ([false, true] as $clone)
        <ul class="marquee__track" role="list" @if($clone) aria-hidden="true" @endif>
            @foreach ($items as $item)
                <li class="marquee__item">{{ $item }}</li>
                @if ($variant === 'words')<li class="marquee__sep" aria-hidden="true"><x-icon name="sparkle" size="18" /></li>@endif
            @endforeach
        </ul>
    @endforeach
</div>
