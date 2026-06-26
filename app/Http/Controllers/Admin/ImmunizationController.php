<?php

namespace App\Http\Controllers\Admin;

use App\Models\Baby;
use App\Models\Immunization;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ImmunizationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:immunization.view')->only(['index', 'show']);
        $this->middleware('permission:immunization.create')->only(['create', 'store']);
        $this->middleware('permission:immunization.edit')->only(['edit', 'update']);
    }

    public function index()
    {
        $immunizations = Immunization::with(['baby.delivery.pregnancy.patient', 'admin'])
            ->latest('tgl_imunisasi')
            ->paginate(15);

        return view('admin.immunizations.index', compact('immunizations'));
    }

    public function create()
    {
        $babies = Baby::with(['delivery.pregnancy.patient'])
            ->latest()
            ->get();

        return view('admin.immunizations.create', compact('babies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'baby_id' => 'required|exists:babies,id',
            'jenis_vaksin' => 'required|string|max:255',
            'dosis_ke' => 'nullable|integer|min:1',
            'tgl_imunisasi' => 'required|date',
            'jadwal_berikutnya' => 'nullable|date',
            'no_batch' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        Immunization::create($validated + [
            'admin_id' => auth()->id(),
        ]);

        return redirect()->route('admin.immunizations.index')
            ->with('success', 'Data imunisasi berhasil dicatat.');
    }

    public function show(Immunization $immunization)
    {
        return view('admin.immunizations.show', compact('immunization'));
    }

    public function edit(Immunization $immunization)
    {
        $immunization->load(['baby.delivery.pregnancy.patient']);

        $babies = Baby::with(['delivery.pregnancy.patient'])
            ->latest()
            ->get();

        return view('admin.immunizations.edit', compact('immunization', 'babies'));
    }

    public function update(Request $request, Immunization $immunization)
    {
        $validated = $request->validate([
            'baby_id' => 'required|exists:babies,id',
            'jenis_vaksin' => 'required|string|max:255',
            'dosis_ke' => 'nullable|integer|min:1',
            'tgl_imunisasi' => 'required|date',
            'jadwal_berikutnya' => 'nullable|date',
            'no_batch' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $immunization->update($validated);
        return redirect()->route('admin.immunizations.index')
            ->with('success', 'Data imunisasi berhasil diperbarui.');
    }

    public function destroy(Immunization $immunization)
    {
        $immunization->delete();
        return redirect()->route('admin.immunizations.index')
            ->with('success', 'Data imunisasi berhasil dihapus.');
    }
}
