<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Immunization extends Model
{
    use HasUuids;

    protected $fillable = [
        'baby_id',
        'admin_id',
        'jenis_vaksin',
        'dosis_ke',
        'tgl_imunisasi',
        'jadwal_berikutnya',
        'no_batch',
        'catatan',
        'reminder_sent',
    ];

    protected function casts(): array
    {
        return [
            'dosis_ke' => 'integer',
            'tgl_imunisasi' => 'date',
            'jadwal_berikutnya' => 'date',
            'reminder_sent' => 'boolean',
        ];
    }

    public function baby()
    {
        return $this->belongsTo(Baby::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
