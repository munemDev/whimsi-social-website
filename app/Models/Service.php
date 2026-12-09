<?php

namespace App\Models;

use App\Models\Concerns\HasPublishing;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasPublishing;

    protected $fillable = [
        'slug', 'title', 'nav_title', 'short_title', 'category', 'tagline', 'summary',
        'deliverables', 'icon', 'illustration', 'card_image', 'is_featured', 'blocks',
        'seo_title', 'seo_description', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'deliverables' => 'array',
            'blocks' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function faqs()
    {
        return Faq::query()->where('group', 'service:'.$this->slug)->published();
    }

    /** Anchor-nav entries built from blocks that declare a nav label. */
    public function navItems(): array
    {
        return collect($this->blocks ?? [])
            ->filter(fn ($b) => ! empty($b['nav']))
            ->map(fn ($b) => ['label' => $b['nav'], 'id' => $b['id'] ?? str($b['nav'])->slug()->toString()])
            ->values()
            ->all();
    }
}
