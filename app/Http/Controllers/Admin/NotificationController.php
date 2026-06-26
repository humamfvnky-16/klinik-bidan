<?php
// app/Http/Controllers/Admin/NotificationController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsAppReminder;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\WaNotification;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(private WhatsAppService $wa) {}

    // Kirim WA konfirmasi booking
    public function kirimKonfirmasiBooking(Appointment $appointment)
    {
        $patient = $appointment->patient;
        $queue   = $appointment->queue;

        if (!$patient->phone) {
            return back()->with('error', 'Nomor HP pasien tidak tersedia.');
        }

        $message = $this->wa->templateKonfirmasiBooking(
            $patient->nama,
            $appointment->keperluan,
            $appointment->tgl_appointment->format('d M Y'),
            \Carbon\Carbon::parse($appointment->jam_appointment)->format('H:i'),
            $queue?->no_antrian ?? '-',
        );

        $sent = $this->wa->sendAndLog(
            $patient->phone,
            $message,
            'antrian',
            $patient->user_id,
        );

        return back()->with(
            $sent ? 'success' : 'error',
            $sent ? 'Notifikasi WA berhasil dikirim.' : 'Gagal mengirim WA. Cek konfigurasi gateway.'
        );
    }

    // Kirim WA tagihan ke pasien
    public function kirimTagihan(Invoice $invoice)
    {
        $patient = $invoice->patient;

        if (!$patient->phone) {
            return back()->with('error', 'Nomor HP pasien tidak tersedia.');
        }

        $message = $this->wa->templateInvoice(
            $patient->nama,
            $invoice->no_invoice,
            number_format($invoice->total, 0, ',', '.'),
            $invoice->due_date?->format('d M Y') ?? '-',
        );

        $sent = $this->wa->sendAndLog(
            $patient->phone,
            $message,
            'invoice',
            $patient->user_id,
        );

        return back()->with(
            $sent ? 'success' : 'error',
            $sent ? 'Tagihan berhasil dikirim via WA.' : 'Gagal mengirim WA.'
        );
    }

    // Log notifikasi
    public function logIndex(Request $request)
    {
        $logs = WaNotification::latest()
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->type,   fn($q, $t) => $q->where('type', $t))
            ->paginate(20);

        return view('admin.notifications.log', compact('logs'));
    }
}