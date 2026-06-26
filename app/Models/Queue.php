<?php
// app/Models/Queue.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Queue extends Model
{
    use HasUuids;

    protected $fillable = [
        'appointment_id', 'no_antrian', 'tgl',
        'status', 'dipanggil_at', 'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'tgl' => 'date',
            'dipanggil_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // Auto generate nomor antrian per hari
    public static function generateNoAntrian(): string
    {
        $count = static::whereDate('tgl', today())->count();
        return str_pad($count + 1, 3, '0', STR_PAD_LEFT);
    }
}
