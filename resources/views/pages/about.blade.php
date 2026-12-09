@extends('layouts.app')
@section('body_class', 'page-about')
@section('content')
<x-page-hero tone="deep" align="center" class="about-hero">
    <x-eyebrow tone="accent">Meet Whimsi</x-eyebrow>
    <h1 class="page-hero__title">The social media team behind <span class="hl-shadow">{{ brand('name') }}</span></h1>
    <p class="page-hero__lede page-hero__lede--accent">Strategists, makers, community managers and media buyers who think the best brands on social behave like good company: interesting, generous and fun to be around.</p>
</x-page-hero>

<section class="about-philo section section--white">
    <div class="container about-philo__grid">
        <div>
            <x-eyebrow tone="brand" data-reveal>How we think</x-eyebrow>
            <h2 class="display" data-reveal>Be good company.</h2>
            <p data-reveal>Feeds reward accounts that add something to people’s day: a laugh, a useful tip, a moment of feeling seen. We help brands become that account by listening before posting, replying like a person and making things worth passing on.</p>
            <p data-reveal>Every program we build starts with real people and ends with a measurable business result. Everything in between is where the whimsy happens.</p>
        </div>
        <div class="about-philo__card" data-reveal>
            <x-media src="assets/images/decorative/about-philosophy.webp" width="900" height="1125" alt="The Whimsi Social team at work on a community-led social media campaign" label="about video still" />
        </div>
    </div>
</section>

<section class="about-letter section section--tint">
    <div class="container container--narrow">
        <x-eyebrow tone="brand" data-reveal>A note from the founder</x-eyebrow>
        <div class="letter" data-reveal>
            <p>Hi there, and thanks for dropping by.</p>
            <p>Whimsi started with a simple frustration: brands with brilliant products and genuine fans were posting into the void and wondering why nobody answered. Social is the only marketing channel where your audience can reply in real time, and the brands that thrive are the ones that make replying worth it.</p>
            <p>So we built a team that genuinely loves that part of the job. If that sounds like the kind of brand you want to be, come and say hello.</p>
            <p class="letter__sign">— Founder name <x-placeholder-badge>Placeholder</x-placeholder-badge></p>
        </div>
    </div>
</section>

<section class="about-social section section--primary">
    <div class="container about-social__inner">
        <h2 class="display display--shadow">Come say hi</h2>
        <p>Follow along for behind-the-scenes moments, small experiments and the occasional spicy opinion.</p>
        <x-social-links class="about-social__links" />
    </div>
</section>

@if ($team->isNotEmpty())
<section class="about-team section section--white">
    <div class="container">
        <x-eyebrow tone="brand" data-reveal>The team</x-eyebrow>
        <h2 class="display" data-reveal>The people in the comments</h2>
        <ul class="team-grid" role="list">
            @foreach ($team as $m)
                <li class="team-card" data-reveal>
                    <x-media :src="$m->photo" width="600" height="750" :alt="$m->name.', '.$m->role.' at '.brand('name')" label="team photo" />
                    <h3>{{ $m->name }} @if($m->is_placeholder)<x-placeholder-badge>Placeholder</x-placeholder-badge>@endif</h3>
                    <p>{{ $m->role }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

<x-cta-section tone="deep" />
@endsection
