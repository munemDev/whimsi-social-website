@php $c = content('home.intro'); @endphp
<section class="intro section--primary" aria-label="Who we are">
    <div class="container">
        <div class="intro__cols">
            <p data-reveal>{{ $c['left'] }}</p>
            <p data-reveal>{{ $c['right'] }}</p>
        </div>
        <p class="intro__tagline" data-reveal>
            <span>{{ $c['tagline_1'] }}</span>
            <span class="intro__tagline-shadow">{{ $c['tagline_2'] }}</span>
        </p>
    </div>
</section>
