<?php
// app/Http/Requests/StoreAppointmentRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'patient_id'       => 'required|exists:patients,id',
            'tgl_appointment'  => 'required|date|after_or_equal:today',
            'jam_appointment'  => 'required|date_format:H:i',
            'keperluan'        => 'required|string|max:255',
            'catatan'          => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'tgl_appointment.after_or_equal' => 'Tanggal appointment tidak boleh di masa lalu.',
            'jam_appointment.date_format'    => 'Format jam tidak valid (HH:MM).',
        ];
    }
}