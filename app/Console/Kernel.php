<?php
// app/Console/Kernel.php (atau routes/console.php di Laravel 12)

// routes/console.php
use App\Jobs\SendWhatsAppReminder;
use App\Jobs\SendImunisasiReminder;
use App\Models\Appointment;
use App\Models\Immunization;
use Illuminate\Support\Facades\Schedule;

// Kirim reminder kontrol H-1, setiap hari pukul 09:00
Schedule::call(function () {
    $appointments = Appointment::with('patient')
        ->whereDate('tgl_appointment', now()->addDay()->toDateString())
        ->where('status', '!=', 'batal')
        ->where('reminder_sent', false)
        ->get();

    foreach ($appointments as $apt) {
        SendWhatsAppReminder::dispatch($apt);
    }
})->dailyAt('09:00')->name('reminder-kontrol');

// Kirim reminder imunisasi H-3, setiap hari pukul 09:30
Schedule::call(function () {
    $immunizations = Immunization::with('baby.delivery.pregnancy.patient')
        ->whereDate('jadwal_berikutnya', now()->addDays(3)->toDateString())
        ->where('reminder_sent', false)
        ->get();

    foreach ($immunizations as $imun) {
        SendImunisasiReminder::dispatch($imun);
    }
})->dailyAt('09:30')->name('reminder-imunisasi');