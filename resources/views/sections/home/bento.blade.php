@php
    $b = content('home.bento');
    $stats = collect($b['stats'])->filter(fn ($s) => show_placeholder($s))->values();
    $recognition = collect($b['recognition'])->filter(fn ($s) => show_placeholder($s))->values();
    $quote = show_placeholder($b['quote']) ? $b['quote'] : null;
@endphp
<div class="bento" data-reveal-group>
    @if ($s = $stats->get(0))
        <div class="bento__card bento__card--primary bento__stat" data-reveal>
            <p class="bento__num"><span class="bento__tilde">{{ $s['prefix'] }}</span>{{ number_format($s['value']) }}<span>{{ $s['suffix'] }}</span></p>
            <x-media class="bento__eye" src="assets/images/decorative/eye-pixel.webp" width="280" height="184" alt="" fit="contain" label="eye" />
            <p class="bento__label">{{ $s['label'] }}</p>
            @if ($s['placeholder'])<x-placeholder-badge />@endif
        </div>
    @endif
    @if ($s = $stats->get(1))
        <div class="bento__card bento__card--accent bento__stat" data-reveal>
            <p class="bento__num"><span class="bento__tilde">{{ $s['prefix'] }}</span><span data-counter data-to="{{ $s['value'] }}">{{ number_format($s['value']) }}</span><span>{{ $s['suffix'] }}</span></p>
            <p class="bento__label">{{ $s['label'] }}</p>
            @if ($s['placeholder'])<x-placeholder-badge />@endif
        </div>
    @endif
    @if ($recognition->isNotEmpty())
        <div class="bento__stack">
            @foreach ($recognition as $r)
                <div class="bento__card bento__card--deep bento__award" data-reveal>
                    <p class="bento__award-title">{{ $r['title'] }}</p>
                    <p>{{ $r['label'] }}</p>
                    @if ($r['placeholder'])<x-placeholder-badge />@endif
                </div>
            @endforeach
        </div>
    @endif

    @if ($industries->isNotEmpty())
        <div class="bento__card bento__card--tint3 bento__industries" data-reveal data-cycler data-interval="2200">
            <h3 class="sr-only">Industries we work in</h3>
            <ul role="list" class="bento__ind-list">
                @foreach ($industries as $i => $ind)
                    <li class="bento__ind @if($i === 0) is-active @endif" data-cycler-item>
                        <x-media :src="$ind->icon" width="500" height="500" alt="" fit="contain" :label="$ind->slug" />
                        <span class="eyebrow">{{ $ind->name }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="dots" aria-hidden="true">@foreach ($industries as $i => $ind)<span class="dot @if($i === 0) is-active @endif" data-cycler-dot></span>@endforeach</div>
        </div>
    @endif

    @if ($quote)
        <figure class="bento__card bento__card--deep bento__quote" data-reveal>
            <blockquote><p>{{ $quote['text'] }}</p></blockquote>
            <x-text-link :href="route('work.index')" tone="accent">{{ $quote['cta'] }}</x-text-link>
            @if ($quote['placeholder'])<x-placeholder-badge />@endif
        </figure>
    @endif

    <div class="bento__stack">
        <div class="bento__card bento__card--tint1 bento__words" data-reveal data-cycler data-interval="1400" aria-label="{{ implode(', ', $b['words']) }}">
            @foreach ($b['words'] as $i => $w)<span class="bento__word @if($i === 0) is-active @endif" data-cycler-item aria-hidden="true">{{ $w }}</span>@endforeach
        </div>
        <div class="bento__card bento__card--primary bento__since" data-reveal>
            <p>{{ $b['since'] }}@if (brand('founded')) since {{ brand('founded') }}@endif</p>
            <img src="{{ asset(brand('logo.mark')) }}" alt="" width="80" height="120" class="bento__mark" loading="lazy">
        </div>
    </div>
</div>
