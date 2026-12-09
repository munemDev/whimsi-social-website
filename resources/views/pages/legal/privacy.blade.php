@extends('layouts.app')
@section('body_class', 'page-legal')
@section('content')
<x-page-hero tone="deep" align="left"><h1 class="page-hero__title">Privacy Policy</h1><p class="page-hero__lede">Last updated {{ now()->format('F j, Y') }}</p></x-page-hero>
<section class="section section--white">
    <div class="container container--narrow prose">
        <p class="notice"><strong>Draft for review.</strong> This policy is a starting template and must be reviewed by the business owner and qualified legal counsel before launch.</p>
        <h2>Who we are</h2>
        <p>{{ brand('name') }} (“we”, “us”) operates this website. You can contact us at <a href="mailto:{{ brand('contact.email') }}">{{ brand('contact.email') }}</a>.</p>
        <h2>What we collect</h2>
        <p>When you submit the contact form we collect the details you provide: your name, email address, and optionally your phone number, company, website, the service you are interested in, your budget range and your message. We also record the page you submitted from, your IP address and browser user-agent to prevent abuse.</p>
        <h2>How we use it</h2>
        <ul>
            <li>To reply to your enquiry and, if you ask us to, prepare a proposal.</li>
            <li>To protect the website from spam and abuse (for example, rate limiting).</li>
            <li>To keep a record of business correspondence.</li>
        </ul>
        <p>We do not sell your personal information and we do not use it for advertising.</p>
        <h2>Cookies</h2>
        <p>This site uses only the cookies needed to keep it working securely (a session cookie and a security token for forms). We do not currently use analytics or advertising cookies. If that changes, this policy will be updated and consent will be requested where required.</p>
        <h2>Retention</h2>
        <p>Enquiries are kept for as long as needed to respond and for reasonable record keeping, after which they are deleted.</p>
        <h2>Your rights</h2>
        <p>Depending on where you live you may have the right to access, correct or delete your personal information, or to object to how it is used. Email us and we will help.</p>
        <h2>Changes</h2>
        <p>We may update this policy from time to time. The date at the top shows when it last changed.</p>
    </div>
</section>
@endsection
