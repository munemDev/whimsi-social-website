@extends('layouts.app')
@section('body_class', 'page-404')
@section('content')
@php
    app(\App\Services\Seo::class)->set([
        'title' => 'Page Not Found',
        'description' => 'Sorry, this page has wandered off the feed. Head back to the '.brand('name').' homepage, explore our social media services or get in touch with our friendly team.',
    ]);
@endphp
<section class="nf section--deep">
    <div class="container nf__inner">
        <p class="nf__code" aria-hidden="true">404</p>
        <h1 class="display display--shadow">This post got lost in the feed</h1>
        <p>The page you are looking for has moved, been archived or never existed. Let’s get you somewhere useful.</p>
        <div class="center-cta center-cta--row">
            <x-button :href="route('home')" variant="accent">Back to home</x-button>
            <x-button :href="route('services.index')" variant="secondary">Browse services</x-button>
            <x-button :href="route('contact')" variant="secondary">Contact us</x-button>
        </div>
    </div>
</section>
@endsection
