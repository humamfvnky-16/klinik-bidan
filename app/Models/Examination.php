<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Examination extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'pregnancy_id',
        'admin_id',
        'tgl_periksa',
        'usia_kehamilan',
        'berat_badan',
        'tekanan_darah',
        'djj',
        'tinggi_fundus',
        'keluhan',
        'subjektif',
        'objektif',
        'assessment',
        'plan',
        'tindakan',
        'obat_diberikan',
        'jadwal_kontrol',
        'lampiran',
    ];

    protected function casts(): array
    {
        return [
            'tgl_periksa' => 'date',
            'jadwal_kontrol' => 'date',
            'usia_kehamilan' => 'integer',
            'djj' => 'integer',
            'berat_badan' => 'decimal:2',
            'tinggi_fundus' => 'decimal:2',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function pregnancy()
    {
        return $this->belongsTo(Pregnancy::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
