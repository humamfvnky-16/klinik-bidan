<?php
// app/Http/Controllers/Pasien/PasienDashboardController.php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Auth;

class PasienDashboardController extends Controller
{
    public function __construct(private MidtransService $midtransService) {}

    public function index()
    {
        $user    = Auth::user();
        $patient = $user->patient;

        abort_if(!$patient, 404, 'Data pasien tidak ditemukan.');

        $jadwalMendatang = $patient->appointments()
            ->where('status', '!=', 'batal')
            ->where('tgl_appointment', '>=', today())
            ->orderBy('tgl_appointment')
            ->limit(3)
            ->get();

        $riwayatTerakhir = $patient->examinations()
            ->with('pregnancy')
            ->latest('tgl_periksa')
            ->limit(3)
            ->get();

        $tagihanBelumBayar = $patient->invoices()
            ->where('status', '!=', 'lunas')
            ->where('status', '!=', 'batal')
            ->count();

        return view('pasien.dashboard', compact(
            'patient', 'jadwalMendatang', 'riwayatTerakhir', 'tagihanBelumBayar'
        ));
    }

    public function tagihan()
    {
        $patient  = Auth::user()->patient;
        $invoices = $patient->invoices()
            ->with('payments')
            ->latest()
            ->paginate(10);

        return view('pasien.tagihan', compact('invoices'));
    }

    public function showTagihan(Invoice $invoice)
    {
        // Pastikan invoice milik pasien ini
        abort_if($invoice->patient_id !== Auth::user()->patient->id, 403);

        $invoice->load(['payments', 'admin']);

        $snapToken = null;
        if ($invoice->status !== 'lunas' && $invoice->sisa_tagihan > 0) {
            try {
                $snapToken = $this->midtransService->createSnapToken($invoice);
            } catch (\Exception $e) {}
        }

        return view('pasien.tagihan-detail', compact('invoice', 'snapToken'));
    }

    public function riwayat()
    {
        $patient      = Auth::user()->patient;
        $examinations = $patient->examinations()
            ->with(['pregnancy', 'admin'])
            ->latest('tgl_periksa')
            ->paginate(10);

        return view('pasien.riwayat', compact('examinations'));
    }

    public function downloadHasil(\App\Models\Examination $examination)
    {
        abort_if($examination->patient_id !== Auth::user()->patient->id, 403);

        $examination->load(['patient', 'pregnancy', 'admin']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.hasil-pemeriksaan', compact('examination'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("Hasil-Periksa-{$examination->tgl_periksa->format('d-m-Y')}.pdf");
    }

    public function imunisasi()
    {
        $patient = Auth::user()->patient;

        // Ambil semua bayi dari persalinan pasien ini
        $babies = \App\Models\Baby::whereHas('delivery.pregnancy', fn($q) =>
            $q->where('patient_id', $patient->id)
        )->with(['immunizations', 'growthRecords'])->get();

        return view('pasien.imunisasi', compact('babies'));
    }
}