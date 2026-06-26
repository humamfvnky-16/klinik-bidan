<?php

namespace App\Http\Controllers\Admin;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Queue;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:appointment.view')->only(['index', 'show']);
        $this->middleware('permission:appointment.create')->only(['create', 'store']);
        $this->middleware('permission:appointment.edit')->only(['edit', 'update']);
        $this->middleware('permission:appointment.delete')->only(['destroy']);
    }

    public function index()
    {
        $appointments = Appointment::with('patient', 'queue')->paginate(15);
        return view('admin.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('admin.appointments.create', compact('patients'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $appointment = Appointment::create(
            $request->validated() + ['dibooking_oleh' => auth()->id()]
        );

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Jadwal janji berhasil dibuat.');
    }

    public function show(Appointment $appointment)
    {
        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::all();
        return view('admin.appointments.edit', compact('appointment', 'patients'));
    }

    public function update(StoreAppointmentRequest $request, Appointment $appointment)
    {
        $appointment->update($request->validated());
        return redirect()->route('admin.appointments.index')
            ->with('success', 'Jadwal janji berhasil diperbarui.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('admin.appointments.index')
            ->with('success', 'Jadwal janji berhasil dihapus.');
    }
}
