<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Service;
use App\Services\Seo;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Seo $seo): View
    {
        $seo->set([
            'title' => 'Social Media Marketing Services',
            'description' => 'Explore '.config('brand.name').'’s social media marketing services: strategy, organic social, management, community, content, influencer and paid social, solo or combined.',
            'breadcrumbs' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Services', 'url' => route('services.index')]],
        ]);

        $services = Service::query()->published()->get();

        return view('services.index', [
            'services' => $services,
            'industries' => Industry::query()->published()->get(),
            'faqs' => Faq::forGroup('services'),
        ]);
    }

    public function show(Service $service, Seo $seo): View
    {
        abort_unless($service->is_published, 404);

        $seo->set([
            'title' => $service->seo_title ?? $service->title,
            'description' => $service->seo_description,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Services', 'url' => route('services.index')],
                ['label' => $service->nav_title, 'url' => route('services.show', $service)],
            ],
        ]);
        $seo->addSchema([
            '@type' => 'Service',
            'name' => $service->nav_title,
            'serviceType' => $service->title,
            'description' => $service->seo_description,
            'provider' => ['@id' => url('/').'#organization'],
            'url' => route('services.show', $service),
        ]);

        $all = Service::query()->published()->get();
        $next = $all->skipUntil(fn ($s) => $s->id === $service->id)->skip(1)->first() ?? $all->first();

        $related = CaseStudy::query()->published()->get()
            ->sortByDesc(fn ($c) => in_array($service->slug, $c->services ?? [], true))
            ->take(4)->values();

        return view('services.show', [
            'service' => $service,
            'faqs' => $service->faqs()->get(),
            'caseStudies' => $related,
            'nextService' => $next,
        ]);
    }
}
