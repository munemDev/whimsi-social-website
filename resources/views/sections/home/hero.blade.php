@php
    $h = content('home.hero');
    $videoMp4 = 'assets/videos/hero-showreel.mp4';
    $videoWebm = 'assets/videos/hero-showreel.webm';
    $videoMobile = 'assets/videos/hero-showreel-mobile.mp4';
    $poster = 'assets/images/hero/hero-poster.webp';
    $hasVideo = is_file(public_path($videoMp4));
    $hasPoster = is_file(public_path($poster));
@endphp
<section class="hero section--primary" aria-labelledby="hero-title">
    <div class="container hero__grid">
        <h1 class="hero__title" id="hero-title" data-hero-title>{{ $h['title'] }}</h1>

        <div class="hero__media" data-hero-media>
            <div class="video-frame" data-video>
                @if ($hasVideo)
                    <video class="video-frame__video" autoplay muted loop playsinline preload="metadata"
                           @if($hasPoster) poster="{{ asset($poster) }}" @endif data-video-el aria-label="{{ brand('name') }} showreel: highlights of social media content and community campaigns">
                        @if (is_file(public_path($videoMobile)))<source src="{{ asset($videoMobile) }}" type="video/mp4" media="(max-width: 767px)">@endif
                        @if (is_file(public_path($videoWebm)))<source src="{{ asset($videoWebm) }}" type="video/webm">@endif
                        <source src="{{ asset($videoMp4) }}" type="video/mp4">
                    </video>
                    <div class="video-frame__controls">
                        <button type="button" class="round-btn round-btn--accent" data-video-play aria-label="Pause showreel">
                            <x-icon name="pause" size="16" class="is-playing" /><x-icon name="play" size="16" class="is-paused" />
                        </button>
                        <button type="button" class="round-btn round-btn--accent" data-video-mute aria-label="Unmute showreel">
                            <x-icon name="muted" size="16" class="is-muted" /><x-icon name="sound" size="16" class="is-unmuted" />
                        </button>
                    </div>
                @else
                    <x-media :src="$poster" width="1920" height="1080" alt="{{ brand('name') }} showreel: highlights of social media content and community campaigns" loading="eager" fetchpriority="high" label="HERO-SHOWREEL · poster / video pending" />
                @endif
            </div>
            <div class="hero__socials">
                <x-eyebrow as="span" tone="light">{{ $h['socials_label'] }}</x-eyebrow>
                <x-social-links style="inline" />
            </div>
        </div>

        <div class="hero__copy">
            <x-eyebrow tone="tint" class="hero__kicker">{{ $h['kicker'] }}</x-eyebrow>
            <h2 class="hero__keyword" aria-label="{{ $h['keyword_lead'] }} {{ implode(', ', $h['keywords']) }}">
                <span class="hero__keyword-lead" aria-hidden="true">{{ $h['keyword_lead'] }}</span>
                <span class="rotator" data-rotator aria-hidden="true">
                    @foreach ($h['keywords'] as $i => $word)
                        <span class="rotator__word @if($i === 0) is-active @endif">{{ $word }}</span>
                    @endforeach
                </span>
            </h2>
            <div class="hero__ctas">
                <x-button :href="route('contact')" variant="accent">{{ $h['primary_cta'] }}</x-button>
                <x-button :href="route('work.index')" variant="secondary">{{ $h['secondary_cta'] }}</x-button>
            </div>
        </div>
    </div>
</section>
