<?php
// app/Models/Invoice.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Invoice extends Model
{
    use SoftDeletes, HasUuids;

    protected $fillable = [
        'patient_id', 'appointment_id', 'no_invoice',
        'items', 'subtotal', 'diskon', 'total',
        'status', 'due_date', 'admin_id', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'items'    => 'array',
            'subtotal' => 'decimal:2',
            'diskon'   => 'decimal:2',
            'total'    => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    // Relasi
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payments::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // Accessor
    public function getTotalBayarAttribute(): float
    {
        return (float) $this->payments
            ->where('status', 'sukses')
            ->sum('jumlah_bayar');
    }

    public function getSisaTagihanAttribute(): float
    {
        return max(0, (float) $this->total - $this->total_bayar);
    }

    public function getStatusLabelAttribute(): array
    {
        return match($this->status) {
            'lunas'       => ['label' => 'Lunas',       'color' => 'green'],
            'sebagian'    => ['label' => 'Sebagian',    'color' => 'yellow'],
            'batal'       => ['label' => 'Dibatalkan',  'color' => 'red'],
            default       => ['label' => 'Belum Bayar', 'color' => 'gray'],
        };
    }

    // Generate nomor invoice otomatis
    public static function generateNoInvoice(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';
        $last   = static::where('no_invoice', 'like', $prefix . '%')
            ->orderByDesc('no_invoice')
            ->first();
        $next   = $last
            ? ((int) substr($last->no_invoice, -4) + 1)
            : 1;
        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
