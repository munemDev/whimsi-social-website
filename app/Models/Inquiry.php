<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'company', 'website', 'service',
        'budget', 'message', 'consent', 'source_page', 'ip_address', 'user_agent', 'status',
        'admin_notified_at', 'acknowledged_at', 'mail_error',
    ];

    protected function casts(): array
    {
        return [
            'consent' => 'boolean',
            'admin_notified_at' => 'datetime',
            'acknowledged_at' => 'datetime',
        ];
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
