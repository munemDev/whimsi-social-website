<?php

/*
|--------------------------------------------------------------------------
| Brand configuration (TEMPORARY — pending project-owner approval)
|--------------------------------------------------------------------------
|
| Every brand-level value lives here. The palette below is a temporary
| development palette that keeps the reference design's contrast and
| section rhythm (royal blue / navy / yellow accent / light-blue tints). Change
| the hex values here (or via .env) and the whole site recolours — no
| Blade or CSS component edits required. See docs/design-tokens.md.
|
*/

return [

    'name' => env('BRAND_NAME', 'Whimsi Social'),
    'short_name' => env('BRAND_SHORT_NAME', 'Whimsi'),
    'tagline' => 'The social media agency that turns followers into fan clubs',
    'footer_blurb' => 'A playful, people-first social media agency for brands that want fans, not just followers.',
    'founded' => env('BRAND_FOUNDED'), // e.g. 2019 — leave null until confirmed

    'is_temporary' => (bool) env('BRAND_IS_TEMPORARY', true),

    'logo' => [
        'primary' => 'assets/brand/logo-primary.svg',     // header sticker wordmark
        'alternate' => 'assets/brand/logo-stacked.svg',   // footer stacked lockup
        'mark' => 'assets/brand/logo-mark.svg',           // bolt / monogram
        'favicon' => 'assets/brand/favicon.svg',
    ],

    /*
    | Colour tokens. Names are semantic so a rebrand only touches values.
    | These are emitted as CSS custom properties in the <head>.
    */
    'colors' => [
        'primary' => env('BRAND_COLOR_PRIMARY', '#1D4ED8'),        // main section background
        'primary-deep' => env('BRAND_COLOR_PRIMARY_DEEP', '#0B2265'), // darker sections, footer
        'primary-mid' => env('BRAND_COLOR_PRIMARY_MID', '#2B63E6'),
        'primary-soft' => env('BRAND_COLOR_PRIMARY_SOFT', '#6F96F0'),
        'secondary' => env('BRAND_COLOR_SECONDARY', '#9DB9F6'),    // secondary buttons, tint cards
        'tint-1' => env('BRAND_COLOR_TINT_1', '#BFD2FA'),
        'tint-2' => env('BRAND_COLOR_TINT_2', '#D6E3FC'),
        'tint-3' => env('BRAND_COLOR_TINT_3', '#E7EFFF'),          // light section background
        'accent' => env('BRAND_COLOR_ACCENT', '#FFD000'),          // primary CTA
        'highlight' => env('BRAND_COLOR_HIGHLIGHT', '#FFF27A'),    // logo strip band
        'ink' => env('BRAND_COLOR_INK', '#1D1B1C'),                // text + hard shadows
        'paper' => env('BRAND_COLOR_PAPER', '#F4F4F4'),
        'white' => '#FFFFFF',
        'danger' => '#C62828',
    ],

    'contact' => [
        'email' => env('BRAND_CONTACT_EMAIL', 'hello@example.com'),
        'phone' => env('BRAND_CONTACT_PHONE', '+1 (000) 000-0000'),
        'phone_href' => env('BRAND_CONTACT_PHONE_HREF', '+10000000000'),
        'address_line_1' => env('BRAND_ADDRESS_LINE_1', 'Studio address line 1'),
        'address_line_2' => env('BRAND_ADDRESS_LINE_2', 'City, Region Postcode'),
        'map_url' => env('BRAND_MAP_URL'),
        'is_placeholder' => (bool) env('BRAND_CONTACT_IS_PLACEHOLDER', true),
    ],

    // Leave a URL empty to hide that network everywhere.
    'social' => [
        'instagram' => env('SOCIAL_INSTAGRAM', '#'),
        'tiktok' => env('SOCIAL_TIKTOK', '#'),
        'facebook' => env('SOCIAL_FACEBOOK', '#'),
        'youtube' => env('SOCIAL_YOUTUBE', '#'),
        'linkedin' => env('SOCIAL_LINKEDIN', '#'),
    ],
    'social_handle' => env('SOCIAL_HANDLE', '@whimsisocial'),

    /*
    | Development placeholder content (sample testimonials, team, logos,
    | stats). Rendered with a visible "Placeholder" badge when true and
    | hidden entirely when false. MUST be false in production.
    */
    'show_placeholders' => (bool) env('SHOW_PLACEHOLDER_CONTENT', env('APP_ENV', 'production') !== 'production'),

    'inquiry_recipient' => env('INQUIRY_RECIPIENT', env('MAIL_FROM_ADDRESS', 'hello@example.com')),
];
