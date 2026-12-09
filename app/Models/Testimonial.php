<?php

namespace App\Models;

use App\Models\Concerns\HasPublishing;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use HasPublishing;

    protected $fillable = [
        'quote', 'author_name', 'author_title', 'company', 'logo', 'result_value',
        'result_label', 'platform', 'case_study_id', 'is_placeholder', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_placeholder' => 'boolean', 'is_published' => 'boolean'];
    }

    public function caseStudy(): BelongsTo
    {
        return $this->belongsTo(CaseStudy::class);
    }
}
