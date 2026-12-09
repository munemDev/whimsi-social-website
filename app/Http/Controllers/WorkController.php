<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Service;
use App\Services\Seo;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function index(Seo $seo): View
    {
        $seo->set([
            'title' => 'Social Media Case Studies & Projects',
            'description' => 'See how '.config('brand.name').' approaches social media programs: the challenge, the strategy and the content behind each of our community-building concept projects.',
            'breadcrumbs' => [['label' => 'Home', 'url' => route('home')], ['label' => 'Work', 'url' => route('work.index')]],
        ]);

        return view('work.index', ['caseStudies' => CaseStudy::query()->published()->get()]);
    }

    public function show(CaseStudy $caseStudy, Seo $seo): View
    {
        abort_unless($caseStudy->is_published, 404);

        $seo->set([
            'title' => $caseStudy->seo_title ?? $caseStudy->title,
            'description' => $caseStudy->seo_description ?? $caseStudy->summary,
            'image' => $caseStudy->hero_image && is_file(public_path($caseStudy->hero_image)) ? $caseStudy->hero_image : null,
            'type' => 'article',
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Work', 'url' => route('work.index')],
                ['label' => $caseStudy->client_name, 'url' => route('work.show', $caseStudy)],
            ],
        ]);
        $seo->addSchema([
            '@type' => 'CreativeWork',
            'name' => $caseStudy->title,
            'abstract' => $caseStudy->summary,
            'genre' => $caseStudy->is_concept ? 'Concept project' : 'Case study',
            'creator' => ['@id' => url('/').'#organization'],
            'url' => route('work.show', $caseStudy),
            'datePublished' => optional($caseStudy->published_at)->toAtomString(),
        ]);

        $all = CaseStudy::query()->published()->get();

        return view('work.show', [
            'study' => $caseStudy->load('media'),
            'services' => Service::query()->whereIn('slug', $caseStudy->services ?? [])->published()->get(),
            'related' => $all->where('id', '!=', $caseStudy->id)->take(3)->values(),
        ]);
    }
}
