@extends('layouts.app')
@section('body_class', 'page-home')
@section('content')
    @include('sections.home.hero')
    @include('sections.home.intro')
    @include('sections.home.logos')
    @include('sections.home.belief')
    @include('sections.home.services')
    <x-marquee :items="content('home.marquee')" class="marquee-band" />
    @include('sections.home.feed')
    @include('sections.home.posts')
    @include('sections.home.testimonials')
    @include('sections.home.help')
    <x-faq :items="$faqs" :eyebrow="content('home.faq.eyebrow')" :title="content('home.faq.title')" tone="tint" />
    @include('sections.home.contact')
@endsection
