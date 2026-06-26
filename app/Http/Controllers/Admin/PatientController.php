<?php
// app/Http/Controllers/Admin/PatientController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use App\Services\PatientService;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function __construct(private PatientService $patientService)
    {
        $this->middleware('permission:patient.view')->only(['index', 'show']);
        $this->middleware('permission:patient.create')->only(['create', 'store']);
        $this->middleware('permission:patient.edit')->only(['edit', 'update']);
        $this->middleware('permission:patient.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $patients = Patient::query()
            ->when($request->search, fn($q, $s) =>
                $q->where('nama', 'like', "%$s%")
                  ->orWhere('no_rm', 'like', "%$s%")
                  ->orWhere('nik', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
            )
            ->when($request->status, fn($q, $s) =>
                $q->where('is_active', $s === 'aktif')
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.patients.index', compact('patients'));
    }

    public function create()
    {
        return view('admin.patients.create');
    }

    public function store(StorePatientRequest $request)
    {
        $patient = $this->patientService->store($request->validated());

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', "Pasien {$patient->nama} berhasil didaftarkan. No. RM: {$patient->no_rm_formatted}");
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'activePregnancy',
            'examinations' => fn($q) => $q->latest()->limit(5),
            'appointments' => fn($q) => $q->latest()->limit(5),
            'invoices'     => fn($q) => $q->latest()->limit(5),
        ]);

        return view('admin.patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(StorePatientRequest $request, Patient $patient)
    {
        $this->patientService->update($patient, $request->validated());

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}