<?php
// app/Models/Payments.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Payments extends Model
{
    use HasUuids;

    protected $fillable = [
        'invoice_id', 'jumlah_bayar', 'metode',
        'ref_transaksi', 'ref_midtrans', 'status',
        'admin_id', 'tgl_bayar', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'decimal:2',
            'tgl_bayar'    => 'datetime',
        ];
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}