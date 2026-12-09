@props(['tone' => 'primary'])
@php $c = content('cta_block'); @endphp
<section {{ $attributes->merge(['class' => 'cta-block section section--'.$tone]) }} id="get-started" aria-labelledby="cta-title">
    <div class="container cta-block__grid">
        <div class="cta-block__copy">
            <x-eyebrow tone="accent" data-reveal>{{ $c['eyebrow'] }}</x-eyebrow>
            <h2 class="display display--shadow cta-block__title" id="cta-title" data-reveal>{{ $c['title'] }}</h2>
            <p data-reveal>{{ $c['body'] }}</p>
            <p class="cta-block__hurry" data-reveal>{{ $c['hurry'] }} <a href="tel:{{ brand('contact.phone_href') }}">{{ brand('contact.phone') }}</a></p>
        </div>
        <x-contact-form id="cta-form" />
    </div>
</section>
