@extends('layouts.app')
@section('body_class', 'page-work')
@section('content')
<x-page-hero tone="deep" align="center" class="work-hero">
    <x-eyebrow tone="accent">Social media case studies</x-eyebrow>
    <h1 class="page-hero__title">Ideas that got people <span class="hl-shadow">talking</span></h1>
    <p class="page-hero__lede">How we size up the problem, what we make and how we measure it. Projects marked “Concept” are illustrative programs; their numbers are targets, not reported results.</p>
</x-page-hero>

<div class="work-feed" data-work-feed>
    @foreach ($caseStudies as $i => $study)
        <article class="work-item section {{ $i % 2 ? 'section--tint' : 'section--white' }}" id="{{ $study->slug }}" aria-labelledby="{{ $study->slug }}-title">
            <div class="container work-item__grid">
                <div class="work-item__copy">
                    @if ($study->is_concept)<x-concept-badge />@endif
                    <div class="work-item__brand">
                        <span class="work-item__logo"><x-media :src="$study->logo" width="160" height="160" :alt="$study->client_name.' logo'" fit="contain" label="logo" /></span>
                        <p class="eyebrow eyebrow--brand">{{ $study->industry }}</p>
                    </div>
                    <h2 class="work-item__title" id="{{ $study->slug }}-title">{{ $study->title }}</h2>
                    <h3 class="work-item__label">The challenge</h3>
                    <p>{{ $study->challenge }}</p>
                    <h3 class="work-item__label">Our perspective</h3>
                    <p>{{ $study->strategy }}</p>
                    @if ($study->results)
                        <p class="work-item__label">{{ $study->resultsHeading() }}</p>
                        <ul class="chips" role="list">
                            @foreach ($study->results as $r)<li class="chip"><strong>{{ $r['value'] }}</strong> {{ $r['label'] }}</li>@endforeach
                        </ul>
                    @endif
                    <x-button :href="route('work.show', $study)" variant="primary" icon="arrow-right">Dig into the project</x-button>
                </div>
                <div class="work-item__phone">
                    <div class="phone">
                        <x-media :src="$study->video_poster" width="720" height="1280" :alt="$study->client_name.' social feed shown on a phone'" label="phone mockup" />
                    </div>
                </div>
            </div>
        </article>
    @endforeach
</div>

<x-cta-section tone="primary" />
@endsection
