<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Delivery extends Model
{
    use HasUuids;

    protected $fillable = [
        'pregnancy_id',
        'admin_id',
        'tgl_persalinan',
        'jenis',
        'kondisi_ibu',
        'komplikasi',
        'tindakan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_persalinan' => 'datetime',
        ];
    }

    public function pregnancy()
    {
        return $this->belongsTo(Pregnancy::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function babies()
    {
        return $this->hasMany(Baby::class);
    }
}
