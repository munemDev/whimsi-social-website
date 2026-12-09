<?php

/*
|--------------------------------------------------------------------------
| Editable site copy (homepage + global blocks)
|--------------------------------------------------------------------------
|
| All copy is original Whimsi Social copy, written in-house. Lengths roughly
| follow the layout so the typographic composition holds. Items with
| 'placeholder' => true are development samples: they show a "Placeholder"
| badge locally and are hidden when brand.show_placeholders is false.
| Replace them with verified, approved information before launch.
|
*/

return [

    'nav' => [
        ['label' => 'Social Media Services', 'route' => 'services.index', 'dropdown' => true],
        ['label' => 'Our Work', 'route' => 'work.index'],
        ['label' => 'Meet Whimsi', 'route' => 'about'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],
    'nav_cta' => 'Start a Conversation',

    'home' => [
        'hero' => [
            'title' => 'Social Media That Turns Followers Into Fan Clubs',
            'kicker' => 'Clever ideas, real conversations and a fan base that keeps coming back for more.',
            'keyword_lead' => 'Make it',
            'keywords' => [
                'Clever', 'Shareable', 'Curious', 'Bold', 'Useful', 'Joyful', 'Native',
                'Timely', 'Human', 'Memorable', 'Snackable', 'Talkable', 'Yours',
            ],
            'primary_cta' => 'Let’s Talk Socials',
            'secondary_cta' => 'Peek at Our Projects',
            'socials_label' => 'Say hi on',
        ],

        'intro' => [
            'left' => 'Picture the dream social partner. Someone who reads the room before posting in it, shapes content for each platform instead of stretching one asset across five, jumps on a moment while it still matters, backs proven ideas with paid budget and introduces you to creators your audience already trusts. Across consumer, B2B, food, retail and beyond, that is the job description we wrote for ourselves.',
            'right' => 'Here is the twist: none of it works unless people care. So we start with them. We find the corners of the internet where your future fans already gather, learn what lights them up, then help your brand arrive with something worth adding to the chat. Posts turn into replies. Replies turn into regulars. Regulars turn into your loudest advocates.',
            'tagline_1' => 'Followers are nice.',
            'tagline_2' => 'Fans are nicer.',
        ],

        'logos' => [
            'label' => 'Teams we have teamed up with',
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
            'eyebrow' => 'The Whimsi way',
            'title_lead' => 'Brands worth adding to the',
            'title_highlight' => 'group chat',
            'lede_html' => 'Going viral once? Cute. Getting <em>invited back</em> every week? That is the goal.',
            'body' => [
                'We treat a brand’s social presence like a hangout, not a billboard. The algorithm will keep changing its mind, but people stay remarkably consistent: they follow accounts that make them laugh, teach them something or make them feel seen. So that is the brief, every time. We study the inside jokes, the questions that keep resurfacing and the creators your audience already listens to, then build a presence that earns a spot in their saved folder, their DMs and their real-life recommendations.',
            ],
            'closer_html' => 'Followers come and go. Fans bring friends. Ready to start a fan club? <mark>Let’s make some noise.</mark>',
            'cta' => 'Get to Know Us',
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
                'text' => '“Our comment section used to be a complaints desk. Now it is where customers swap tips and tag their friends.”',
                'cta' => 'Browse the project feed',
                'placeholder' => true,
            ],
            'words' => ['ICYMI', 'TBH', 'IYKYK', 'POV', 'FOMO', 'IRL', 'DMs'],
            'since' => 'Making feeds friendlier and fandoms bigger',
        ],

        'services' => [
            'eyebrow' => 'Our toolkit',
            'title_1' => 'Built for feeds,',
            'title_2' => 'fuelled by fans',
            'body' => 'Strategy, content, community care, creators and paid media: each one sharp on its own and even better as a team. Grab a single capability for a specific goal, or hand us the whole social program and we will run it like it is our own account.',
            'cta' => 'Browse All Services',
        ],

        'marquee' => ['Strategy', 'Community', 'Content', 'Creators', 'Paid Social', 'Listening', 'Fan Building'],

        'feed' => [
            'eyebrow' => 'Hot off the grid',
            'title' => 'Our Work',
            'body_1' => 'Most posts get about a second of attention before the thumb moves on. We design programs that win the second look, then the follow, then the share, so each piece adds to something bigger than its own lifespan.',
            'body_2' => 'Flip through a few projects and see the thinking in action.',
            'swipe' => 'Drag to browse',
            'cta' => 'View the Full Portfolio',
        ],

        'testimonials' => [
            'eyebrow' => 'Kind words',
            'title' => 'Fan Mail',
            'body' => 'We would rather let our partners do the talking. Here is how the teams we work with describe the communities, content and results we have built together.',
        ],

        'help' => [
            'title' => 'Still scrolling?',
            'body' => 'We like your style. Pick a path and we will take it from here.',
            'bubbles' => [
                ['label' => 'Let’s set up a chat', 'route' => 'contact', 'side' => 'right', 'tone' => 'dark'],
                ['label' => 'Show me the projects', 'route' => 'work.index', 'side' => 'left', 'tone' => 'light'],
                ['label' => 'What can you do for us?', 'route' => 'services.index', 'side' => 'right', 'tone' => 'dark'],
                ['label' => 'Who is behind Whimsi?', 'route' => 'about', 'side' => 'left', 'tone' => 'light'],
            ],
        ],

        'faq' => [
            'eyebrow' => 'Good questions',
            'title' => 'Things people ask us',
        ],

        'contact' => [
            'eyebrow' => 'Say hello',
            'title_1' => 'Let’s give your',
            'title_2' => 'fans',
            'title_3' => 'somewhere to gather.',
            'body' => 'Share a little about your brand, the goals on your whiteboard and the part of social that keeps you up at night. We will reply with a straight answer on where we would start, even if that answer is “not with us just yet.”',
        ],
    ],

    'footer' => [
        'shout_1' => 'Be worth',
        'shout_2' => 'following.',
        'services_heading' => 'Services',
        'company_heading' => 'Company',
        'company_links' => [
            ['label' => 'About Whimsi', 'route' => 'about'],
            ['label' => 'Our Work', 'route' => 'work.index'],
            ['label' => 'Contact', 'route' => 'contact'],
        ],
    ],

    'cta_block' => [
        'eyebrow' => 'Your move',
        'title' => 'Ready when your feed is.',
        'body' => 'Drop us a note about where social stands today and where you want it to go. We will suggest the smartest first step, whether that is a quick audit, a single service or a fully managed program.',
        'hurry' => 'Prefer a voice to a form? Ring us on',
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
        'submit' => 'Send My Message',
        'success_title' => 'Got it, thank you!',
        'success_body' => 'Your note is in good hands. A senior strategist will read it personally and reply within one business day.',
    ],
];
