<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Baby extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'delivery_id',
        'nama',
        'jenis_kelamin',
        'berat_lahir',
        'panjang_lahir',
        'lingkar_kepala',
        'apgar_1',
        'apgar_5',
        'kondisi',
    ];

    protected function casts(): array
    {
        return [
            'berat_lahir' => 'decimal:2',
            'panjang_lahir' => 'decimal:2',
            'lingkar_kepala' => 'decimal:2',
            'apgar_1' => 'integer',
            'apgar_5' => 'integer',
        ];
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    public function immunizations()
    {
        return $this->hasMany(Immunization::class);
    }

    public function growthRecords()
    {
        return $this->hasMany(GrowthRecord::class)->latest('tgl_ukur');
    }
}
