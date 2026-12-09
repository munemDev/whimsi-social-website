<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Service;
use App\Services\Seo;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /** Sitemap is generated but only advertised in robots.txt when indexing is enabled. */
    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('services.index'), 'priority' => '0.9'],
            ['loc' => route('work.index'), 'priority' => '0.8'],
            ['loc' => route('about'), 'priority' => '0.7'],
            ['loc' => route('contact'), 'priority' => '0.8'],
            ['loc' => route('privacy'), 'priority' => '0.2'],
            ['loc' => route('terms'), 'priority' => '0.2'],
        ]);

        Service::query()->published()->get()->each(fn ($s) => $urls->push(['loc' => route('services.show', $s), 'priority' => '0.8', 'lastmod' => $s->updated_at]));
        CaseStudy::query()->published()->get()->each(fn ($c) => $urls->push(['loc' => route('work.show', $c), 'priority' => '0.6', 'lastmod' => $c->updated_at]));

        return response()->view('sitemap', ['urls' => $urls], 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        // Crawlers may fetch every public page so they can SEE the noindex directive.
        $lines = ['User-agent: *', 'Disallow: /up', 'Disallow: /admin', 'Allow: /'];

        if (config('seo.indexing_enabled')) {
            $lines[] = '';
            $lines[] = 'Sitemap: '.route('sitemap');
        }

        return response(implode("\n", $lines)."\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('X-Robots-Tag', Seo::robots());
    }
}
