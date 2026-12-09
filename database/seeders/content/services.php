<?php

/*
| Service pages. Each page is an ordered list of blocks rendered by
| resources/views/services/blocks/{type}.blade.php. Blocks with a 'nav'
| label appear in the sticky in-page navigation. All copy is original.
*/

$img = fn (string $slug, string $name) => "assets/images/services/{$slug}-{$name}.webp";

$fit = fn (string $body, array $items) => [
    'type' => 'fit', 'id' => 'who-its-for', 'nav' => 'Who It’s For',
    'title' => 'Made for brands with something to say',
    'body' => $body,
    'checklist_title' => 'What progress can look like',
    'checklist' => $items,
];

$proof = fn () => [
    'type' => 'proof', 'id' => 'case-studies', 'nav' => 'Case Studies',
    'eyebrow' => 'Proof', 'title' => 'What good looks like',
];

$faq = ['type' => 'faq', 'id' => 'faq', 'nav' => 'FAQ'];

return [

    /* ------------------------------------------------------------------ */
    [
        'slug' => 'organic-social-media',
        'title' => 'Organic Social Media Marketing',
        'nav_title' => 'Organic Social',
        'short_title' => 'Organic Social',
        'category' => 'organic',
        'tagline' => 'Organic social is a feedback loop, not a feed.',
        'summary' => "We are an organic social media agency for brands that want more than a posting schedule.\n\nWe combine platform-native content, genuine community participation and audience insight so your unpaid channels become a lasting business asset.",
        'deliverables' => ['Channel strategy', 'Content territories', 'Publishing', 'Community participation', 'Social listening', 'Monthly insight reports'],
        'icon' => 'rocket',
        'illustration' => $img('organic-social-media', 'hero-icon'),
        'card_image' => $img('organic-social-media', 'card'),
        'is_featured' => false,
        'sort_order' => 1,
        'seo_title' => 'Organic Social Media Marketing Agency',
        'seo_description' => 'Organic social media marketing built on platform-native content, community participation and audience insight that compounds over time.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'title' => 'The Opportunity',
                'body' => ['Too often organic social gets treated as a calendar to fill. That undersells it. Done well, it is where a brand earns attention, learns how its audience really thinks and gives people reasons to keep coming back. Organic marketing uses unpaid content, conversation and community participation to build visibility, relevance, relationships and a steady stream of audience insight.'],
                'panel' => [
                    'left' => 'We look past publishing volume to the signals underneath: the words people use, the formats they save, the questions they keep asking, the fans who defend you and the cultural cues that show up in their behaviour.',
                    'right' => 'That turns organic social into more than a distribution channel. It becomes a live research tool that sharpens decisions across content, campaigns, product and the wider marketing plan.',
                ],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'What you get from our', 'title_strong' => 'organic social media marketing',
                'cards' => [
                    ['title' => 'Audience and channel strategy', 'body' => 'Define who you are really talking to, which platforms earn their time and what job each channel does for the business.', 'image' => $img('organic-social-media', 'deliverable-1')],
                    ['title' => 'Platform-native content', 'body' => 'Repeatable content territories and formats built for how each platform is actually used, not resized from a single asset.', 'image' => $img('organic-social-media', 'deliverable-2')],
                    ['title' => 'Participation and listening', 'body' => 'Show up in the comments, the trends and the niche corners of the internet where your audience already hangs out.', 'image' => $img('organic-social-media', 'deliverable-3')],
                    ['title' => 'Community growth', 'body' => 'Practical programs that turn followers into regulars and regulars into advocates who speak up for you.', 'image' => $img('organic-social-media', 'deliverable-4')],
                    ['title' => 'Insight reporting', 'body' => 'Monthly reads on what resonated, what fell flat and what the audience is telling you between the lines.', 'image' => $img('organic-social-media', 'deliverable-5')],
                    ['title' => 'Always-on optimisation', 'body' => 'Ongoing testing of hooks, formats and timing so the program gets measurably sharper every quarter.', 'image' => $img('organic-social-media', 'deliverable-6')],
                ],
            ],
            [
                'type' => 'steps', 'id' => 'how-it-connects', 'nav' => 'How It Connects',
                'eyebrow' => 'How the work connects',
                'title' => 'Listen, make, join in, learn',
                'body' => 'We pin down the audience and the role organic plays for the business. We build content territories the team can produce against. We publish and participate consistently. Then we study the response and feed those insights back into content, campaigns and broader marketing choices.',
                'steps' => [
                    ['title' => 'Focus', 'body' => 'Agree on the audience and the business job organic social needs to do.', 'image' => $img('organic-social-media', 'step-1')],
                    ['title' => 'Build', 'body' => 'Create repeatable content territories the team can produce against week after week.', 'image' => $img('organic-social-media', 'step-2')],
                    ['title' => 'Participate', 'body' => 'Publish and engage consistently inside clear, approved guardrails.', 'image' => $img('organic-social-media', 'step-3')],
                    ['title' => 'Learn', 'body' => 'Turn audience behaviour into decisions that improve the next round of work.', 'image' => $img('organic-social-media', 'step-4')],
                ],
            ],
            $fit('We do our best work with established, growing brands that have real products, real expertise and an audience worth investing in. We can run the whole program or plug into your in-house team and other agency partners.', [
                'Qualified reach and steady audience growth',
                'Healthier engagement and community sentiment',
                'Faster creative learning and content efficiency',
                'Clearer demand signals and website behaviour',
                'Better lead quality and smoother operations',
                'Insight that sharpens other marketing decisions',
            ]),
            [
                'type' => 'columns', 'id' => 'the-operation', 'nav' => 'The Operation',
                'title' => 'How organic fits into your marketing engine',
                'columns' => [
                    ['title' => 'Where it begins', 'body' => ['We never treat organic as a standalone deliverable. We start with the business and the brand, then connect audience response, recurring content and community activity to the bigger marketing picture.', 'Where the foundations need work, we run intake sessions, channel and competitor audits and a collaborative workshop to build the organic chapter of your social playbook: territories, channel roles, community behaviour and KPIs.']],
                    ['title' => 'From output to asset', 'body' => ['The posts matter, but the lasting value is what the brand accumulates: language, questions, advocates and creative signals you can reuse.', 'Because we stay close to execution, strategy never gathers dust. Weekly check-ins, monthly reporting, quarterly reviews and annual planning keep the loop tight.']],
                    ['title' => 'Organic and paid, together', 'body' => ['Organic earns attention through relevance and participation, and it reveals which ideas and formats your audience genuinely cares about.', 'Paid extends reach, targets priority audiences and speeds up testing. We use organic response to guide paid creative and feed paid learning back into the content system.']],
                ],
            ],
            $proof(),
            $faq,
        ],
    ],

    /* ------------------------------------------------------------------ */
    [
        'slug' => 'social-media-management',
        'title' => 'Social Media Management Services',
        'nav_title' => 'Social Media Management',
        'short_title' => 'Social Media Management',
        'category' => 'organic',
        'tagline' => 'Always on. Always on brand.',
        'summary' => "Daily publishing, community care and moderation handled by people who genuinely like the internet.\n\nOur social media managers are the front line of your brand: they protect your reputation, listen closely and build relationships one reply at a time.",
        'deliverables' => ['Daily publishing', 'Community management', 'Moderation', 'Brand voice guide', 'Escalation playbook', 'Monthly reporting'],
        'icon' => 'chat',
        'illustration' => $img('social-media-management', 'hero-icon'),
        'card_image' => $img('social-media-management', 'card'),
        'is_featured' => true,
        'sort_order' => 2,
        'seo_title' => 'Social Media Management Company',
        'seo_description' => 'Social media management with daily publishing, community care, moderation, reporting and senior channel oversight.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'title' => 'The quiet engine behind loud brands',
                'body' => ['Social is the busiest room your brand will ever walk into, and when it is handled with care it is also the most effective. Our managers stay present every day so the brand stays responsive, consistent and human, while your team gets back hours they used to spend chasing approvals and answering the same question for the hundredth time.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'What you get from our', 'title_strong' => 'social media management',
                'cards' => [
                    ['title' => 'Publishing and channels', 'body' => 'Optimised publishing and channel housekeeping so every post lands at the right time, in the right format, on the right platform.', 'image' => $img('social-media-management', 'deliverable-1')],
                    ['title' => 'Community care', 'body' => 'Thoughtful replies to comments and messages in your voice, with clear rules for when to help, celebrate or step back.', 'image' => $img('social-media-management', 'deliverable-2')],
                    ['title' => 'Moderation and safety', 'body' => 'Spam, trolls and sensitive moments handled calmly, with escalation paths your legal and PR teams have signed off.', 'image' => $img('social-media-management', 'deliverable-3')],
                    ['title' => 'Reporting that reads well', 'body' => 'Monthly reports written for humans: what happened, why it matters and what we are changing next.', 'image' => $img('social-media-management', 'deliverable-4')],
                ],
            ],
            [
                'type' => 'tabs', 'id' => 'success', 'nav' => 'Success',
                'eyebrow' => 'Proof', 'title' => 'What good looks like',
                'tabs' => [
                    ['label' => 'Proactive', 'title' => 'Proactive', 'body' => 'We curate who your pages follow, join conversations before anyone asks and seed questions that get your audience talking to each other, so the feed feels like a living space rather than a billboard.', 'image' => $img('social-media-management', 'tab-1')],
                    ['label' => 'Reactive', 'title' => 'Reactive', 'body' => 'When something is trending, a fan tags you or a moment breaks, we move fast with on-brand replies and timely content, inside guardrails agreed in advance so speed never costs you consistency.', 'image' => $img('social-media-management', 'tab-2')],
                    ['label' => 'Conflict care', 'title' => 'Conflict care', 'body' => 'Complaints are a chance to win someone back. We de-escalate, route issues to the right people and close the loop publicly where appropriate, documenting patterns so the root cause gets fixed.', 'image' => $img('social-media-management', 'tab-3')],
                ],
            ],
            $faq,
        ],
    ],

    /* ------------------------------------------------------------------ */
    [
        'slug' => 'community-management',
        'title' => 'Community Management That Makes Your Brand Feel Human',
        'nav_title' => 'Community Management',
        'short_title' => 'Community Management',
        'category' => 'organic',
        'tagline' => 'Every reply is a chance to be remembered.',
        'summary' => "We help brands listen, take part and respond across social, turning comment sections into relationships, insight and action.\n\nTrained people, clear guardrails and a feedback loop that reaches beyond the social team.",
        'deliverables' => ['Engagement', 'Moderation', 'Escalation', 'Voice guidelines', 'Insight reports'],
        'icon' => 'heart',
        'illustration' => $img('community-management', 'hero-icon'),
        'card_image' => $img('community-management', 'card'),
        'is_featured' => false,
        'sort_order' => 3,
        'seo_title' => 'Social Media Community Management Services',
        'seo_description' => 'Community management that listens, responds and engages, turning social conversations into relationships and insight your whole team can use.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'eyebrow' => 'The opportunity',
                'title' => 'Community insight should change the work',
                'body' => ['Your comment sections are full of language, questions, friction, excitement and buying signals that never show up in a dashboard. Community management captures them. We respond in the moment, then translate what we hear into recommendations for content, product, service and sales teams.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'eyebrow' => 'What we deliver', 'title_lead' => 'Real-time engagement backed by', 'title_strong' => 'recurring insight',
                'cards' => [
                    ['title' => 'Engagement', 'body' => 'Timely, on-voice responses to comments, mentions and direct messages across every active channel.', 'image' => $img('community-management', 'deliverable-1')],
                    ['title' => 'Moderation', 'body' => 'Clear moderation rules applied consistently, keeping spaces welcoming without sanding off personality.', 'image' => $img('community-management', 'deliverable-2')],
                    ['title' => 'Escalation', 'body' => 'Documented paths for service issues, sensitive topics and potential crises, agreed with your team up front.', 'image' => $img('community-management', 'deliverable-3')],
                    ['title' => 'Insight reports', 'body' => 'Recurring summaries of themes, sentiment and opportunities, written for the teams who can act on them.', 'image' => $img('community-management', 'deliverable-4')],
                ],
            ],
            [
                'type' => 'process', 'id' => 'how-it-connects', 'nav' => 'How It Connects',
                'eyebrow' => 'How the work connects',
                'title' => 'Respond, moderate, escalate, inform',
                'body' => 'We learn your voice, set the rules for when to help, celebrate, play or escalate, then equip trained people to reply consistently and share what they learn.',
                'steps' => [
                    ['title' => 'Learn the voice', 'body' => 'Understand exactly how the brand should sound before anyone hits reply.'],
                    ['title' => 'Set the rules', 'body' => 'Decide when to help, celebrate, play along or escalate.'],
                    ['title' => 'Equip people', 'body' => 'Trained community managers respond with context and care.'],
                    ['title' => 'Share the signal', 'body' => 'Themes and opportunities flow back to the teams who can act.'],
                ],
            ],
            $fit('We are a strong fit for established brands with engaged or growing audiences, complex products or regulated categories, where the quality of every public reply genuinely matters.', [
                'Faster, more consistent response times',
                'Healthier sentiment and fewer escalations',
                'Clear documentation of recurring issues',
                'More advocates speaking up on your behalf',
                'Insight that reaches product and service teams',
                'Confidence that the brand voice is protected',
            ]),
            $proof(),
            $faq,
        ],
    ],

    /* ------------------------------------------------------------------ */
    [
        'slug' => 'social-media-strategy',
        'title' => 'Social Media Strategy Services',
        'nav_title' => 'Strategy',
        'short_title' => 'Social Media Strategy',
        'category' => 'organic',
        'tagline' => 'Insight before instinct.',
        'summary' => "Build the foundation for social growth that actually means something.\n\nWe create a social playbook rooted in real data, real audiences and real business goals, so every post has a reason to exist.",
        'deliverables' => ['Audience & competitor research', 'Platform strategy', 'Content pillars', 'Posting cadence', 'Community growth plan', 'Measurement framework'],
        'icon' => 'compass',
        'illustration' => $img('social-media-strategy', 'hero-icon'),
        'card_image' => $img('social-media-strategy', 'card'),
        'is_featured' => true,
        'sort_order' => 4,
        'seo_title' => 'Social Media Strategy Services',
        'seo_description' => 'Social media strategy that sets clear goals, picks the right channels, plans content and defines how success is measured.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'our-way', 'nav' => 'Our Approach',
                'eyebrow' => 'Social media strategy',
                'title' => 'Our approach',
                'body' => ['Everything we do starts with finding your people and working out how to connect with them honestly. Strategy is where that happens. We dig into your audience, your category and your goals to decide where you should show up, what you should say and how you will know it is working, before a single post goes live.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'your-playbook', 'nav' => 'Your Playbook',
                'title_lead' => 'What’s inside your', 'title_strong' => 'social media playbook',
                'body' => 'The initial audit and strategy phase usually runs four to six weeks. You walk away with a practical playbook your team can use every day.',
                'cards' => [
                    ['title' => 'Audit and landscape', 'body' => 'An honest review of your channels, competitors and category conversation, with clear priorities.', 'image' => $img('social-media-strategy', 'deliverable-1')],
                    ['title' => 'Audience profiles', 'body' => 'Who you are really talking to, where they spend time and what earns their attention.', 'image' => $img('social-media-strategy', 'deliverable-2')],
                    ['title' => 'Channel roles', 'body' => 'Which platforms matter, what each one is for and how they work together.', 'image' => $img('social-media-strategy', 'deliverable-3')],
                    ['title' => 'Content pillars', 'body' => 'Repeatable territories, formats and tone that keep the brand recognisable and fresh.', 'image' => $img('social-media-strategy', 'deliverable-4')],
                    ['title' => 'Community plan', 'body' => 'How you will grow, engage and look after the people who choose to follow you.', 'image' => $img('social-media-strategy', 'deliverable-5')],
                    ['title' => 'Measurement framework', 'body' => 'KPIs tied to business goals, with reporting rhythms everyone understands.', 'image' => $img('social-media-strategy', 'deliverable-6')],
                ],
            ],
            [
                'type' => 'feature', 'id' => 'ongoing-advisory', 'nav' => 'Ongoing Advisory',
                'eyebrow' => 'Beyond the playbook',
                'title' => 'Ongoing strategic advisory',
                'body' => ['Strategy is never one and done. It shifts with your business, your audience and the platforms themselves. Our advisory retainer keeps a senior strategist in your corner for quarterly reviews, campaign planning, new-platform decisions and the occasional “should we jump on this?” conversation.'],
                'image' => $img('social-media-strategy', 'feature'),
            ],
            $proof(),
            $faq,
        ],
    ],

    /* ------------------------------------------------------------------ */
    [
        'slug' => 'content-creation',
        'title' => 'Social Media Content Creation Services',
        'nav_title' => 'Content Creation',
        'short_title' => 'Content Creation',
        'category' => 'organic',
        'tagline' => 'Made for the feed.',
        'summary' => "Creative worth stopping for.\n\nWe turn strategy into thumb-stopping, platform-native content, from quick-turn vertical video to polished campaign shoots, built for how people really scroll.",
        'deliverables' => ['Concepting', 'Vertical video', 'Photography', 'Motion graphics', 'High-end video', 'Live event coverage', 'On-camera talent'],
        'icon' => 'camera',
        'illustration' => $img('content-creation', 'hero-icon'),
        'card_image' => $img('content-creation', 'card'),
        'is_featured' => true,
        'sort_order' => 5,
        'seo_title' => 'Social Media Content Creation Services',
        'seo_description' => 'Social-first content creation: short-form video, photography, motion and campaign creative built natively for every platform.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'eyebrow' => 'Creative made by creators',
                'title' => 'Native content needs native makers',
                'body' => ['How do you get content that feels like it came from a real creator? You hire real creators. Our producers, editors, photographers and on-camera talent live on the platforms they make for, so the work speaks the language of the feed instead of translating an ad into it.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'What we make', 'title_strong' => 'for your feed',
                'cards' => [
                    ['title' => 'Ideas and planning', 'body' => 'Creative concepts, content calendars, recurring series and copy that sounds like you on your best day.', 'image' => $img('content-creation', 'deliverable-1')],
                    ['title' => 'Production', 'body' => 'Studio and on-location shoots, event coverage and creator-style capture, planned for maximum usable output.', 'image' => $img('content-creation', 'deliverable-2')],
                    ['title' => 'Post-production', 'body' => 'Editing, motion graphics, captions and sound design tailored to each platform’s format and pace.', 'image' => $img('content-creation', 'deliverable-3')],
                    ['title' => 'Asset libraries', 'body' => 'Organised, rights-cleared libraries so your team can find and reuse great content in seconds.', 'image' => $img('content-creation', 'deliverable-4')],
                ],
            ],
            [
                'type' => 'tabs', 'id' => 'capabilities', 'nav' => 'Capabilities',
                'eyebrow' => 'Capabilities', 'title' => 'Content for every budget and brief',
                'tabs' => [
                    ['label' => 'Lo-Fi', 'title' => 'Lo-Fi', 'body' => 'Quick, simple and intentionally unpolished. Phone-shot, creator-led content that feels at home in the feed and lets you react to culture at the speed of culture.', 'image' => $img('content-creation', 'tab-1')],
                    ['label' => 'The Middle', 'title' => 'The Middle', 'body' => 'The sweet spot between scrappy and cinematic. Planned shoots with lean crews that deliver a high volume of good-looking, platform-ready content.', 'image' => $img('content-creation', 'tab-2')],
                    ['label' => 'Hi-Fi', 'title' => 'Hi-Fi', 'body' => 'Full production for launches and hero campaigns: concept, casting, locations, crew and post, still designed from the start to perform on social.', 'image' => $img('content-creation', 'tab-3')],
                ],
            ],
            [
                'type' => 'feature', 'id' => 'live-events', 'nav' => 'Live Events',
                'eyebrow' => 'Where URL meets IRL',
                'title' => 'Live event coverage',
                'body' => ['Nothing beats the energy of being in the room, but only so many people can be. We capture launches, trade shows, activations and festivals in real time, sharing the moment as it happens and building a library of content that keeps working long after the lights go down.'],
                'image' => $img('content-creation', 'feature'),
            ],
            $faq,
        ],
    ],

    /* ------------------------------------------------------------------ */
    [
        'slug' => 'paid-social-media',
        'title' => 'Paid Social Media Advertising Services',
        'nav_title' => 'Paid Social',
        'short_title' => 'Paid Social',
        'category' => 'paid',
        'tagline' => 'The right idea, the right people, the right moment.',
        'summary' => "Performance-driven paid social that amplifies what already works.\n\nWe plan, build and optimise campaigns using creative made for each platform, so your budget buys attention people actually want to give.",
        'deliverables' => ['Media planning', 'Creative testing', 'Audience targeting', 'Budget pacing', 'Conversion tracking', 'Scale & optimise'],
        'icon' => 'target',
        'illustration' => $img('paid-social-media', 'hero-icon'),
        'card_image' => $img('paid-social-media', 'card'),
        'is_featured' => true,
        'sort_order' => 6,
        'seo_title' => 'Paid Social Media Advertising Agency',
        'seo_description' => 'Paid social advertising with media planning, platform-native creative, audience targeting, testing and transparent reporting.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'title' => 'A custom plan, built to scale',
                'body' => ['Our paid specialists know how each platform rewards relevance and how audiences behave differently from one feed to the next. We pair that fluency with creative designed for the format, then test, learn and reallocate budget toward what genuinely moves the business.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'What you get from our', 'title_strong' => 'paid social advertising',
                'cards' => [
                    ['title' => 'Media planning', 'body' => 'Journey mapping, audience segmentation and a multi-platform plan matched to your goals.', 'image' => $img('paid-social-media', 'deliverable-1')],
                    ['title' => 'Native creative', 'body' => 'Ads that look and feel like they belong in the feed, produced in testable variations.', 'image' => $img('paid-social-media', 'deliverable-2')],
                    ['title' => 'Campaign build', 'body' => 'Clean account structures, tracking and naming conventions that make results easy to read.', 'image' => $img('paid-social-media', 'deliverable-3')],
                    ['title' => 'Optimisation', 'body' => 'Ongoing testing, pacing and budget shifts based on what the data is actually saying.', 'image' => $img('paid-social-media', 'deliverable-4')],
                    ['title' => 'Transparent reporting', 'body' => 'Clear dashboards and plain-language summaries tied to the metrics that matter to you.', 'image' => $img('paid-social-media', 'deliverable-5')],
                ],
            ],
            [
                'type' => 'process', 'id' => 'how-we-work', 'nav' => 'How We Work',
                'eyebrow' => 'How we work',
                'title' => 'From plan to performance',
                'steps' => [
                    ['title' => 'Plan', 'body' => 'We study your customer journey, competitors and audience segments to build a tailored multi-platform plan with clear goals.', 'image' => $img('paid-social-media', 'step-1')],
                    ['title' => 'Create', 'body' => 'We produce native ad creative in multiple variations so we can learn quickly which ideas, hooks and formats land.', 'image' => $img('paid-social-media', 'step-2')],
                    ['title' => 'Launch', 'body' => 'Campaigns go live with tracking verified, budgets paced and audiences structured for clean learning.', 'image' => $img('paid-social-media', 'step-3')],
                    ['title' => 'Optimise', 'body' => 'We test continuously, cut what underperforms and scale what works, reporting honestly along the way.', 'image' => $img('paid-social-media', 'step-4')],
                ],
            ],
            $proof(),
            $faq,
        ],
    ],

    /* ------------------------------------------------------------------ */
    [
        'slug' => 'influencer-marketing',
        'title' => 'Influencer Marketing Services',
        'nav_title' => 'Influencer Marketing',
        'short_title' => 'Influencer Marketing',
        'category' => 'organic',
        'tagline' => 'Make the creator economy work for you.',
        'summary' => "Creator partnerships that feel like recommendations, not ads.\n\nWe handle every part of the influencer relationship, from finding the right voices to contracts, content, amplification and reporting.",
        'deliverables' => ['Creator sourcing', 'Vetting & briefing', 'Contracting', 'Whitelisting', 'Campaign management', 'Performance reporting'],
        'icon' => 'star',
        'illustration' => $img('influencer-marketing', 'hero-icon'),
        'card_image' => $img('influencer-marketing', 'card'),
        'is_featured' => true,
        'sort_order' => 7,
        'seo_title' => 'Influencer Marketing Services',
        'seo_description' => 'Influencer marketing programs with creator discovery, vetting, contracting, campaign management, paid amplification and reporting.',
        'blocks' => [
            [
                'type' => 'process', 'id' => 'overview', 'nav' => 'Overview',
                'eyebrow' => 'We speak creator',
                'title' => 'Fit first, followers second',
                'steps' => [
                    ['title' => 'We find the right people, not just the biggest audiences', 'body' => 'We look past follower counts to understand who a creator really reaches, how their community responds and whether your brand fits naturally in their world.', 'image' => $img('influencer-marketing', 'step-1')],
                    ['title' => 'We brief for creativity, not control', 'body' => 'Clear goals and guardrails, then room for creators to do what they do best, because their audience can smell a script from a mile away.', 'image' => $img('influencer-marketing', 'step-2')],
                    ['title' => 'We handle the admin', 'body' => 'Outreach, negotiation, contracts, usage rights, payments and disclosure compliance, all managed so your team does not have to.', 'image' => $img('influencer-marketing', 'step-3')],
                    ['title' => 'We amplify what works', 'body' => 'The best creator content gets a second life through whitelisting and paid support, extending reach to audiences beyond the creator’s own.', 'image' => $img('influencer-marketing', 'step-4')],
                ],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'What you get from our', 'title_strong' => 'influencer marketing',
                'cards' => [
                    ['title' => 'Discovery and fit', 'body' => 'Creator research, shortlists and brand-fit assessments with clear recommendations.', 'image' => $img('influencer-marketing', 'deliverable-1')],
                    ['title' => 'Partnership management', 'body' => 'Outreach, negotiation, contracting and relationship management from first message to final post.', 'image' => $img('influencer-marketing', 'deliverable-2')],
                    ['title' => 'Content and compliance', 'body' => 'Briefs, approvals and disclosure checks that protect the brand without killing the creativity.', 'image' => $img('influencer-marketing', 'deliverable-3')],
                    ['title' => 'Amplification', 'body' => 'Whitelisting and paid support to scale top-performing creator content.', 'image' => $img('influencer-marketing', 'deliverable-4')],
                    ['title' => 'Measurement', 'body' => 'Reporting on reach, engagement, sentiment and the business outcomes the program was built for.', 'image' => $img('influencer-marketing', 'deliverable-5')],
                ],
            ],
            $proof(),
            $faq,
        ],
    ],
];
