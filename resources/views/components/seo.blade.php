@php $seo = app(\App\Services\Seo::class); @endphp
<title>{{ $seo->title() }}</title>
<meta name="description" content="{{ $seo->description() }}">
{{-- Indexing is controlled ONLY by SEO_INDEXING_ENABLED (default false). --}}
<meta name="robots" content="{{ \App\Services\Seo::robots() }}">
<link rel="canonical" href="{{ $seo->canonical() }}">
<meta property="og:type" content="{{ $seo->type() }}">
<meta property="og:site_name" content="{{ brand('name') }}">
<meta property="og:title" content="{{ $seo->title() }}">
<meta property="og:description" content="{{ $seo->description() }}">
<meta property="og:url" content="{{ $seo->canonical() }}">
<meta property="og:image" content="{{ $seo->image() }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ brand('name') }}: {{ brand('tagline') }}">
<meta property="og:locale" content="{{ config('seo.locale') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo->title() }}">
<meta name="twitter:description" content="{{ $seo->description() }}">
<meta name="twitter:image" content="{{ $seo->image() }}">
<meta name="twitter:image:alt" content="{{ brand('name') }}: {{ brand('tagline') }}">
@if (config('seo.twitter_handle'))<meta name="twitter:site" content="{{ config('seo.twitter_handle') }}">@endif
<script type="application/ld+json">{!! json_encode($seo->schemaGraph(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
