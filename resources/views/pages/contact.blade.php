@extends('layouts.app')
@section('body_class', 'page-contact')
@section('content')
@php
    $next = [
        ['title' => 'We read it', 'body' => 'A senior strategist (not a bot) reviews your note and any links you shared.'],
        ['title' => 'We reply', 'body' => 'Within one business day you get an honest first take and a few times to talk.'],
        ['title' => 'We talk', 'body' => 'A 30-minute call about your goals, audience and what is or is not working today.'],
        ['title' => 'We propose', 'body' => 'If we are a fit, you get a clear plan with scope, timeline and pricing. No pressure if not.'],
    ];
@endphp
<section class="contact-hero section section--primary" id="get-started">
    <div class="container cta-block__grid">
        <div class="cta-block__copy">
            <x-eyebrow tone="accent">Contact Whimsi Social</x-eyebrow>
            <h1 class="display display--shadow">Let’s talk about your socials</h1>
            <p>Tell us a little about your brand, your audience and what you want social media to do for you. Fields marked with an asterisk are required.</p>
            <x-contact-cards class="contact-hero__cards" />
        </div>
        <x-contact-form id="contact-form" />
    </div>
</section>

<section class="next-steps section section--deep">
    <div class="container">
        <x-eyebrow tone="accent" data-reveal>What happens next</x-eyebrow>
        <h2 class="display display--shadow" data-reveal>From hello to plan in four steps</h2>
        <ol class="num-cards num-cards--four" role="list">
            @foreach ($next as $i => $step)
                <li class="num-card num-card--light" data-reveal>
                    <span class="stack__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['body'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<x-faq :items="$faqs" title="Before you reach out" tone="tint" />
@endsection
