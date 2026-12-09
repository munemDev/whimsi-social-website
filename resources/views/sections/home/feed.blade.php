@php $c = content('home.feed'); @endphp
@if ($caseStudies->isNotEmpty())
<section class="feed section section--white" aria-labelledby="feed-title">
    <div class="container container--wide">
        <div class="feed__head">
            <div>
                <x-eyebrow tone="brand" data-reveal>{{ $c['eyebrow'] }}</x-eyebrow>
                <h2 class="display feed__title" id="feed-title" data-reveal>{{ $c['title'] }}</h2>
                <p data-reveal>{{ $c['body_1'] }}<br>{{ $c['body_2'] }}</p>
            </div>
            <a href="{{ route('work.index') }}" class="pill-link" data-carousel-hint>{{ $c['swipe'] }} <x-icon name="arrow-right" size="18" /></a>
        </div>
    </div>

    <div class="carousel" data-carousel>
        <div class="carousel__track" data-carousel-track tabindex="0" role="region" aria-label="Featured work, scroll horizontally">
            @foreach ($caseStudies as $i => $study)
                <x-case-card :study="$study" :index="$i" class="carousel__slide" />
            @endforeach
        </div>
        <div class="container container--wide carousel__ui">
            <div class="carousel__progress" aria-hidden="true">@foreach ($caseStudies as $s)<span data-carousel-dot></span>@endforeach</div>
            <div class="carousel__btns">
                <button type="button" class="round-btn round-btn--tint" data-carousel-prev aria-label="Previous project"><x-icon name="chevron-left" size="22" /></button>
                <button type="button" class="round-btn round-btn--tint" data-carousel-next aria-label="Next project"><x-icon name="chevron-right" size="22" /></button>
            </div>
        </div>
    </div>

    <div class="center-cta"><x-button :href="route('work.index')" variant="accent">{{ $c['cta'] }}</x-button></div>
</section>
@endif
