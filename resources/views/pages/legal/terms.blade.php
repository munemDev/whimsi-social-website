@extends('layouts.app')
@section('body_class', 'page-legal')
@section('content')
<x-page-hero tone="deep" align="left"><h1 class="page-hero__title">Terms and Conditions</h1><p class="page-hero__lede">Last updated {{ now()->format('F j, Y') }}</p></x-page-hero>
<section class="section section--white">
    <div class="container container--narrow prose">
        <p class="notice"><strong>Draft for review.</strong> These terms are a starting template and must be reviewed by the business owner and qualified legal counsel before launch.</p>
        <h2>Using this website</h2>
        <p>By using this website you agree to these terms. If you do not agree, please do not use the site.</p>
        <h2>Content</h2>
        <p>All text, graphics and other material on this site belong to {{ brand('name') }} or are used with permission. You may not reproduce them for commercial use without written consent.</p>
        <h2>Concept projects</h2>
        <p>Some portfolio entries are labelled “Concept project”. These describe illustrative programs for fictional brands. Any numbers shown with them are planning targets, not results achieved for a real client.</p>
        <h2>No professional advice</h2>
        <p>Information on this site is general and is not a promise of specific results. Any engagement is governed by a separate written agreement.</p>
        <h2>Links</h2>
        <p>We are not responsible for the content of external websites linked from this site.</p>
        <h2>Liability</h2>
        <p>To the extent permitted by law, we are not liable for any loss arising from your use of this website.</p>
        <h2>Contact</h2>
        <p>Questions about these terms? Email <a href="mailto:{{ brand('contact.email') }}">{{ brand('contact.email') }}</a>.</p>
    </div>
</section>
@endsection
