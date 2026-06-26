<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Pregnancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PregnancyController extends Controller
{
    public function index()
    {
        $pregnancies = Pregnancy::with('patient')
            ->latest()
            ->paginate(15);

        return view('admin.pregnancies.index', compact('pregnancies'));
    }

    public function create(Request $request)
    {
        $patients = Patient::orderBy('nama')->get();
        $patient = null;

        if ($request->patient_id) {
            $patient = $patients->firstWhere('id', $request->patient_id);
        }

        return view('admin.pregnancies.create', compact('patients', 'patient'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'hpht' => 'required|date',
            'hpl' => 'nullable|date|after_or_equal:hpht',
            'gpa' => 'nullable|string|max:10',
            'risiko' => 'required|in:rendah,sedang,tinggi',
            'status' => 'required|in:aktif,selesai,keguguran',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            if ($validated['status'] === 'aktif') {
                Pregnancy::where('patient_id', $validated['patient_id'])
                    ->where('status', 'aktif')
                    ->update(['status' => 'selesai']);
            }

            $hpht = \Carbon\Carbon::parse($validated['hpht']);

            Pregnancy::create([
                'patient_id' => $validated['patient_id'],
                'hpht' => $validated['hpht'],
                'hpl' => $validated['hpl'] ?? $hpht->copy()->addDays(280)->toDateString(),
                'gpa' => $validated['gpa'] ?? null,
                'risiko' => $validated['risiko'],
                'status' => $validated['status'],
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()->route('admin.pregnancies.index')
            ->with('success', 'Data kehamilan berhasil dibuat.');
    }

    public function edit(Pregnancy $pregnancy)
    {
        $pregnancy->load('patient');
        $patients = Patient::orderBy('nama')->get();

        return view('admin.pregnancies.edit', compact('pregnancy', 'patients'));
    }

    public function update(Request $request, Pregnancy $pregnancy)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'hpht' => 'required|date',
            'hpl' => 'required|date|after_or_equal:hpht',
            'gpa' => 'nullable|string|max:10',
            'risiko' => 'required|in:rendah,sedang,tinggi',
            'status' => 'required|in:aktif,selesai,keguguran',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($pregnancy, $validated) {
            if ($validated['status'] === 'aktif') {
                Pregnancy::where('patient_id', $validated['patient_id'])
                    ->where('status', 'aktif')
                    ->whereKeyNot($pregnancy->id)
                    ->update(['status' => 'selesai']);
            }

            $pregnancy->update($validated);
        });

        return redirect()->route('admin.pregnancies.index')
            ->with('success', 'Data kehamilan berhasil diperbarui.');
    }

    public function destroy(Pregnancy $pregnancy)
    {
        $pregnancy->delete();

        return redirect()->route('admin.pregnancies.index')
            ->with('success', 'Data kehamilan berhasil dihapus.');
    }
}

