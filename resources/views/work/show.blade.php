@extends('layouts.app')
@section('body_class', 'page-case')
@section('content')
<section class="case-hero section--deep">
    <div class="container case-hero__grid">
        <div>
            <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('work.index') }}">Work</a> <span aria-hidden="true">/</span> <span>{{ $study->client_name }}</span></nav>
            @if ($study->is_concept)<x-concept-badge />@endif
            <p class="eyebrow eyebrow--accent">{{ $study->industry }}</p>
            <h1 class="case-hero__title">{{ $study->title }}</h1>
            <p class="case-hero__lede">{{ $study->summary }}</p>
            @if ($services->isNotEmpty())
                <ul class="tags tags--light" role="list">@foreach ($services as $s)<li><a href="{{ route('services.show', $s) }}">{{ $s->nav_title }}</a></li>@endforeach</ul>
            @endif
        </div>
        <div class="case-hero__art"><x-media :src="$study->hero_image" width="1200" height="900" :alt="$study->client_name.' social media campaign key visual'" loading="eager" fetchpriority="high" /></div>
    </div>
</section>

<section class="case-body section section--white">
    <div class="container case-body__grid">
        @foreach (['The challenge' => $study->challenge, 'Our strategy' => $study->strategy, 'The execution' => $study->execution] as $label => $text)
            @if ($text)
                <div class="case-body__row" data-reveal>
                    <h2 class="case-body__label">{{ $label }}</h2>
                    <p>{{ $text }}</p>
                </div>
            @endif
        @endforeach
    </div>
</section>

@if ($study->media->isNotEmpty())
<section class="case-gallery section section--tint" aria-label="Project gallery">
    <div class="container case-gallery__grid">
        @foreach ($study->media as $m)
            <figure data-reveal>
                <x-media :src="$m->path" width="900" height="1125" :alt="$m->alt ?? ''" />
                @if ($m->caption)<figcaption>{{ $m->caption }}</figcaption>@endif
            </figure>
        @endforeach
    </div>
</section>
@endif

@if ($study->results)
<section class="case-results section section--primary">
    <div class="container">
        <x-eyebrow tone="accent">{{ $study->resultsHeading() }}</x-eyebrow>
        @if ($study->is_concept)<p class="case-results__note">This is a concept project. The figures below are planning targets, not reported outcomes.</p>@endif
        <ul class="case-results__grid" role="list">
            @foreach ($study->results as $r)
                <li class="result-card" data-reveal><strong>{{ $r['value'] }}</strong><span>{{ $r['label'] }}</span></li>
            @endforeach
        </ul>
    </div>
</section>
@endif

@if ($related->isNotEmpty())
<section class="case-related section section--white">
    <div class="container">
        <h2 class="display">Keep exploring</h2>
        <div class="related-grid">
            @foreach ($related as $i => $r)<x-case-card :study="$r" :index="$i" />@endforeach
        </div>
        <div class="center-cta"><x-button :href="route('work.index')" variant="secondary">Browse all projects</x-button></div>
    </div>
</section>
@endif

<x-cta-section tone="deep" />
@endsection
