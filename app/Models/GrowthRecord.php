<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class GrowthRecord extends Model
{
    use HasUuids;

    protected $fillable = [
        'baby_id',
        'tgl_ukur',
        'berat_badan',
        'tinggi_badan',
        'lingkar_kepala',
        'status_gizi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_ukur' => 'date',
            'berat_badan' => 'decimal:2',
            'tinggi_badan' => 'decimal:2',
            'lingkar_kepala' => 'decimal:2',
        ];
    }

    public function baby()
    {
        return $this->belongsTo(Baby::class);
    }
}
