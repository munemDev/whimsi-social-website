<?php

namespace App\Models;

use App\Models\Concerns\HasPublishing;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasPublishing;

    protected $fillable = ['group', 'question', 'answer', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public static function forGroup(string $group)
    {
        return static::query()->where('group', $group)->published()->get();
    }
}
