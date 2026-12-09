<?php

namespace App\Services;

/**
 * Per-request SEO state. Controllers call Seo::set(); the <x-seo> component
 * renders it. Robots output is governed solely by config('seo.indexing_enabled').
 */
class Seo
{
    protected array $data = [];

    protected array $schemas = [];

    public function set(array $data): static
    {
        $this->data = array_merge($this->data, array_filter($data, fn ($v) => $v !== null));

        return $this;
    }

    public function addSchema(array $schema): static
    {
        $this->schemas[] = $schema;

        return $this;
    }

    public static function robots(): string
    {
        return config('seo.indexing_enabled') ? 'index, follow' : 'noindex, follow';
    }

    public function title(): string
    {
        $brand = config('brand.name');
        $title = $this->data['title'] ?? config('seo.default_title');

        return ($this->data['raw_title'] ?? false) ? $title : $title.config('seo.title_separator').$brand;
    }

    public function description(): string
    {
        return $this->data['description'] ?? config('seo.default_description');
    }

    public function canonical(): string
    {
        return $this->data['canonical'] ?? url()->current();
    }

    public function image(): string
    {
        return asset($this->data['image'] ?? config('seo.default_image'));
    }

    public function type(): string
    {
        return $this->data['type'] ?? 'website';
    }

    public function breadcrumbs(): array
    {
        return $this->data['breadcrumbs'] ?? [];
    }

    /** JSON-LD graph: Organization + WebSite always, plus page-specific nodes. */
    public function schemaGraph(): array
    {
        $brand = config('brand');
        $org = [
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => $brand['name'],
            'url' => url('/'),
            'description' => config('seo.default_description'),
            'slogan' => $brand['tagline'],
            'logo' => asset($brand['logo']['mark']),
            'sameAs' => array_values(array_filter($brand['social'], fn ($u) => $u && $u !== '#')),
        ];
        // Only publish contact details once they are confirmed (not placeholders).
        if (! $brand['contact']['is_placeholder']) {
            $org['email'] = $brand['contact']['email'];
            $org['telephone'] = $brand['contact']['phone'];
        }

        $graph = [$org, [
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'url' => url('/'),
            'name' => $brand['name'],
            'description' => config('seo.default_description'),
            'inLanguage' => str_replace('_', '-', config('seo.locale')),
            'publisher' => ['@id' => url('/').'#organization'],
        ]];

        if ($crumbs = $this->breadcrumbs()) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
                    '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['label'], 'item' => $c['url'],
                ])->all(),
            ];
        }

        return ['@context' => 'https://schema.org', '@graph' => array_merge($graph, $this->schemas)];
    }
}
