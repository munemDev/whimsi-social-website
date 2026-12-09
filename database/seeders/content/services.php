<?php

/*
| Service pages. Each page is an ordered list of blocks rendered by
| resources/views/services/blocks/{type}.blade.php. Blocks with a 'nav'
| label appear in the sticky in-page navigation. All copy is original
| Whimsi Social copy.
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
    'eyebrow' => 'Show, don’t tell', 'title' => 'Projects worth a look',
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
        'tagline' => 'Where your brand learns out loud.',
        'summary' => "Organic social media marketing for brands that want a following with substance, not just a full posting calendar.\n\nWe blend platform-native content, genuine participation in the conversation and sharp audience listening, so your unpaid channels get smarter and more valuable every month.",
        'deliverables' => ['Channel strategy', 'Content themes', 'Publishing', 'Community participation', 'Social listening', 'Monthly insight reports'],
        'icon' => 'rocket',
        'illustration' => $img('organic-social-media', 'hero-icon'),
        'card_image' => $img('organic-social-media', 'card'),
        'is_featured' => false,
        'sort_order' => 1,
        'seo_title' => 'Organic Social Media Marketing Agency',
        'seo_description' => 'Organic social media marketing from Whimsi Social: platform-native content, real community participation and audience listening that grows reach you own.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'title' => 'Why organic deserves more credit',
                'body' => ['Organic social is often handed whatever time is left at the end of the week. That is a missed opportunity. Your unpaid channels are where you can test ideas for free, hear customers describe your product in their own words and build relationships that do not vanish when the ad budget does. Organic social media marketing uses content, conversation and community participation to grow visibility, trust and a running supply of audience insight.'],
                'panel' => [
                    'left' => 'We pay attention to more than post counts. We track the phrases your audience borrows, the formats they bookmark, the questions that resurface every month and the fans who jump in to answer before we can.',
                    'right' => 'Those signals make organic social a live focus group as well as a distribution channel, feeding smarter choices for content, campaigns, product launches and the rest of your marketing mix.',
                ],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'Inside our', 'title_strong' => 'organic social media programs',
                'cards' => [
                    ['title' => 'Audience and channel plan', 'body' => 'Pin down who you are really for, which platforms deserve a seat at the table and what each one should achieve.', 'image' => $img('organic-social-media', 'deliverable-1')],
                    ['title' => 'Content made per platform', 'body' => 'Recurring formats and story themes designed for the way each app is actually used, never one asset cropped five ways.', 'image' => $img('organic-social-media', 'deliverable-2')],
                    ['title' => 'Conversation and listening', 'body' => 'Active participation in comments, trends and niche communities, plus listening that catches what people say when you are not tagged.', 'image' => $img('organic-social-media', 'deliverable-3')],
                    ['title' => 'Fan growth programs', 'body' => 'Rituals, series and shout-outs that give casual followers a reason to become regulars, and regulars a reason to recommend you.', 'image' => $img('organic-social-media', 'deliverable-4')],
                    ['title' => 'Insight reports', 'body' => 'A monthly read on what landed, what flopped and the patterns hiding between the numbers.', 'image' => $img('organic-social-media', 'deliverable-5')],
                    ['title' => 'Continuous testing', 'body' => 'Hooks, formats, lengths and posting windows tested on purpose, so the program levels up every quarter.', 'image' => $img('organic-social-media', 'deliverable-6')],
                ],
            ],
            [
                'type' => 'steps', 'id' => 'how-it-connects', 'nav' => 'How It Connects',
                'eyebrow' => 'The Whimsi loop',
                'title' => 'Tune in, create, show up, level up',
                'body' => 'First we agree who organic social is for and what it needs to deliver. Next we shape content themes the team can make again and again. Then we post and participate with real consistency. Finally we study what the audience did and pipe those lessons into the next round of content, campaigns and planning.',
                'steps' => [
                    ['title' => 'Tune in', 'body' => 'Agree on the audience and the business result organic social is responsible for.', 'image' => $img('organic-social-media', 'step-1')],
                    ['title' => 'Create', 'body' => 'Develop recurring content themes and formats the team can produce reliably, week in and week out.', 'image' => $img('organic-social-media', 'step-2')],
                    ['title' => 'Show up', 'body' => 'Post and participate on a steady rhythm, inside approved brand guardrails.', 'image' => $img('organic-social-media', 'step-3')],
                    ['title' => 'Level up', 'body' => 'Translate audience behaviour into changes that make next month sharper.', 'image' => $img('organic-social-media', 'step-4')],
                ],
            ],
            $fit('We click best with brands that already have a real product, a point of view and customers who care. We can run the full program or slot in beside your in-house team and other agencies without stepping on anyone’s toes.', [
                'More of the right people finding you',
                'Livelier comments and warmer sentiment',
                'Quicker creative lessons and less wasted effort',
                'Stronger signals of intent on your website',
                'Better-qualified leads and enquiries',
                'Audience insight other teams can put to work',
            ]),
            [
                'type' => 'columns', 'id' => 'the-operation', 'nav' => 'The Operation',
                'title' => 'Where organic sits in the bigger plan',
                'columns' => [
                    ['title' => 'The starting point', 'body' => ['Organic never lives in a silo for us. We begin with your business goals and brand, then link audience reactions, recurring content and community activity back to the wider marketing plan.', 'If the groundwork is shaky, we start with discovery interviews, a channel and competitor review and a hands-on workshop that sets the organic rules of the road: themes, channel jobs, community behaviour and the numbers we will watch.']],
                    ['title' => 'What builds up over time', 'body' => ['Individual posts come and go. What lasts is the library of phrases, questions, fans and creative lessons your brand collects along the way.', 'We stay hands-on with execution, so the strategy keeps moving. Weekly touchpoints, monthly reports, quarterly reviews and a yearly plan keep everything joined up.']],
                    ['title' => 'Organic + paid, better together', 'body' => ['Organic shows you, at no media cost, which ideas people genuinely respond to.', 'Paid carries those proven ideas further, faster and to the exact audiences you need. Lessons travel in both directions, so each side makes the other smarter.']],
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
        'tagline' => 'Your channels, handled with care (and personality).',
        'summary' => "Day-to-day publishing, replies and moderation run by people who are online for a living and love it.\n\nOur social media managers keep your channels consistent, catch issues early and make every interaction feel like it came from a real human, because it did.",
        'deliverables' => ['Daily publishing', 'Replies & DMs', 'Moderation', 'Brand voice guide', 'Escalation plan', 'Monthly reporting'],
        'icon' => 'chat',
        'illustration' => $img('social-media-management', 'hero-icon'),
        'card_image' => $img('social-media-management', 'card'),
        'is_featured' => true,
        'sort_order' => 2,
        'seo_title' => 'Social Media Management Services',
        'seo_description' => 'Social media management from Whimsi Social: daily publishing, replies, moderation and plain-English reporting run by senior, always-on channel managers.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'title' => 'The steady hands behind a lively feed',
                'body' => ['Social never closes. Comments land at midnight, trends appear before lunch and someone is always asking about shipping. Our managers keep a close eye on all of it, so your brand stays responsive, recognisable and warm, while your own team gets its calendar back from approval chains and copy-and-paste replies.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'What’s included in our', 'title_strong' => 'social media management',
                'cards' => [
                    ['title' => 'Publishing and channel care', 'body' => 'Scheduling, formatting and profile upkeep, so every post goes out at a smart time, in the right shape, on the right app.', 'image' => $img('social-media-management', 'deliverable-1')],
                    ['title' => 'Replies with personality', 'body' => 'Comments and DMs answered in your voice, with agreed rules for when to help, cheer someone on or let a thread be.', 'image' => $img('social-media-management', 'deliverable-2')],
                    ['title' => 'Moderation and safety', 'body' => 'Spam, trolls and touchy moments handled calmly, with escalation routes your legal and comms teams have approved.', 'image' => $img('social-media-management', 'deliverable-3')],
                    ['title' => 'Reports people actually read', 'body' => 'A monthly round-up in plain English: what happened, why it matters and what we are adjusting next.', 'image' => $img('social-media-management', 'deliverable-4')],
                ],
            ],
            [
                'type' => 'tabs', 'id' => 'success', 'nav' => 'Success',
                'eyebrow' => 'Three modes', 'title' => 'How we keep your feed alive',
                'tabs' => [
                    ['label' => 'Spark', 'title' => 'Spark', 'body' => 'We follow the right accounts, start conversations before anyone asks and post prompts that get followers chatting with each other, so your page feels like a place people hang out rather than a noticeboard.', 'image' => $img('social-media-management', 'tab-1')],
                    ['label' => 'Respond', 'title' => 'Respond', 'body' => 'When a trend takes off, a fan tags you or news breaks, we move quickly with on-brand replies and timely posts, using pre-agreed guardrails so going fast never means going off-script.', 'image' => $img('social-media-management', 'tab-2')],
                    ['label' => 'Resolve', 'title' => 'Resolve', 'body' => 'A complaint handled well can create a fan for life. We cool things down, route issues to the right people, follow up publicly when it helps and log recurring problems so they get fixed at the source.', 'image' => $img('social-media-management', 'tab-3')],
                ],
            ],
            $faq,
        ],
    ],

    /* ------------------------------------------------------------------ */
    [
        'slug' => 'community-management',
        'title' => 'Community Management That Gives Your Brand a Pulse',
        'nav_title' => 'Community Management',
        'short_title' => 'Community Management',
        'category' => 'organic',
        'tagline' => 'Small replies. Big feelings.',
        'summary' => "We help brands listen closely, join in naturally and respond with care across social, so comment threads become relationships, ideas and real business action.\n\nWell-trained people, sensible guardrails and an insight loop that reaches far beyond the social team.",
        'deliverables' => ['Engagement', 'Moderation', 'Escalation', 'Voice guidelines', 'Insight reports'],
        'icon' => 'heart',
        'illustration' => $img('community-management', 'hero-icon'),
        'card_image' => $img('community-management', 'card'),
        'is_featured' => false,
        'sort_order' => 3,
        'seo_title' => 'Community Management for Social Brands',
        'seo_description' => 'Community management that listens, replies and protects your brand on social, then turns every comment thread into insight for product, service and sales.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'eyebrow' => 'Why it matters',
                'title' => 'Your comment section is a goldmine',
                'body' => ['Every thread holds unfiltered language, honest questions, small frustrations and big excitement that no dashboard will surface on its own. Social media community management catches it. We reply in the moment, then package what we hear into practical recommendations for your content, product, customer service and sales teams.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'eyebrow' => 'The essentials', 'title_lead' => 'Live conversation, plus', 'title_strong' => 'insight you can act on',
                'cards' => [
                    ['title' => 'Engagement', 'body' => 'Quick, on-voice replies to comments, mentions and DMs on every channel you are active on.', 'image' => $img('community-management', 'deliverable-1')],
                    ['title' => 'Moderation', 'body' => 'Consistent house rules that keep spaces friendly and safe without stripping out the fun.', 'image' => $img('community-management', 'deliverable-2')],
                    ['title' => 'Escalation', 'body' => 'Pre-agreed routes for service issues, sensitive subjects and potential crises, mapped with your team before launch.', 'image' => $img('community-management', 'deliverable-3')],
                    ['title' => 'Insight reports', 'body' => 'Regular round-ups of themes, mood and opportunities, written for the people who can do something about them.', 'image' => $img('community-management', 'deliverable-4')],
                ],
            ],
            [
                'type' => 'process', 'id' => 'how-it-connects', 'nav' => 'How It Connects',
                'eyebrow' => 'How it flows',
                'title' => 'Listen, reply, protect, report',
                'body' => 'We absorb your voice, agree when to help, cheer, joke or hand off, then give trained community managers the context to reply consistently and share what they learn.',
                'steps' => [
                    ['title' => 'Absorb the voice', 'body' => 'Get crystal clear on how the brand sounds before a single reply goes out.'],
                    ['title' => 'Agree the playbook', 'body' => 'Decide together when to help, cheer, play along or pass it up the chain.'],
                    ['title' => 'Brief the team', 'body' => 'Trained community managers reply with context, empathy and good judgement.'],
                    ['title' => 'Pass it on', 'body' => 'Patterns and ideas travel back to the teams who can act on them.'],
                ],
            ],
            $fit('We are a natural match for established brands with active or fast-growing audiences, complex products or regulated categories, where every public reply carries real weight.', [
                'Quicker, steadier response times',
                'Warmer sentiment and fewer flare-ups',
                'A clear record of recurring issues',
                'More fans standing up for you',
                'Customer insight that reaches product and service teams',
                'Peace of mind that your voice is in safe hands',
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
        'tagline' => 'Know the why before you post.',
        'summary' => "Lay the groundwork for social growth that means something to the business.\n\nWe build a social media strategy grounded in research, audience understanding and clear commercial goals, so every post has a job to do.",
        'deliverables' => ['Audience & competitor research', 'Platform strategy', 'Content pillars', 'Posting rhythm', 'Community growth plan', 'Measurement framework'],
        'icon' => 'compass',
        'illustration' => $img('social-media-strategy', 'hero-icon'),
        'card_image' => $img('social-media-strategy', 'card'),
        'is_featured' => true,
        'sort_order' => 4,
        'seo_title' => 'Social Media Strategy & Audit Services',
        'seo_description' => 'Social media strategy and audits from Whimsi Social: audience research, channel roles, content pillars and KPIs in one practical playbook your team can use.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'our-way', 'nav' => 'Our Approach',
                'eyebrow' => 'Social media strategy',
                'title' => 'How we plan',
                'body' => ['Good social starts with curiosity. Before anything gets posted, we get to know your audience, your category and your commercial goals, then decide where your brand should show up, what it should say and how everyone will know it is working.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'your-playbook', 'nav' => 'Your Playbook',
                'title_lead' => 'What you walk away with from', 'title_strong' => 'our social media strategy',
                'body' => 'The research and planning phase typically takes four to six weeks. At the end you get a clear, usable plan your team can pick up and run with on day one.',
                'cards' => [
                    ['title' => 'Audit and landscape', 'body' => 'A candid look at your channels, competitors and category chatter, with priorities ranked.', 'image' => $img('social-media-strategy', 'deliverable-1')],
                    ['title' => 'Audience profiles', 'body' => 'Who you are actually speaking to, where they hang out online and what grabs their attention.', 'image' => $img('social-media-strategy', 'deliverable-2')],
                    ['title' => 'Channel roles', 'body' => 'Which platforms earn a place, what each is responsible for and how they support each other.', 'image' => $img('social-media-strategy', 'deliverable-3')],
                    ['title' => 'Content pillars', 'body' => 'Recurring themes, formats and tone that keep the brand recognisable without going stale.', 'image' => $img('social-media-strategy', 'deliverable-4')],
                    ['title' => 'Community plan', 'body' => 'How you will attract, welcome and look after the people who decide to follow along.', 'image' => $img('social-media-strategy', 'deliverable-5')],
                    ['title' => 'Measurement framework', 'body' => 'KPIs mapped to business goals, with a reporting rhythm everyone can follow.', 'image' => $img('social-media-strategy', 'deliverable-6')],
                ],
            ],
            [
                'type' => 'feature', 'id' => 'ongoing-advisory', 'nav' => 'Ongoing Advisory',
                'eyebrow' => 'After launch',
                'title' => 'Ongoing strategic advisory',
                'body' => ['A plan is a living thing. Businesses pivot, audiences drift and platforms rewrite their rules. Our advisory retainer keeps a senior strategist on call for quarterly reviews, campaign planning, new-platform decisions and those “is this trend for us?” moments.'],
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
        'tagline' => 'Made to be saved, shared and sent.',
        'summary' => "Content with a reason to exist.\n\nWe turn strategy into posts people rewatch, save and forward, from quick vertical video to full campaign shoots, crafted for the way each platform is really used.",
        'deliverables' => ['Concepting', 'Vertical video', 'Photography', 'Motion graphics', 'Campaign video', 'Live event coverage', 'On-camera talent'],
        'icon' => 'camera',
        'illustration' => $img('content-creation', 'hero-icon'),
        'card_image' => $img('content-creation', 'card'),
        'is_featured' => true,
        'sort_order' => 5,
        'seo_title' => 'Social Media Content Creation Agency',
        'seo_description' => 'Social media content creation from Whimsi Social: short-form video, photography, motion design and event coverage made natively for every platform you use.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'eyebrow' => 'Made by people who post',
                'title' => 'Feed-native content needs feed-native makers',
                'body' => ['Content that feels like a creator made it usually comes from, well, a creator. Our producers, editors, photographers and on-camera talent spend their own time on the platforms they make for, so they know the pacing, humour and visual cues that make a post feel at home rather than like an ad that wandered in by mistake.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'What we make', 'title_strong' => 'for your channels',
                'cards' => [
                    ['title' => 'Ideas and planning', 'body' => 'Concepts, content calendars, recurring series and captions that sound like your brand on a great day.', 'image' => $img('content-creation', 'deliverable-1')],
                    ['title' => 'Production', 'body' => 'Studio and on-location shoots, event capture and creator-style filming, planned to get the most usable content from every day on set.', 'image' => $img('content-creation', 'deliverable-2')],
                    ['title' => 'Post-production', 'body' => 'Editing, motion design, captions and sound shaped for each platform’s format and rhythm.', 'image' => $img('content-creation', 'deliverable-3')],
                    ['title' => 'Asset libraries', 'body' => 'Tidy, rights-cleared content libraries so your team can find and reuse the good stuff in seconds.', 'image' => $img('content-creation', 'deliverable-4')],
                ],
            ],
            [
                'type' => 'tabs', 'id' => 'capabilities', 'nav' => 'Capabilities',
                'eyebrow' => 'Production levels', 'title' => 'A content tier for every brief',
                'tabs' => [
                    ['label' => 'Quick & Scrappy', 'title' => 'Quick & Scrappy', 'body' => 'Fast, phone-shot and deliberately unfussy. Creator-led content that blends into the feed and lets you join a conversation while it is still happening.', 'image' => $img('content-creation', 'tab-1')],
                    ['label' => 'Planned & Punchy', 'title' => 'Planned & Punchy', 'body' => 'The happy medium. Organised shoots with small crews that produce plenty of polished, platform-ready content without a blockbuster budget.', 'image' => $img('content-creation', 'tab-2')],
                    ['label' => 'Big & Bold', 'title' => 'Big & Bold', 'body' => 'Full-scale production for launches and flagship campaigns, covering concept, casting, locations, crew and post, and designed from day one to work on social.', 'image' => $img('content-creation', 'tab-3')],
                ],
            ],
            [
                'type' => 'feature', 'id' => 'live-events', 'nav' => 'Live Events',
                'eyebrow' => 'Out in the wild',
                'title' => 'Live event coverage',
                'body' => ['Being there in person is magic, but most of your audience can’t make it. We cover launches, trade shows, pop-ups and festivals as they happen, bringing followers into the moment and leaving you with a content library that stays useful long after the event wraps.'],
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
        'tagline' => 'Put budget behind ideas people already love.',
        'summary' => "Paid social that scales what is already resonating.\n\nWe plan, launch and fine-tune campaigns with creative built for each platform, so your spend reaches people who are genuinely glad to see it.",
        'deliverables' => ['Media planning', 'Creative testing', 'Audience targeting', 'Budget pacing', 'Conversion tracking', 'Scaling'],
        'icon' => 'target',
        'illustration' => $img('paid-social-media', 'hero-icon'),
        'card_image' => $img('paid-social-media', 'card'),
        'is_featured' => true,
        'sort_order' => 6,
        'seo_title' => 'Paid Social Advertising Agency',
        'seo_description' => 'Paid social advertising from Whimsi Social: media planning, native ad creative, audience targeting, constant testing and transparent, plain-English reporting.',
        'blocks' => [
            [
                'type' => 'intro', 'id' => 'overview', 'nav' => 'Overview',
                'title' => 'Smart spend, built to grow',
                'body' => ['Our paid social specialists understand what each platform rewards and how audiences behave differently from app to app. We combine that know-how with creative cut for the format, then test, learn and move budget toward whatever is genuinely driving results.'],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'What’s included in our', 'title_strong' => 'paid social advertising',
                'cards' => [
                    ['title' => 'Media planning', 'body' => 'Customer journey mapping, audience segments and a cross-platform plan tied to your targets.', 'image' => $img('paid-social-media', 'deliverable-1')],
                    ['title' => 'Native creative', 'body' => 'Ads that feel at home in the feed, produced in variations made for testing.', 'image' => $img('paid-social-media', 'deliverable-2')],
                    ['title' => 'Campaign build', 'body' => 'Tidy account structure, tracking and naming so results are simple to read.', 'image' => $img('paid-social-media', 'deliverable-3')],
                    ['title' => 'Optimisation', 'body' => 'Regular testing, pacing and budget moves guided by what the data actually shows.', 'image' => $img('paid-social-media', 'deliverable-4')],
                    ['title' => 'Transparent reporting', 'body' => 'Clear dashboards and plain-English summaries focused on the numbers you care about.', 'image' => $img('paid-social-media', 'deliverable-5')],
                ],
            ],
            [
                'type' => 'process', 'id' => 'how-we-work', 'nav' => 'How We Work',
                'eyebrow' => 'The process',
                'title' => 'From first plan to steady growth',
                'steps' => [
                    ['title' => 'Plan', 'body' => 'We map your customer journey, competitors and audience segments into a multi-platform plan with clear targets.', 'image' => $img('paid-social-media', 'step-1')],
                    ['title' => 'Create', 'body' => 'We produce ad creative in several versions so we can learn fast which hooks, ideas and formats connect.', 'image' => $img('paid-social-media', 'step-2')],
                    ['title' => 'Launch', 'body' => 'Campaigns go live with tracking checked, budgets paced and audiences structured for clean results.', 'image' => $img('paid-social-media', 'step-3')],
                    ['title' => 'Optimise', 'body' => 'We keep testing, trim what lags, scale what wins and report honestly the whole way.', 'image' => $img('paid-social-media', 'step-4')],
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
        'tagline' => 'Creators your audience already trusts.',
        'summary' => "Creator partnerships that feel like a friend’s recommendation, not an ad break.\n\nWe run every part of the relationship, from discovery and contracts to content, amplification and reporting.",
        'deliverables' => ['Creator discovery', 'Vetting & briefing', 'Contracting', 'Whitelisting', 'Campaign management', 'Performance reporting'],
        'icon' => 'star',
        'illustration' => $img('influencer-marketing', 'hero-icon'),
        'card_image' => $img('influencer-marketing', 'card'),
        'is_featured' => true,
        'sort_order' => 7,
        'seo_title' => 'Influencer & Creator Marketing Agency',
        'seo_description' => 'Influencer marketing from Whimsi Social: creator discovery, vetting, contracts, briefs, whitelisting and reporting for partnerships that feel authentic.',
        'blocks' => [
            [
                'type' => 'process', 'id' => 'overview', 'nav' => 'Overview',
                'eyebrow' => 'How we pick creators',
                'title' => 'Fit first, followers second',
                'steps' => [
                    ['title' => 'Right voices over big numbers', 'body' => 'We look beyond follower counts to see who a creator actually reaches, how their audience reacts and whether your brand slots naturally into their world.', 'image' => $img('influencer-marketing', 'step-1')],
                    ['title' => 'Briefs that leave room to play', 'body' => 'We set clear goals and guardrails, then let creators do their thing, because audiences can spot a script instantly.', 'image' => $img('influencer-marketing', 'step-2')],
                    ['title' => 'All the paperwork, handled', 'body' => 'Outreach, negotiation, contracts, usage rights, payments and disclosure checks, all managed so your team can stay focused.', 'image' => $img('influencer-marketing', 'step-3')],
                    ['title' => 'Boost the standouts', 'body' => 'Top-performing creator content gets extra reach through whitelisting and paid support, landing in front of audiences beyond the creator’s own.', 'image' => $img('influencer-marketing', 'step-4')],
                ],
            ],
            [
                'type' => 'deliverables', 'id' => 'what-you-get', 'nav' => 'What You Get',
                'title_lead' => 'What’s included in our', 'title_strong' => 'influencer marketing',
                'cards' => [
                    ['title' => 'Discovery and fit', 'body' => 'Creator research, shortlists and brand-fit scoring with clear recommendations.', 'image' => $img('influencer-marketing', 'deliverable-1')],
                    ['title' => 'Partnership management', 'body' => 'Outreach, negotiation, contracts and relationship care from first DM to final post.', 'image' => $img('influencer-marketing', 'deliverable-2')],
                    ['title' => 'Content and compliance', 'body' => 'Briefs, approvals and disclosure checks that keep the brand safe without flattening the creativity.', 'image' => $img('influencer-marketing', 'deliverable-3')],
                    ['title' => 'Amplification', 'body' => 'Whitelisting and paid support to stretch the reach of top creator content.', 'image' => $img('influencer-marketing', 'deliverable-4')],
                    ['title' => 'Measurement', 'body' => 'Reporting on reach, engagement, sentiment and the business goals the program was designed to move.', 'image' => $img('influencer-marketing', 'deliverable-5')],
                ],
            ],
            $proof(),
            $faq,
        ],
    ],
];
