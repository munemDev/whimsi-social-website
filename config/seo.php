<?php

/*
|--------------------------------------------------------------------------
| SEO & indexing control
|--------------------------------------------------------------------------
|
| INDEXING IS OFF BY DEFAULT IN EVERY ENVIRONMENT, INCLUDING PRODUCTION.
| While disabled, every page returns <meta name="robots" content="noindex, follow">
| and the X-Robots-Tag: noindex, follow header, and the sitemap is not
| advertised in robots.txt. Only the project owner may set
| SEO_INDEXING_ENABLED=true. It is intentionally NOT derived from APP_ENV.
|
*/

return [

    'indexing_enabled' => filter_var(env('SEO_INDEXING_ENABLED', false), FILTER_VALIDATE_BOOL),

    'title_separator' => ' | ',

    'default_title' => 'Community-First Social Media Agency',

    'default_description' => 'A community-first social media agency. Strategy, content, community management, influencer and paid social for brands that want to belong in their audience’s feed.',

    'default_image' => 'assets/images/social/og-default.png',

    'twitter_handle' => env('SEO_TWITTER_HANDLE'),

    'locale' => 'en_US',
];
