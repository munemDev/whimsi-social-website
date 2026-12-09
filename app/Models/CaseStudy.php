<?php

namespace App\Models;

use App\Models\Concerns\HasPublishing;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaseStudy extends Model
{
    use HasPublishing;

    protected $fillable = [
        'slug', 'client_name', 'title', 'industry', 'category_tag', 'summary',
        'card_metric_value', 'card_metric_label', 'card_image', 'logo', 'hero_image',
        'video', 'video_poster', 'is_concept', 'challenge', 'strategy', 'execution',
        'results', 'services', 'seo_title', 'seo_description', 'sort_order',
        'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'results' => 'array',
            'services' => 'array',
            'is_concept' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function media(): HasMany
    {
        return $this->hasMany(CaseStudyMedia::class)->orderBy('sort_order');
    }

    /** Label for metric values: concept projects show targets, never claimed results. */
    public function resultsHeading(): string
    {
        return $this->is_concept ? 'Concept targets' : 'Results';
    }
}
