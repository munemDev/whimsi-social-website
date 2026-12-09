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

    'default_title' => 'Social Media Agency for Community Growth',

    'default_description' => 'Whimsi Social is a social media agency that helps brands grow loyal online communities through strategy, content, community care, creators and paid social.',

    'default_image' => 'assets/images/social/og-default.png',

    'twitter_handle' => env('SEO_TWITTER_HANDLE'),

    'locale' => 'en_US',
];
