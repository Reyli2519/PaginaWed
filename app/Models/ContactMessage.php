<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = [
        'system_project_id',
        'sender_name',
        'sender_contact',
        'message',
        'status',
    ];

    public function systemProject(): BelongsTo
    {
        return $this->belongsTo(SystemProject::class);
    }
}
