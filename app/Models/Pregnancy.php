<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pregnancy extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'hpht',
        'hpl',
        'gpa',
        'risiko',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'hpht' => 'date',
            'hpl' => 'date',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function examinations()
    {
        return $this->hasMany(Examination::class)->latest('tgl_periksa');
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }
}
