<?php

namespace App\Models;

use App\Models\Concerns\HasPublishing;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasPublishing;

    protected $fillable = ['name', 'role', 'photo', 'bio', 'is_placeholder', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['is_placeholder' => 'boolean', 'is_published' => 'boolean'];
    }
}
