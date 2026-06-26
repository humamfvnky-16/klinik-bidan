<?php

namespace App\Http\Controllers\Admin;

use App\Models\Examination;
use App\Models\Patient;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ExaminationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:examination.view')->only(['index', 'show']);
        $this->middleware('permission:examination.create')->only(['create', 'store']);
        $this->middleware('permission:examination.edit')->only(['edit', 'update']);
    }

    public function index()
    {
        $examinations = Examination::with('patient', 'admin')->paginate(15);
        return view('admin.examinations.index', compact('examinations'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('admin.examinations.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'pregnancy_id' => 'nullable|exists:pregnancies,id',
            'tgl_periksa' => 'required|date',
            'usia_kehamilan' => 'nullable|integer|min:0',
            'tekanan_darah' => 'nullable|string|max:20',
            'djj' => 'nullable|integer|min:0',
            'berat_badan' => 'nullable|numeric|min:0',
            'tinggi_fundus' => 'nullable|numeric|min:0',
            'keluhan' => 'nullable|string',
            'subjektif' => 'nullable|string',
            'objektif' => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'obat_diberikan' => 'nullable|string',
            'jadwal_kontrol' => 'nullable|date',
        ]);

        Examination::create($validated + ['admin_id' => auth()->id()]);

        return redirect()->route('admin.examinations.index')
            ->with('success', 'Pemeriksaan berhasil dicatat.');
    }

    public function show(Examination $examination)
    {
        return view('admin.examinations.show', compact('examination'));
    }

    public function edit(Examination $examination)
    {
        $patients = Patient::all();
        return view('admin.examinations.edit', compact('examination', 'patients'));
    }

    public function update(Request $request, Examination $examination)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'pregnancy_id' => 'nullable|exists:pregnancies,id',
            'tgl_periksa' => 'required|date',
            'usia_kehamilan' => 'nullable|integer|min:0',
            'tekanan_darah' => 'nullable|string|max:20',
            'djj' => 'nullable|integer|min:0',
            'berat_badan' => 'nullable|numeric|min:0',
            'tinggi_fundus' => 'nullable|numeric|min:0',
            'keluhan' => 'nullable|string',
            'subjektif' => 'nullable|string',
            'objektif' => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'obat_diberikan' => 'nullable|string',
            'jadwal_kontrol' => 'nullable|date',
        ]);

        $examination->update($validated);
        return redirect()->route('admin.examinations.index')
            ->with('success', 'Pemeriksaan berhasil diperbarui.');
    }

    public function destroy(Examination $examination)
    {
        $examination->delete();
        return redirect()->route('admin.examinations.index')
            ->with('success', 'Pemeriksaan berhasil dihapus.');
    }
}
