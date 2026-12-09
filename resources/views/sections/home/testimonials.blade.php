@php $c = content('home.testimonials'); @endphp
@if ($testimonials->isNotEmpty())
<section class="testimonials section section--deep" aria-labelledby="testimonials-title" data-tabs data-autoplay="7000">
    <div class="container container--narrow">
        <x-eyebrow tone="accent" class="center" data-reveal>{{ $c['eyebrow'] }}</x-eyebrow>
        <h2 class="display center" id="testimonials-title" data-reveal>{{ $c['title'] }}</h2>
        <p class="center testimonials__intro" data-reveal>{{ $c['body'] }}</p>

        <div class="testimonials__tabs" role="tablist" aria-label="Client testimonials">
            @foreach ($testimonials as $i => $t)
                <button type="button" role="tab" id="tt-{{ $i }}" aria-controls="tp-{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" @if($i) tabindex="-1" @endif class="testimonials__tab" data-tab>
                    <span class="testimonials__logo"><x-media :src="$t->logo" width="120" height="120" alt="" fit="contain" label="logo" /></span>
                    <span>{{ $t->company }}</span>
                </button>
            @endforeach
        </div>

        <div class="testimonials__card">
            <div class="testimonials__bars" aria-hidden="true">@foreach ($testimonials as $i => $t)<span data-tab-bar><i></i></span>@endforeach</div>
            @foreach ($testimonials as $i => $t)
                <figure class="testimonials__panel" role="tabpanel" id="tp-{{ $i }}" aria-labelledby="tt-{{ $i }}" data-tab-panel @if($i) hidden @endif>
                    <div class="testimonials__main">
                        <x-icon name="quote" size="40" class="testimonials__q" />
                        <blockquote><p>{{ $t->quote }}</p></blockquote>
                        <figcaption class="testimonials__author">
                            <span class="testimonials__avatar"><x-media :src="$t->logo" width="120" height="120" alt="" fit="contain" label="logo" /></span>
                            <span><strong>{{ $t->author_name }}</strong>{{ $t->author_title }}, {{ $t->company }}</span>
                        </figcaption>
                        @if ($t->is_placeholder)<x-placeholder-badge />@endif
                    </div>
                    @if ($t->result_value)
                        <div class="testimonials__side">
                            <div class="result-card">
                                <p class="eyebrow">Result</p>
                                <p class="result-card__value">{{ $t->result_value }}</p>
                                <p class="result-card__label">{{ $t->result_label }}</p>
                            </div>
                            @if ($t->platform)
                                <p class="platform-chip"><x-icon :name="strtolower($t->platform)" size="20" />{{ $t->platform }}</p>
                            @endif
                        </div>
                    @endif
                </figure>
            @endforeach
        </div>

        <div class="testimonials__nav">
            <button type="button" class="round-btn round-btn--ghost" data-tab-prev aria-label="Previous testimonial"><x-icon name="arrow-left" size="20" /></button>
            <button type="button" class="round-btn round-btn--ghost" data-tab-next aria-label="Next testimonial"><x-icon name="arrow-right" size="20" /></button>
        </div>
    </div>
</section>
@endif
