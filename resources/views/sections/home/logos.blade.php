@php
    $logos = collect(content('home.logos.items'))->filter(fn ($l) => show_placeholder($l))->values();
@endphp
@if ($logos->isNotEmpty())
<section class="logos" aria-label="{{ content('home.logos.label') }}">
    <h2 class="sr-only">{{ content('home.logos.label') }}</h2>
    <div class="marquee marquee--logos" style="--marquee-duration: 40s" data-marquee>
        @foreach ([false, true] as $clone)
            <ul class="marquee__track" role="list" @if($clone) aria-hidden="true" @endif>
                @foreach ($logos as $logo)
                    <li class="marquee__item logos__item">
                        @if (is_file(public_path($logo['file'])))
                            <img src="{{ asset($logo['file']) }}" alt="{{ $clone ? '' : $logo['name'] }}" height="60" width="140" loading="lazy">
                        @else
                            <span class="logos__ph">{{ $logo['name'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
    @if ($logos->contains('placeholder', true))<x-placeholder-badge class="logos__badge" text="Placeholder logos" />@endif
</section>
@endif
