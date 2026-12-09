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
            'title' => config('brand.name').' — Community-First Social Media Agency',
            'raw_title' => true,
            'description' => 'A community-first social media agency. Strategy, content, community management, creators and paid social that help your brand belong in the feed.',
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
            'title' => 'About the Collective',
            'description' => 'Meet the collective behind '.config('brand.name').': a community-first social media agency that helps brands stop broadcasting and start belonging.',
            'breadcrumbs' => [['label' => 'Home', 'url' => route('home')], ['label' => 'About', 'url' => route('about')]],
        ]);

        return view('pages.about', [
            'team' => TeamMember::query()->visible()->get(),
        ]);
    }

    public function contact(Seo $seo): View
    {
        $seo->set([
            'title' => 'Book a Social Media Consultation',
            'description' => 'Tell us about your brand and goals. A senior strategist will reply within one business day with an honest take on where to start.',
            'breadcrumbs' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Contact', 'url' => route('contact')]],
        ]);
        $seo->addSchema(['@type' => 'ContactPage', 'url' => route('contact'), 'name' => 'Contact '.config('brand.name')]);

        return view('pages.contact', ['faqs' => Faq::forGroup('contact')]);
    }

    public function privacy(Seo $seo): View
    {
        $seo->set(['title' => 'Privacy Policy', 'description' => 'How '.config('brand.name').' collects, uses and protects information submitted through this website.']);

        return view('pages.legal.privacy');
    }

    public function terms(Seo $seo): View
    {
        $seo->set(['title' => 'Terms and Conditions', 'description' => 'The terms that apply when you use the '.config('brand.name').' website.']);

        return view('pages.legal.terms');
    }
}
