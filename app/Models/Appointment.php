<?php
// app/Models/Appointment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Appointment extends Model
{
    use SoftDeletes, HasUuids;

    protected $fillable = [
        'patient_id', 'tgl_appointment', 'jam_appointment',
        'keperluan', 'status', 'catatan', 'dibooking_oleh', 'reminder_sent',
    ];

    protected function casts(): array
    {
        return [
            'tgl_appointment' => 'date',
            'jam_appointment' => 'datetime:H:i',
            'reminder_sent' => 'boolean',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function bookedBy()
    {
        return $this->belongsTo(User::class, 'dibooking_oleh');
    }

    public function queue()
    {
        return $this->hasOne(Queue::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}