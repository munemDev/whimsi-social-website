@extends('layouts.app')
@section('body_class', 'page-service')
@section('content')
<section class="svc-hero section--deep">
    <div class="container svc-hero__grid">
        <div>
            <h1 class="svc-hero__title">{{ $service->title }}</h1>
            <div class="svc-hero__icon"><x-media :src="$service->illustration" width="400" height="400" :alt="$service->nav_title.' icon'" fit="contain" label="icon" /></div>
        </div>
        <div class="svc-hero__copy">
            <p class="svc-hero__tagline">{{ $service->tagline }}</p>
            @foreach (preg_split('/\n\s*\n/', (string) $service->summary) as $para)<p>{{ $para }}</p>@endforeach
        </div>
    </div>
</section>

@if ($nav = $service->navItems())
<nav class="subnav" aria-label="On this page" data-subnav>
    <div class="container">
        <ul class="subnav__list" role="list" data-subnav-list>
            @foreach ($nav as $item)<li><a href="#{{ $item['id'] }}">{{ $item['label'] }}</a></li>@endforeach
        </ul>
    </div>
</nav>
@endif

@foreach ($service->blocks ?? [] as $block)
    @includeIf('services.blocks.'.$block['type'], ['block' => $block])
@endforeach

<x-cta-section tone="primary" />
@endsection
