<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Services\Seo;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(Seo $seo): View
    {
        $seo->set([
            'title' => config('brand.name').' | Social Media Agency for Community Growth',
            'raw_title' => true,
            'description' => config('brand.name').' is a social media agency that turns followers into fan clubs with strategy, content, community care, creator partnerships and paid social.',
        ]);

        return view('pages.home', [
            'services' => Service::query()->published()->where('is_featured', true)->get(),
            'caseStudies' => CaseStudy::query()->published()->get(),
            'industries' => Industry::query()->published()->get(),
            'testimonials' => Testimonial::query()->visible()->get(),
            'faqs' => Faq::forGroup('home'),
        ]);
    }

    public function about(Seo $seo): View
    {
        $seo->set([
            'title' => 'About Our Social Media Agency',
            'description' => 'Meet '.config('brand.name').', a social media agency of strategists, creators, community managers and media buyers who help brands become good company in the feed.',
            'breadcrumbs' => [['label' => 'Home', 'url' => route('home')], ['label' => 'About', 'url' => route('about')]],
        ]);

        return view('pages.about', [
            'team' => TeamMember::query()->visible()->get(),
        ]);
    }

    public function contact(Seo $seo): View
    {
        $seo->set([
            'title' => 'Contact a Social Media Agency',
            'description' => 'Tell '.config('brand.name').' about your brand and social media goals. A senior strategist replies within one business day with an honest view on the best first step.',
            'breadcrumbs' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Contact', 'url' => route('contact')]],
        ]);
        $seo->addSchema(['@type' => 'ContactPage', 'url' => route('contact'), 'name' => 'Contact '.config('brand.name')]);

        return view('pages.contact', ['faqs' => Faq::forGroup('contact')]);
    }

    public function privacy(Seo $seo): View
    {
        $seo->set([
            'title' => 'Privacy Policy',
            'description' => 'Read the '.config('brand.name').' privacy policy to learn what information our website collects through the contact form, how we use it and how we keep it protected.',
            'breadcrumbs' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Privacy Policy', 'url' => route('privacy')]],
        ]);

        return view('pages.legal.privacy');
    }

    public function terms(Seo $seo): View
    {
        $seo->set([
            'title' => 'Terms and Conditions',
            'description' => 'Read the terms and conditions that apply when you browse the '.config('brand.name').' website, use any of its content or send us an inquiry through our contact form.',
            'breadcrumbs' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Terms and Conditions', 'url' => route('terms')]],
        ]);

        return view('pages.legal.terms');
    }
}
