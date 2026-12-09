<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasPublishing
{
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Published records, minus development placeholders when they are disabled
     * (brand.show_placeholders = false, which is the production default).
     */
    public function scopeVisible(Builder $query): Builder
    {
        $query = $query->published();

        if (! config('brand.show_placeholders') && in_array('is_placeholder', $this->getFillable(), true)) {
            $query->where('is_placeholder', false);
        }

        return $query;
    }
}
