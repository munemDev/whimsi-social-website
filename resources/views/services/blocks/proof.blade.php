@if ($caseStudies->isNotEmpty())
<section class="blk-proof section section--white" id="{{ $block['id'] }}">
    <div class="container container--wide">
        <div class="feed__head">
            <div>
                <x-eyebrow tone="brand" data-reveal>{{ $block['eyebrow'] }}</x-eyebrow>
                <h2 class="display" data-reveal>{{ $block['title'] }}</h2>
            </div>
            <span class="pill-link pill-link--static">Scroll for more projects <x-icon name="arrow-right" size="18" /></span>
        </div>
    </div>
    <div class="carousel" data-carousel>
        <div class="carousel__track" data-carousel-track tabindex="0" role="region" aria-label="Related work, scroll horizontally">
            @foreach ($caseStudies as $i => $study)<x-case-card :study="$study" :index="$i" class="carousel__slide" />@endforeach
        </div>
        <div class="container container--wide carousel__ui">
            <div class="carousel__progress" aria-hidden="true">@foreach ($caseStudies as $s)<span data-carousel-dot></span>@endforeach</div>
            <div class="carousel__btns">
                <button type="button" class="round-btn round-btn--tint" data-carousel-prev aria-label="Previous project"><x-icon name="chevron-left" size="22" /></button>
                <button type="button" class="round-btn round-btn--tint" data-carousel-next aria-label="Next project"><x-icon name="chevron-right" size="22" /></button>
            </div>
        </div>
    </div>
    <div class="center-cta center-cta--row">
        <x-button :href="route('work.index')" variant="secondary">Browse all projects</x-button>
        @if ($nextService && $nextService->isNot($service))<x-button :href="route('services.show', $nextService)" variant="secondary">Next service, please</x-button>@endif
        <x-button href="#get-started" variant="accent">Start a conversation</x-button>
    </div>
</section>
@endif
