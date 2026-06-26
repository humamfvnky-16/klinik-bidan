<?php
// app/Jobs/SendImunisasiReminder.php

namespace App\Jobs;

use App\Models\Immunization;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendImunisasiReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(private Immunization $immunization) {}

    public function handle(WhatsAppService $wa): void
    {
        $imun    = $this->immunization->load('baby.delivery.pregnancy.patient');
        $patient = $imun->baby?->delivery?->pregnancy?->patient;

        if (!$patient?->phone || $imun->reminder_sent) return;

        $message = $wa->templateReminderImunisasi(
            $imun->baby->nama ?? 'Bayi',
            $patient->nama,
            $imun->jenis_vaksin,
            $imun->jadwal_berikutnya?->format('d M Y') ?? '-',
        );

        $sent = $wa->sendAndLog(
            $patient->phone,
            $message,
            'reminder_imunisasi',
            $patient->user_id,
        );

        if ($sent) {
            $imun->update(['reminder_sent' => true]);
        }
    }
}