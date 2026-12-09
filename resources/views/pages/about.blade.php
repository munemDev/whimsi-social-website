@extends('layouts.app')
@section('body_class', 'page-about')
@section('content')
<x-page-hero tone="deep" align="center" class="about-hero">
    <x-eyebrow tone="accent">The collective</x-eyebrow>
    <h1 class="page-hero__title">Welcome to the <span class="hl-shadow">{{ brand('name') }}</span> collective</h1>
    <p class="page-hero__lede page-hero__lede--accent">Strategists, creators, community managers and media buyers who believe the best brands on social act like hosts, not advertisers.</p>
</x-page-hero>

<section class="about-philo section section--white">
    <div class="container about-philo__grid">
        <div>
            <x-eyebrow tone="brand" data-reveal>Our philosophy</x-eyebrow>
            <h2 class="display" data-reveal>Stop broadcasting. Start belonging.</h2>
            <p data-reveal>Feeds reward brands that show up like a member of the community: listening first, replying like a person, and making things people actually want to share. That is the whole idea behind how we work.</p>
            <p data-reveal>Every program we build starts with the audience and ends with a measurable business outcome. The bit in the middle is where we have fun.</p>
        </div>
        <div class="about-philo__card" data-reveal>
            <x-media src="assets/images/decorative/about-philosophy.webp" width="900" height="1125" alt="" label="about video still" />
        </div>
    </div>
</section>

<section class="about-letter section section--tint">
    <div class="container container--narrow">
        <x-eyebrow tone="brand" data-reveal>A note from the founder</x-eyebrow>
        <div class="letter" data-reveal>
            <p>Hello, and thanks for stopping by.</p>
            <p>We started this agency because we kept seeing the same thing: brands with great products and genuine fans, talking at their audience instead of with them. Social is the one channel where people can talk back, and the brands that win are the ones who want them to.</p>
            <p>So we built a team around that idea. If it sounds like the way you want to show up online, we would love to hear from you.</p>
            <p class="letter__sign">— Founder name <x-placeholder-badge>Placeholder</x-placeholder-badge></p>
        </div>
    </div>
</section>

<section class="about-social section section--primary">
    <div class="container about-social__inner">
        <h2 class="display display--shadow">Come say hi</h2>
        <p>Follow along for behind-the-scenes, experiments and the occasional hot take.</p>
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
                    <x-media :src="$m->photo" width="600" height="750" :alt="$m->name" label="team photo" />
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
