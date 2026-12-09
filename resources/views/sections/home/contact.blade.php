@php $c = content('home.contact'); @endphp
<section class="home-contact section section--primary" id="contact" aria-labelledby="home-contact-title">
    <div class="container home-contact__grid">
        <div class="home-contact__copy">
            <x-eyebrow tone="accent" data-reveal>{{ $c['eyebrow'] }}</x-eyebrow>
            <h2 class="display-mixed" id="home-contact-title" data-reveal>{{ $c['title_1'] }} <span class="ink-shadow">{{ $c['title_2'] }}</span> <span class="ink-shadow">{{ $c['title_3'] }}</span></h2>
            <p class="home-contact__lede" data-reveal>{{ $c['body'] }}</p>
            <x-contact-cards />
        </div>
        <x-contact-form id="home-form" />
    </div>
</section>
