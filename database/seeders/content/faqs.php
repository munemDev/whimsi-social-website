<?php

$brand = config('brand.name');

return [
    'home' => [
        ["What does {$brand} actually do?", "We are a full-service social media agency. We build strategy, create platform-native content, manage channels and communities, run creator partnerships and plan paid social, all with one goal: helping your brand earn a genuine place in its audience’s feed."],
        ['What kinds of brands do you work with?', 'Established and growing brands across consumer goods, food and beverage, retail, fashion, wellness, B2B and industrial categories. If you have a real product and an audience worth building a relationship with, we would like to hear from you.'],
        ['Do we have to sign up for everything?', 'No. Some partners hire us for one capability, such as a strategy playbook or influencer program. Others bring us in for the whole social operation. We will recommend the setup that fits your goals and budget.'],
        ['How do you measure success?', 'We agree on goals and KPIs before work starts and tie them to business outcomes, not just likes. Reporting covers reach and engagement, community health, content learning and, where tracking allows, traffic, leads and sales.'],
        ['Can you work alongside our in-house team or other agencies?', 'Absolutely. We regularly collaborate with internal marketing teams and partner agencies. We set clear roles, shared calendars and communication rhythms so everyone knows who owns what.'],
        ['How do we get started?', 'Fill out the contact form or give us a call. A senior team member will review your note, reply within one business day and set up a short discovery call to understand what you need.'],
    ],
    'services' => [
        ['What size of organisation is the best fit?', 'We are best suited to established mid-market and national brands, and to ambitious growing companies ready to invest consistently in social.'],
        ['How do you know if the whole social program is working?', 'We connect channel metrics to business goals agreed up front, review them monthly and step back each quarter to decide what to keep, change or stop.'],
        ['Which services can you provide?', 'Strategy, organic social, social media management, community management, content creation, influencer marketing and paid social, individually or as an integrated program.'],
        ['Can you act as an extension of our team?', 'Yes. Many partners treat us as their embedded social team, with shared tools, regular check-ins and direct access to senior people.'],
    ],
    'contact' => [
        ['What should I include in my message?', 'A little about your brand, what you want social to achieve, which channels you are active on today and any timing or budget context. Rough notes are fine.'],
        ['Do you have a minimum engagement?', 'Engagement sizes vary by scope. Share your budget range in the form and we will be upfront about what is realistic.'],
        ['Can you work alongside our current agency?', 'Yes. We are comfortable collaborating with media, PR, creative and digital agencies, and we define responsibilities clearly from day one.'],
        ['How quickly can we start?', 'Strategy projects can typically begin within two to three weeks of sign-off. Always-on programs follow a short onboarding period so we can learn your brand properly.'],
        ['Are you hiring?', 'We are always happy to meet talented people. Send a note through the form with a link to your work and tell us what you would love to do.'],
    ],
    'service:organic-social-media' => [
        ['Which platforms can an organic program include?', 'Any platform your audience genuinely uses, typically a mix of Instagram, TikTok, LinkedIn, YouTube, Facebook and emerging channels, each with a defined role.'],
        ['Can organic social improve paid and search performance?', 'Yes. Organic testing reveals which ideas and formats resonate, which makes paid creative stronger, and active communities create the branded search and mentions that support discoverability.'],
        ['What is the difference between organic social and social media management?', 'Organic social is the strategy and creative system for unpaid channels. Management is the day-to-day operation of publishing, replying and reporting. Most programs combine both.'],
    ],
    'service:social-media-management' => [
        ['Does management include comments and direct messages?', 'Yes. Community care, including comments, mentions and DMs, is a core part of every management program, with response times agreed up front.'],
        ['What reporting should we expect?', 'A monthly report with performance, highlights, learnings and next steps, plus a quarterly review that steps back to look at the bigger picture.'],
        ['What happens out of hours or during a crisis?', 'We agree coverage hours and an escalation playbook during onboarding, including who to contact and how quickly, so sensitive moments are handled calmly.'],
    ],
    'service:community-management' => [
        ['How do you protect brand safety during engagement?', 'Through voice guidelines, approved response libraries, clear escalation paths and trained community managers who know when not to reply.'],
        ['How are community insights used beyond social?', 'We summarise recurring themes and share them with the teams who can act, such as product, customer service and sales, in a format they can actually use.'],
        ['What does onboarding look like?', 'A voice workshop, a review of past conversations, agreement on rules and escalation contacts, then a supervised ramp-up period before full coverage begins.'],
    ],
    'service:social-media-strategy' => [
        ['When does a brand need a new strategy or audit?', 'When growth stalls, the business changes direction, new platforms appear, teams change or it is no longer clear what social is supposed to achieve.'],
        ['What do we receive at the end?', 'A practical playbook covering audience, channel roles, content pillars, cadence, community approach and a measurement framework, plus a walkthrough session with your team.'],
        ['Can you hand the strategy to our in-house team?', 'Yes. Many partners run the playbook themselves and keep us on an advisory retainer for reviews and big decisions.'],
    ],
    'service:content-creation' => [
        ['How do you keep content accurate for technical or regulated brands?', 'Subject-matter reviews are built into the workflow, with clear approval steps and documented claims guidance agreed during onboarding.'],
        ['Can you shoot on location or at live events?', 'Yes. We regularly produce at factories, stores, trade shows, festivals and customer locations, as well as in studio.'],
        ['Who owns the content you create?', 'Ownership and usage rights are defined in our agreement. Typically the brand owns final deliverables, with any talent or music rights documented clearly.'],
    ],
    'service:paid-social-media' => [
        ['How does organic social inform paid testing?', 'Organic performance shows which ideas and formats already resonate, giving paid campaigns a head start and reducing wasted spend.'],
        ['Do you need to manage the media budget directly?', 'Not necessarily. We can run campaigns in your ad accounts with your billing, or manage spend on your behalf, whichever suits your finance team.'],
        ['Which platforms do you advertise on?', 'Meta, TikTok, LinkedIn, YouTube, Pinterest, Snapchat and Reddit, chosen based on where your audience is and what you need to achieve.'],
    ],
    'service:influencer-marketing' => [
        ['Do you use a fixed roster of creators?', 'No. Every program starts with fresh discovery based on audience fit, so you get creators who are right for your brand rather than whoever is on a list.'],
        ['What affects campaign timelines?', 'Creator availability, contracting, content approvals and usage rights. A typical campaign runs six to ten weeks from brief to final reporting.'],
        ['How do you handle disclosure and compliance?', 'Every partnership includes clear disclosure requirements, and we review content before it goes live to make sure it meets platform and advertising rules.'],
    ],
];
