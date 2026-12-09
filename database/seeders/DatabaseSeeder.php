<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds original development content. Everything flagged is_placeholder or
 * is_concept must be replaced or approved before launch (see
 * docs/implementation-status.md → "Missing business information").
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->services();
            $this->caseStudies();
            $this->industries();
            $this->testimonials();
            $this->faqs();
            $this->team();
        });
    }

    private function services(): void
    {
        foreach (require __DIR__.'/content/services.php' as $data) {
            Service::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }

    private function caseStudies(): void
    {
        foreach (require __DIR__.'/content/case-studies.php' as $data) {
            $study = CaseStudy::updateOrCreate(['slug' => $data['slug']], $data + ['published_at' => now()]);

            $study->media()->delete();
            foreach (range(1, 4) as $i) {
                $study->media()->create([
                    'type' => 'image',
                    'path' => "assets/images/portfolio/{$study->slug}-gallery-{$i}.webp",
                    'alt' => "{$study->client_name} concept project: social media content example {$i} of 4",
                    'sort_order' => $i,
                ]);
            }
        }
    }

    private function industries(): void
    {
        $items = ['Automotive', 'Industrial', 'Fashion & Apparel', 'Food & Beverage', 'Consumer Products', 'Health & Wellness', 'Sports & Entertainment'];

        foreach ($items as $i => $name) {
            $slug = str($name)->slug()->toString();
            Industry::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'icon' => "assets/images/industries/{$slug}.webp",
                'sort_order' => $i,
            ]);
        }
    }

    private function testimonials(): void
    {
        // DEVELOPMENT PLACEHOLDERS — illustrative only, never publish as real quotes.
        $samples = [
            ['They stopped treating our comments like a support queue and started treating them like a conversation. Our regulars finally feel like they are part of the brand.', 'Maya Torres', 'Marketing Director', 'Northwind', '+182%', 'engagement rate', 'Instagram'],
            ['Every post now feels like it was made by someone who actually shops with us. Our local stores noticed the difference before our dashboards did.', 'Daniel Okafor', 'Head of Brand', 'Pebble & Co', '2.4M', 'monthly reach', 'Instagram'],
            ['They understood our community better than we did after a month. The creator series became the thing our customers ask about first.', 'Priya Nair', 'Creative Lead', 'Lumen Labs', '6×', 'video views', 'TikTok'],
            ['We grew fast without sounding like everyone else. The voice is still ours, just louder and far more consistent.', 'Lucas Meyer', 'Community Manager', 'Brightfold', '3×', 'follower growth', 'TikTok'],
            ['Creator partnerships and paid support finally worked together instead of against each other. Reporting is clear enough to share with our CFO.', 'Sofia Alvarez', 'Digital Marketing Lead', 'Kiwi Crew', '$1.2M', 'attributed revenue', 'LinkedIn'],
            ['For a B2B brand we assumed social was a box to tick. Now our sales team forwards our posts to prospects.', 'James Whitfield', 'Head of Marketing', 'Saltbox', '4.8M', 'impressions', 'LinkedIn'],
        ];

        Testimonial::query()->where('is_placeholder', true)->delete();
        foreach ($samples as $i => [$quote, $name, $title, $company, $value, $label, $platform]) {
            Testimonial::create([
                'quote' => $quote, 'author_name' => $name, 'author_title' => $title, 'company' => $company,
                'logo' => 'assets/images/testimonials/logo-'.($i + 1).'.svg',
                'result_value' => $value, 'result_label' => $label, 'platform' => $platform,
                'is_placeholder' => true, 'sort_order' => $i,
            ]);
        }
    }

    private function faqs(): void
    {
        Faq::query()->delete();
        foreach (require __DIR__.'/content/faqs.php' as $group => $items) {
            foreach ($items as $i => [$q, $a]) {
                Faq::create(['group' => $group, 'question' => $q, 'answer' => $a, 'sort_order' => $i]);
            }
        }
    }

    private function team(): void
    {
        // DEVELOPMENT PLACEHOLDERS — real team members must be supplied by the owner.
        TeamMember::query()->where('is_placeholder', true)->delete();
        $members = [
            ['Alex Rivers', 'Founder & CEO'],
            ['Sam Carter', 'Chief Operating Officer'],
            ['Jordan Lee', 'Head of Strategy'],
            ['Morgan Hayes', 'Creative Director'],
            ['Riley Brooks', 'Account Director'],
            ['Casey Quinn', 'Community Lead'],
        ];
        foreach ($members as $i => [$name, $role]) {
            TeamMember::create([
                'name' => $name,
                'role' => $role,
                'photo' => 'assets/images/team/team-'.($i + 1).'.webp',
                'is_placeholder' => true,
                'sort_order' => $i,
            ]);
        }
    }
}
