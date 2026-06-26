<?php
// app/Services/AppointmentService.php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Queue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppointmentService
{
    public function store(array $data): Appointment
    {
        return DB::transaction(function () use ($data) {
            $appointment = Appointment::create([
                ...$data,
                'dibooking_oleh' => Auth::id(),
                'status'         => 'menunggu',
            ]);

            // Buat antrean otomatis
            Queue::create([
                'appointment_id' => $appointment->id,
                'no_antrian'     => Queue::generateNoAntrian(),
                'tgl'            => $appointment->tgl_appointment,
                'status'         => 'menunggu',
            ]);

            return $appointment;
        });
    }

    public function konfirmasi(Appointment $appointment): Appointment
    {
        $appointment->update(['status' => 'dikonfirmasi']);
        return $appointment;
    }

    public function batal(Appointment $appointment): Appointment
    {
        $appointment->update(['status' => 'batal']);
        $appointment->queue?->update(['status' => 'skip']);
        return $appointment;
    }
}