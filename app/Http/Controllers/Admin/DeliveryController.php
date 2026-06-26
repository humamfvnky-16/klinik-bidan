<?php

namespace App\Http\Controllers\Admin;

use App\Models\Delivery;
use App\Models\Pregnancy;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:delivery.view')->only(['index', 'show']);
        $this->middleware('permission:delivery.create')->only(['create', 'store']);
        $this->middleware('permission:delivery.edit')->only(['edit', 'update']);
    }

    public function index()
    {
        $deliveries = Delivery::with(['pregnancy.patient', 'babies', 'admin'])
            ->latest('tgl_persalinan')
            ->paginate(15);

        return view('admin.deliveries.index', compact('deliveries'));
    }

    public function create()
    {
        $pregnancies = Pregnancy::with('patient')
            ->where('status', 'aktif')
            ->latest()
            ->get();

        return view('admin.deliveries.create', compact('pregnancies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pregnancy_id' => 'required|exists:pregnancies,id',
            'tgl_persalinan' => 'required|date',
            'jenis' => 'required|in:normal,sc,vakum,forcep',
            'kondisi_ibu' => 'required|in:baik,sedang,kritis',
            'komplikasi' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'catatan' => 'nullable|string',
            'baby_nama' => 'nullable|string|max:255',
            'baby_jenis_kelamin' => 'required|in:L,P',
            'baby_berat_lahir' => 'required|numeric|min:0',
            'baby_panjang_lahir' => 'required|numeric|min:0',
            'baby_lingkar_kepala' => 'nullable|numeric|min:0',
            'baby_apgar_1' => 'nullable|integer|min:0',
            'baby_apgar_5' => 'nullable|integer|min:0',
            'baby_kondisi' => 'required|in:baik,sedang,kritis',
        ]);

        DB::transaction(function () use ($validated) {
            $delivery = Delivery::create([
                'pregnancy_id' => $validated['pregnancy_id'],
                'admin_id' => auth()->id(),
                'tgl_persalinan' => $validated['tgl_persalinan'],
                'jenis' => $validated['jenis'],
                'kondisi_ibu' => $validated['kondisi_ibu'],
                'komplikasi' => $validated['komplikasi'] ?? null,
                'tindakan' => $validated['tindakan'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $delivery->babies()->create([
                'nama' => $validated['baby_nama'] ?? null,
                'jenis_kelamin' => $validated['baby_jenis_kelamin'],
                'berat_lahir' => $validated['baby_berat_lahir'],
                'panjang_lahir' => $validated['baby_panjang_lahir'],
                'lingkar_kepala' => $validated['baby_lingkar_kepala'] ?? null,
                'apgar_1' => $validated['baby_apgar_1'] ?? null,
                'apgar_5' => $validated['baby_apgar_5'] ?? null,
                'kondisi' => $validated['baby_kondisi'],
            ]);

            Pregnancy::whereKey($validated['pregnancy_id'])->update(['status' => 'selesai']);
        });

        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Data persalinan berhasil dicatat.');
    }

    public function show(Delivery $delivery)
    {
        $delivery->load(['pregnancy.patient', 'babies', 'admin']);
        return view('admin.deliveries.show', compact('delivery'));
    }

    public function edit(Delivery $delivery)
    {
        $delivery->load(['pregnancy.patient', 'babies']);

        $pregnancies = Pregnancy::with('patient')
            ->where('status', 'aktif')
            ->orWhereKey($delivery->pregnancy_id)
            ->latest()
            ->get();

        return view('admin.deliveries.edit', compact('delivery', 'pregnancies'));
    }

    public function update(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'pregnancy_id' => 'required|exists:pregnancies,id',
            'tgl_persalinan' => 'required|date',
            'jenis' => 'required|in:normal,sc,vakum,forcep',
            'kondisi_ibu' => 'required|in:baik,sedang,kritis',
            'komplikasi' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'catatan' => 'nullable|string',
            'baby_nama' => 'nullable|string|max:255',
            'baby_jenis_kelamin' => 'required|in:L,P',
            'baby_berat_lahir' => 'required|numeric|min:0',
            'baby_panjang_lahir' => 'required|numeric|min:0',
            'baby_lingkar_kepala' => 'nullable|numeric|min:0',
            'baby_apgar_1' => 'nullable|integer|min:0',
            'baby_apgar_5' => 'nullable|integer|min:0',
            'baby_kondisi' => 'required|in:baik,sedang,kritis',
        ]);

        DB::transaction(function () use ($delivery, $validated) {
            $delivery->update([
                'pregnancy_id' => $validated['pregnancy_id'],
                'tgl_persalinan' => $validated['tgl_persalinan'],
                'jenis' => $validated['jenis'],
                'kondisi_ibu' => $validated['kondisi_ibu'],
                'komplikasi' => $validated['komplikasi'] ?? null,
                'tindakan' => $validated['tindakan'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $baby = $delivery->babies()->first();
            if ($baby) {
                $baby->update([
                    'nama' => $validated['baby_nama'] ?? null,
                    'jenis_kelamin' => $validated['baby_jenis_kelamin'],
                    'berat_lahir' => $validated['baby_berat_lahir'],
                    'panjang_lahir' => $validated['baby_panjang_lahir'],
                    'lingkar_kepala' => $validated['baby_lingkar_kepala'] ?? null,
                    'apgar_1' => $validated['baby_apgar_1'] ?? null,
                    'apgar_5' => $validated['baby_apgar_5'] ?? null,
                    'kondisi' => $validated['baby_kondisi'],
                ]);
            } else {
                $delivery->babies()->create([
                    'nama' => $validated['baby_nama'] ?? null,
                    'jenis_kelamin' => $validated['baby_jenis_kelamin'],
                    'berat_lahir' => $validated['baby_berat_lahir'],
                    'panjang_lahir' => $validated['baby_panjang_lahir'],
                    'lingkar_kepala' => $validated['baby_lingkar_kepala'] ?? null,
                    'apgar_1' => $validated['baby_apgar_1'] ?? null,
                    'apgar_5' => $validated['baby_apgar_5'] ?? null,
                    'kondisi' => $validated['baby_kondisi'],
                ]);
            }
        });

        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Data persalinan berhasil diperbarui.');
    }

    public function destroy(Delivery $delivery)
    {
        $delivery->delete();
        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Data persalinan berhasil dihapus.');
    }
}
