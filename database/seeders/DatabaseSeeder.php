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
                    'alt' => "{$study->client_name} concept campaign visual {$i}",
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
            ['Sample client quote. Replace with an approved testimonial describing how the partnership changed the way the brand shows up on social.', 'Client name', 'Marketing Director', 'Sample Brand A', '+00%', 'result placeholder', 'Instagram'],
            ['Sample client quote. Replace with an approved testimonial about campaign quality, local relevance or brand consistency.', 'Client name', 'Head of Brand', 'Sample Brand B', '0.0M', 'reach placeholder', 'Instagram'],
            ['Sample client quote. Replace with an approved testimonial about understanding the community and culture.', 'Client name', 'Creative Lead', 'Sample Brand C', '0×', 'engagement placeholder', 'TikTok'],
            ['Sample client quote. Replace with an approved testimonial about growing the audience without losing the brand’s personality.', 'Client name', 'Community Manager', 'Sample Brand D', '0×', 'growth placeholder', 'TikTok'],
            ['Sample client quote. Replace with an approved testimonial about creator and paid social results.', 'Client name', 'Digital Marketing Lead', 'Sample Brand E', '$0.0M', 'value placeholder', 'LinkedIn'],
            ['Sample client quote. Replace with an approved testimonial from a B2B or industrial partner.', 'Client name', 'Head of Marketing', 'Sample Brand F', '0M', 'impressions placeholder', 'LinkedIn'],
        ];

        Testimonial::query()->where('is_placeholder', true)->delete();
        foreach ($samples as $i => [$quote, $name, $title, $company, $value, $label, $platform]) {
            Testimonial::create([
                'quote' => $quote, 'author_name' => $name, 'author_title' => $title, 'company' => $company,
                'logo' => 'assets/images/testimonials/logo-'.($i + 1).'.webp',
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
        $roles = ['Founder & CEO', 'Chief Operating Officer', 'Head of Strategy', 'Creative Director', 'Account Director', 'Community Lead'];
        foreach ($roles as $i => $role) {
            TeamMember::create([
                'name' => 'Team member '.($i + 1),
                'role' => $role,
                'photo' => 'assets/images/team/team-'.($i + 1).'.webp',
                'is_placeholder' => true,
                'sort_order' => $i,
            ]);
        }
    }
}
