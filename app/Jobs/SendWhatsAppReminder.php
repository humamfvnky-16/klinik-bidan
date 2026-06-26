<?php
// app/Jobs/SendWhatsAppReminder.php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsAppReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(private Appointment $appointment) {}

    public function handle(WhatsAppService $wa): void
    {
        $apt     = $this->appointment->load('patient');
        $patient = $apt->patient;

        if (!$patient->phone || $apt->reminder_sent) return;

        $message = $wa->templateReminderKontrol(
            $patient->nama,
            $apt->tgl_appointment->format('d M Y'),
            \Carbon\Carbon::parse($apt->jam_appointment)->format('H:i'),
        );

        $sent = $wa->sendAndLog(
            $patient->phone,
            $message,
            'reminder_kontrol',
            $patient->user_id,
        );

        if ($sent) {
            $apt->update(['reminder_sent' => true]);
        }
    }
}