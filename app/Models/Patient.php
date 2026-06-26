<?php
// app/Models/Patient.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'user_id', 'no_rm', 'nik', 'nama', 'nama_suami',
        'tempat_lahir', 'tgl_lahir', 'jenis_kelamin', 'alamat',
        'phone', 'gol_darah', 'no_bpjs', 'is_bpjs',
        'riwayat_alergi', 'riwayat_penyakit',
        'kontak_darurat_nama', 'kontak_darurat_phone',
        'foto', 'qr_code', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tgl_lahir' => 'date',
            'is_bpjs' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pregnancies()
    {
        return $this->hasMany(Pregnancy::class);
    }

    public function activePregnancy()
    {
        return $this->hasOne(Pregnancy::class)->where('status', 'aktif')->latest();
    }

    public function examinations()
    {
        return $this->hasMany(Examination::class)->latest();
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class)->latest();
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class)->latest();
    }

    // Accessor
    public function getUmurAttribute(): int
    {
        return $this->tgl_lahir->age;
    }

    public function getNoRmFormattedAttribute(): string
    {
        return 'RM-' . str_pad($this->no_rm, 6, '0', STR_PAD_LEFT);
    }

    // Auto generate no_rm
    public static function generateNoRm(): string
    {
        $last = static::withTrashed()->orderByDesc('created_at')->first();
        $next = $last ? ((int) $last->no_rm + 1) : 1;
        return str_pad($next, 6, '0', STR_PAD_LEFT);
    }
}
