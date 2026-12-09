@php $c = content('home.belief'); @endphp
<section class="belief section section--white" aria-labelledby="belief-title">
    <div class="container">
        <x-eyebrow tone="brand" data-reveal>{{ $c['eyebrow'] }}</x-eyebrow>
        <h2 class="display belief__title" id="belief-title" data-reveal>{{ $c['title_lead'] }} <span class="belief__hl">{{ $c['title_highlight'] }}</span></h2>
        <p class="belief__lede" data-reveal>{!! $c['lede_html'] !!}</p>
        @foreach ($c['body'] as $p)<p class="belief__body" data-reveal>{{ $p }}</p>@endforeach
        <p class="belief__body" data-reveal>{!! $c['closer_html'] !!}</p>
        <x-text-link :href="route('about')" data-reveal>{{ $c['cta'] }}</x-text-link>

        @include('sections.home.bento')
    </div>
</section>
