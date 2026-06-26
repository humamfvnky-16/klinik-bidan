<?php
// app/Models/WaNotification.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class WaNotification extends Model
{
    use HasUuids;

    protected $table = 'wa_notifications';

    protected $fillable = [
        'user_id', 'phone', 'type', 'message',
        'status', 'scheduled_at', 'sent_at', 'response',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'sent_at'      => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}