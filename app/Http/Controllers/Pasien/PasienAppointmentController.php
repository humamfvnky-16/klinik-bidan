<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Http\Requests\StoreAppointmentRequest;
use Illuminate\Http\Request;

class PasienAppointmentController extends Controller
{
    public function index()
    {
        $appointments = auth()->user()->patient?->appointments()->paginate(10) ?? [];
        return view('pasien.appointments.index', compact('appointments'));
    }

    public function create()
    {
        return view('pasien.appointments.create');
    }

    public function store(StoreAppointmentRequest $request)
    {
        Appointment::create(
            $request->validated() + [
                'patient_id' => auth()->user()->patient->id,
                'dibooking_oleh' => auth()->id(),
            ]
        );

        return redirect()->route('pasien.appointments.index')
            ->with('success', 'Jadwal janji berhasil dibuat.');
    }
}
