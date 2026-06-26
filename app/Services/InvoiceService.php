<?php
// app/Services/InvoiceService.php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payments;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    // Tarif layanan klinik
    const TARIF = [
        'Pemeriksaan ANC'      => 75000,
        'Persalinan Normal'    => 2500000,
        'Persalinan SC'        => 5000000,
        'Imunisasi'            => 50000,
        'Konsultasi'           => 50000,
        'Tindakan'             => 100000,
        'Administrasi'         => 25000,
    ];

    public function store(Patient $patient, array $data): Invoice
    {
        return DB::transaction(function () use ($patient, $data) {
            // Hitung subtotal dari items
            $items    = $data['items'];
            $subtotal = collect($items)->sum(fn($i) => $i['qty'] * $i['harga']);
            $diskon   = $data['diskon'] ?? 0;
            $total    = $subtotal - $diskon;

            $invoice = Invoice::create([
                'patient_id'     => $patient->id,
                'appointment_id' => $data['appointment_id'] ?? null,
                'no_invoice'     => Invoice::generateNoInvoice(),
                'items'          => $items,
                'subtotal'       => $subtotal,
                'diskon'         => $diskon,
                'total'          => $total,
                'status'         => 'belum_bayar',
                'due_date'       => now()->addDays(7)->toDateString(),
                'admin_id'       => Auth::id(),
                'catatan'        => $data['catatan'] ?? null,
            ]);

            return $invoice;
        });
    }

    public function bayarTunai(Invoice $invoice, float $jumlah): Payments
    {
        return DB::transaction(function () use ($invoice, $jumlah) {
            $payments = Payments::create([
                'invoice_id'    => $invoice->id,
                'jumlah_bayar'  => $jumlah,
                'metode'        => 'tunai',
                'ref_transaksi' => 'CASH-' . now()->format('YmdHis'),
                'status'        => 'sukses',
                'admin_id'      => Auth::id(),
                'tgl_bayar'     => now(),
            ]);

            $this->updateStatusInvoice($invoice);
            return $payments;
        });
    }

    public function updateStatusInvoice(Invoice $invoice): void
    {
        $invoice->refresh();
        $totalBayar = $invoice->total_bayar;

        $status = match(true) {
            $totalBayar >= $invoice->total => 'lunas',
            $totalBayar > 0               => 'sebagian',
            default                        => 'belum_bayar',
        };

        $invoice->update(['status' => $status]);
    }

    public function getTarifList(): array
    {
        return self::TARIF;
    }
}