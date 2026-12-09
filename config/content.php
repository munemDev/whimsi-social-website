<?php

/*
|--------------------------------------------------------------------------
| Editable site copy (homepage + global blocks)
|--------------------------------------------------------------------------
|
| All copy is original. Lengths intentionally mirror the reference layout so
| the typographic composition holds. Items with 'placeholder' => true are
| development samples: they show a "Placeholder" badge locally and are
| hidden when brand.show_placeholders is false. Replace them with verified,
| approved information before launch.
|
*/

return [

    'nav' => [
        ['label' => 'Social Media Services', 'route' => 'services.index', 'dropdown' => true],
        ['label' => 'The Work', 'route' => 'work.index'],
        ['label' => 'The Collective', 'route' => 'about'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],
    'nav_cta' => 'Book a Consultation',

    'home' => [
        'hero' => [
            'title' => 'The Social-First Agency That Builds Communities',
            'kicker' => 'We make brands worth following. Your people make them worth talking about.',
            'keyword_lead' => 'Social is',
            'keywords' => [
                'Creative', 'Connected', 'Strategic', 'Relevant', 'Engaging', 'Authentic',
                'Social-first', 'Impactful', 'Timely', 'Human', 'Playful', 'Always-on', 'Yours',
            ],
            'primary_cta' => 'Book a Consult',
            'secondary_cta' => 'See the Work',
            'socials_label' => 'Find us on',
        ],

        'intro' => [
            'left' => 'You want a social partner that does it all. Sharp strategy that keeps pace with culture, platforms and an algorithm that changes its mind every week. Native content made for each feed, a team that spots the moment while it is still a moment, paid campaigns that actually earn their budget, and creator partnerships that feel natural instead of bought. Experience across consumer, B2B, food, retail and beyond.',
            'right' => 'That is the brief. But what does your brand really need? A team that treats community and connection as the strategy, not the afterthought. We bring the thinking, the ideas and the execution that turn a broadcast into a conversation, and we help you find the circles where your brand is wanted, then show up like you belong there.',
            'tagline_1' => 'Content that sparks conversation.',
            'tagline_2' => 'Conversation that builds brands.',
        ],

        'logos' => [
            'label' => 'Brands we have partnered with',
            // Replace with approved client logos only (SVG/PNG in public/assets/images/brands/).
            'items' => [
                ['name' => 'Northwind (sample client)', 'file' => 'assets/images/brands/client-01.svg', 'placeholder' => true],
                ['name' => 'Pebble & Co (sample client)', 'file' => 'assets/images/brands/client-02.svg', 'placeholder' => true],
                ['name' => 'Lumen Labs (sample client)', 'file' => 'assets/images/brands/client-03.svg', 'placeholder' => true],
                ['name' => 'Brightfold (sample client)', 'file' => 'assets/images/brands/client-04.svg', 'placeholder' => true],
                ['name' => 'Kiwi Crew (sample client)', 'file' => 'assets/images/brands/client-05.svg', 'placeholder' => true],
                ['name' => 'Saltbox (sample client)', 'file' => 'assets/images/brands/client-06.svg', 'placeholder' => true],
                ['name' => 'Halo Fit (sample client)', 'file' => 'assets/images/brands/client-07.svg', 'placeholder' => true],
                ['name' => 'Marigold (sample client)', 'file' => 'assets/images/brands/client-08.svg', 'placeholder' => true],
            ],
        ],

        'belief' => [
            'eyebrow' => 'What drives us',
            'title_lead' => 'The social agency that actually',
            'title_highlight' => 'listens',
            'lede_html' => 'Quit renting attention and start <em>earning</em> it.',
            'body' => [
                'Growing a brand on social means growing a community around it. Platforms and formats matter, but the real work is human: finding the people who already care, joining their conversations, learning what they value and giving them reasons to come back. Treat your audience like people rather than impressions and they return the favour with loyalty, feedback and the kind of word of mouth that outlasts any single viral spike.',
            ],
            'closer_html' => 'Reach is nice. Belonging is better. Ready to find your people? Then <mark>let’s get social.</mark>',
            'cta' => 'Meet the Collective',
        ],

        'bento' => [
            'stats' => [
                ['prefix' => '~', 'value' => 50, 'suffix' => 'M+', 'label' => 'people reached across client channels', 'placeholder' => true],
                ['prefix' => '~', 'value' => 2400, 'suffix' => '+', 'label' => 'pieces of content produced each year', 'placeholder' => true, 'counter' => true],
            ],
            'recognition' => [
                ['title' => 'Industry Award', 'label' => 'Recognition placeholder — add verified award', 'placeholder' => true],
                ['title' => 'Platform Partner', 'label' => 'Recognition placeholder — add verified status', 'placeholder' => true],
            ],
            'quote' => [
                'text' => '“They didn’t just run our channels. They gave our customers a reason to talk to each other.”',
                'cta' => 'Read more client stories',
                'placeholder' => true,
            ],
            'words' => ['B2B', 'DTC', 'CPG', 'IRL', 'FYI', 'LOL', 'GOAT'],
            'since' => 'Freshening up feeds and building real communities',
        ],

        'services' => [
            'eyebrow' => 'What we do',
            'title_1' => 'Social first,',
            'title_2' => 'social always',
            'body' => 'From the first strategy session to the thousandth reply, we cover every layer of your social presence so your brand shows up with purpose, personality and consistency. Explore what we do and pull us in for one capability or the whole program.',
            'cta' => 'See All Services',
        ],

        'marquee' => ['Strategy', 'Community', 'Content', 'Creators', 'Paid Social', 'Insights', 'Brand Building'],

        'feed' => [
            'eyebrow' => 'Proof in the post',
            'title' => 'The Work',
            'body_1' => 'Plenty of content vanishes the second someone scrolls past it. We make thoughtful work and partnerships that build something that lasts and keeps paying off: a community.',
            'body_2' => 'Scroll through the projects and see the thinking for yourself.',
            'swipe' => 'Swipe to explore',
            'cta' => 'See More Work',
        ],

        'testimonials' => [
            'eyebrow' => 'Straight from the comments',
            'title' => 'Client Love',
            'body' => 'Do not just take it from us. Here is what the teams we work alongside say about building their communities, their brands and their results with us.',
        ],

        'help' => [
            'title' => 'Where to next?',
            'body' => 'You have scrolled this far. What else can we tell you?',
            'bubbles' => [
                ['label' => 'I’m ready to talk', 'route' => 'contact', 'side' => 'right', 'tone' => 'dark'],
                ['label' => 'Show me more of your work', 'route' => 'work.index', 'side' => 'left', 'tone' => 'light'],
                ['label' => 'Walk me through your services', 'route' => 'services.index', 'side' => 'right', 'tone' => 'dark'],
                ['label' => 'Who exactly is “the collective”?', 'route' => 'about', 'side' => 'left', 'tone' => 'light'],
            ],
        ],

        'faq' => [
            'eyebrow' => 'FAQ',
            'title' => 'Questions, answered',
        ],

        'contact' => [
            'eyebrow' => 'Contact',
            'title_1' => 'Ready to grow a',
            'title_2' => 'louder',
            'title_3' => 'community?',
            'body' => 'Tell us about your brand, what you are aiming for and where social feels stuck right now. We will come back with an honest take on the best place to start.',
        ],
    ],

    'footer' => [
        'shout_1' => 'Be worth',
        'shout_2' => 'following.',
        'services_heading' => 'Services',
        'company_heading' => 'Company',
        'company_links' => [
            ['label' => 'About', 'route' => 'about'],
            ['label' => 'Our Work', 'route' => 'work.index'],
            ['label' => 'Contact', 'route' => 'contact'],
        ],
    ],

    'cta_block' => [
        'eyebrow' => 'Get started',
        'title' => 'Ready to grow a louder community?',
        'body' => 'Tell us what social needs to change for the business. We will help you decide whether the right first move is a strategy sprint, a focused capability or an always-on partnership.',
        'hurry' => 'Short on time? Call us at',
    ],

    'form' => [
        'budgets' => [
            'under-10k' => 'Under $10k / mo',
            '10k-25k' => '$10k – $25k / mo',
            '25k-50k' => '$25k – $50k / mo',
            '50k-plus' => '$50k+ / mo',
            'not-sure' => 'Not sure yet',
        ],
        'consent' => 'By submitting this form you agree to our privacy policy and to being contacted about your inquiry.',
        'submit' => 'Book a Consultation',
        'success_title' => 'Message received.',
        'success_body' => 'Thanks for reaching out. A senior member of the team will read your note and reply within one business day.',
    ],
];
