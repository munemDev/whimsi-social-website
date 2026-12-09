<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseStudyMedia extends Model
{
    protected $table = 'case_study_media';

    protected $fillable = ['case_study_id', 'type', 'path', 'alt', 'caption', 'sort_order'];

    public function caseStudy(): BelongsTo
    {
        return $this->belongsTo(CaseStudy::class);
    }
}
