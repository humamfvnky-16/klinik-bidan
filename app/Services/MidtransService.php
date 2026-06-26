<?php
// app/Services/MidtransService.php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payments;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    // Buat Snap Token untuk pembayaran online
    public function createSnapToken(Invoice $invoice): string
    {
        $patient = $invoice->patient;

        $params = [
            'transaction_details' => [
                'order_id'     => $invoice->no_invoice,
                'gross_amount' => (int) $invoice->sisa_tagihan,
            ],
            'customer_details' => [
                'first_name' => $patient->nama,
                'phone'      => $patient->phone ?? '',
            ],
            'item_details' => collect($invoice->items)->map(fn($item) => [
                'id'       => $item['nama'],
                'price'    => (int) $item['harga'],
                'quantity' => (int) $item['qty'],
                'name'     => $item['nama'],
            ])->toArray(),
            'enabled_payments' => [
                'credit_card', 'bca_va', 'bni_va', 'bri_va',
                'mandiri_va', 'gopay', 'qris', 'shopeepay',
            ],
            'expiry' => [
                'duration' => 24,
                'unit'     => 'hours',
            ],
        ];

        return Snap::getSnapToken($params);
    }

    // Handle webhook dari Midtrans
    public function handleNotification(): void
    {
        $notification = new Notification();

        DB::transaction(function () use ($notification) {
            $invoice = Invoice::where('no_invoice', $notification->order_id)->firstOrFail();

            $status = match($notification->transaction_status) {
                'capture', 'settlement' => 'sukses',
                'pending'               => 'pending',
                default                 => 'gagal',
            };

            // Cek apakah payment sudah ada
            $existingPayment = Payments::where('ref_midtrans', $notification->transaction_id)->first();

            if (!$existingPayment && $status === 'sukses') {
                Payments::create([
                    'invoice_id'    => $invoice->id,
                    'jumlah_bayar'  => $notification->gross_amount,
                    'metode'        => 'midtrans',
                    'ref_transaksi' => $notification->order_id,
                    'ref_midtrans'  => $notification->transaction_id,
                    'status'        => 'sukses',
                    'tgl_bayar'     => now(),
                ]);

                app(InvoiceService::class)->updateStatusInvoice($invoice);

                Log::info('Midtrans payment success', [
                    'invoice'        => $invoice->no_invoice,
                    'amount'         => $notification->gross_amount,
                    'transaction_id' => $notification->transaction_id,
                ]);
            }
        });
    }
}