@extends('layouts.app')
@section('body_class', 'page-services')
@section('content')
@php
    $core = $services->whereNotIn('slug', ['organic-social-media', 'paid-social-media'])->values();
    $play = $services->whereIn('slug', ['organic-social-media', 'paid-social-media'])->values();
    $capabilities = ['Channel strategy', 'Short-form video', 'Community care', 'Creator partnerships', 'Paid amplification', 'Performance reporting', 'Social listening', 'Content calendars', 'Social-first photography', 'Event coverage', 'Reactive content', 'Motion design'];
    $sectors = $industries->pluck('name')->merge(['B2B', 'DTC', 'Retail', 'Hospitality', 'Outdoor', 'Pet', 'Lifestyle'])->all();
    $tapeTones = ['white', 'tint1', 'secondary', 'white', 'tint1', 'accent', 'white', 'primary'];
@endphp

<section class="services-hero section--deep">
    <div class="container">
        <x-eyebrow tone="light" class="center">Social media marketing services</x-eyebrow>
        <h1 class="services-hero__title">Everything your brand needs to <span class="hl-shadow">belong in the feed</span>, under one roof</h1>
        <p class="services-hero__lede">Hover or tap a card to see what the work includes.<br>Every capability has its own page too.</p>

        <ul class="svc-cards" role="list">
            @foreach ($core as $svc)
                <li>
                    <a href="{{ route('services.show', $svc) }}" class="svc-card" data-reveal>
                        <h2 class="svc-card__title">{{ $svc->nav_title }}</h2>
                        <span class="svc-card__art"><x-media :src="$svc->card_image" width="800" height="1015" :alt="$svc->nav_title.' service illustration'" /></span>
                        <span class="svc-card__reveal">
                            <span>{{ str($svc->summary)->before("\n") }}</span>
                            <span class="svc-card__more">Take a look <x-icon name="arrow-up-right" size="16" /></span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        @if ($play->isNotEmpty())
        <div class="play" data-tabs>
            <x-eyebrow tone="accent" class="center">Pick your lane</x-eyebrow>
            <div class="play__toggle" role="tablist" aria-label="Organic or paid">
                @foreach ($play as $i => $svc)
                    <button type="button" role="tab" class="play__tab" id="pt-{{ $i }}" aria-controls="pp-{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" @if($i) tabindex="-1" @endif data-tab>{{ $svc->category === 'paid' ? 'Paid Social Advertising' : 'Organic Social Media' }}</button>
                @endforeach
            </div>
            @foreach ($play as $i => $svc)
                <div class="play__panel" role="tabpanel" id="pp-{{ $i }}" aria-labelledby="pt-{{ $i }}" data-tab-panel @if($i) hidden @endif>
                    <a href="{{ route('services.show', $svc) }}" class="svc-card svc-card--static">
                        <h2 class="svc-card__title">{{ $svc->nav_title }}</h2>
                        <span class="svc-card__art"><x-media :src="$svc->card_image" width="800" height="1015" :alt="$svc->nav_title.' service illustration'" /></span>
                    </a>
                    <div class="play__copy">
                        <h3>{{ $svc->tagline }}</h3>
                        <p>{{ str($svc->summary)->after("\n\n") }}</p>
                        <ul class="tags" role="list">@foreach ($svc->deliverables ?? [] as $d)<li>{{ $d }}</li>@endforeach</ul>
                        <x-button :href="route('services.show', $svc)" variant="accent">Dive into {{ $svc->nav_title }}</x-button>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
    </div>

    <div class="tapes" aria-label="Capabilities and industries">
        <div class="marquee marquee--tape" style="--marquee-duration: 60s" data-marquee>
            @foreach ([false, true] as $clone)
                <ul class="marquee__track" role="list" @if($clone) aria-hidden="true" @endif>
                    @foreach ($capabilities as $i => $c)<li class="tape tape--{{ $tapeTones[$i % 8] }}">{{ $c }}</li>@endforeach
                </ul>
            @endforeach
        </div>
        <div class="marquee marquee--tape marquee--reverse" style="--marquee-duration: 55s" data-marquee>
            @foreach ([false, true] as $clone)
                <ul class="marquee__track" role="list" @if($clone) aria-hidden="true" @endif>
                    @foreach ($sectors as $i => $c)<li class="tape tape--{{ $tapeTones[($i + 3) % 8] }}">{{ $c }}</li>@endforeach
                </ul>
            @endforeach
        </div>
    </div>
</section>

<x-faq :items="$faqs" eyebrow="Good questions" title="Social media services FAQ" tone="tint" />
<x-cta-section tone="deep" />
@endsection
