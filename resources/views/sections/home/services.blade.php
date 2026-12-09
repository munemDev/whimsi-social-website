@php $c = content('home.services'); $tones = ['tint1', 'secondary', 'mid', 'secondary', 'tint1']; @endphp
<section class="home-services section section--primary" aria-labelledby="services-title">
    <div class="container">
        <div class="split-head">
            <div>
                <x-eyebrow tone="accent" data-reveal>{{ $c['eyebrow'] }}</x-eyebrow>
                <h2 class="display display--shadow" id="services-title" data-reveal>{{ $c['title_1'] }}<br>{{ $c['title_2'] }}</h2>
            </div>
            <p class="split-head__aside" data-reveal>{{ $c['body'] }}</p>
        </div>

        <div class="svc-acc" data-accordion data-accordion-single>
            @foreach ($services as $i => $svc)
                @php $pid = 'svc-'.$svc->slug; @endphp
                <div class="svc-acc__item svc-acc__item--{{ $tones[$i % count($tones)] }} @if($i === 0) is-open @endif" data-accordion-item>
                    <h3 class="svc-acc__head">
                        <button type="button" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="{{ $pid }}" id="{{ $pid }}-btn" data-accordion-trigger>
                            <x-icon :name="$svc->icon ?? 'sparkle'" size="26" class="svc-acc__icon" />
                            <span class="svc-acc__title">{{ $svc->short_title }}</span>
                            <span class="svc-acc__pm" aria-hidden="true"></span>
                        </button>
                    </h3>
                    <div class="svc-acc__panel" id="{{ $pid }}" role="region" aria-labelledby="{{ $pid }}-btn" data-accordion-panel @if($i !== 0) hidden @endif>
                        <div class="svc-acc__body">
                            <div class="svc-acc__copy">
                                <h4 class="svc-acc__tagline">{{ $svc->tagline }}</h4>
                                <p>{{ str($svc->summary)->before("\n") }}</p>
                                <ul class="tags" role="list">@foreach ($svc->deliverables ?? [] as $d)<li>{{ $d }}</li>@endforeach</ul>
                                <x-text-link :href="route('services.show', $svc)">Explore {{ str($svc->nav_title)->replace(['Social Media ', 'Marketing'], '')->trim() }}</x-text-link>
                            </div>
                            <div class="svc-acc__art"><x-media :src="$svc->card_image" width="800" height="1015" :alt="$svc->short_title.' illustration'" /></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="center-cta"><x-button :href="route('services.index')" variant="accent">{{ $c['cta'] }}</x-button></div>
    </div>
</section>
