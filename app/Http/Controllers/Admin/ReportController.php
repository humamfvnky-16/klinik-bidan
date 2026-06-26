<?php
// app/Http/Controllers/Admin/ReportController.php

namespace App\Http\Controllers\Admin;

use App\Exports\PasienExport;
use App\Exports\KeuanganExport;
use App\Exports\ImunisasiExport;
use App\Http\Controllers\Controller;
use App\Models\{Patient, Pregnancy, Delivery, Immunization, Invoice, Payments};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $dari    = $request->dari    ?? now()->startOfMonth()->toDateString();
        $sampai  = $request->sampai  ?? now()->toDateString();
        $tipe    = $request->tipe    ?? 'keuangan';

        $stats = [
            'total_pasien'       => Patient::whereBetween('created_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])->count(),
            'total_kehamilan'    => Pregnancy::whereBetween('created_at', [$dari, $sampai])->count(),
            'total_persalinan'   => Delivery::whereBetween('created_at', [$dari, $sampai])->count(),
            'total_imunisasi'    => Immunization::whereBetween('tgl_imunisasi', [$dari, $sampai])->count(),
            'total_pendapatan'   => Payments::whereBetween('tgl_bayar', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
                ->where('status', 'sukses')->sum('jumlah_bayar'),
            'pendapatan_per_metode' => Payments::whereBetween('tgl_bayar', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
                ->where('status', 'sukses')
                ->selectRaw('metode, SUM(jumlah_bayar) as total')
                ->groupBy('metode')
                ->pluck('total', 'metode'),
        ];

        // Data grafik kunjungan 30 hari
        $grafikKunjungan = \App\Models\Appointment::selectRaw('DATE(tgl_appointment) as tgl, COUNT(*) as total')
            ->whereBetween('tgl_appointment', [$dari, $sampai])
            ->where('status', '!=', 'batal')
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get()
            ->keyBy('tgl');

        return view('admin.reports.index', compact(
            'stats', 'dari', 'sampai', 'tipe', 'grafikKunjungan'
        ));
    }

    public function export(Request $request, string $type)
    {
        $request->validate([
            'dari'   => 'required|date',
            'sampai' => 'required|date|after_or_equal:dari',
            'format' => 'required|in:excel,pdf',
        ]);

        $dari   = $request->dari;
        $sampai = $request->sampai;
        $format = $request->format;

        return match($type) {
            'pasien'      => $this->exportPasien($dari, $sampai, $format),
            'keuangan'    => $this->exportKeuangan($dari, $sampai, $format),
            'imunisasi'   => $this->exportImunisasi($dari, $sampai, $format),
            'kehamilan'   => $this->exportKehamilan($dari, $sampai, $format),
            default       => abort(404),
        };
    }

    private function exportPasien(string $dari, string $sampai, string $format)
    {
        if ($format === 'excel') {
            return Excel::download(
                new PasienExport($dari, $sampai),
                "Laporan-Pasien-{$dari}-sd-{$sampai}.xlsx"
            );
        }

        $patients = Patient::whereBetween('created_at', [$dari, $sampai])
            ->orderBy('no_rm')->get();

        $pdf = Pdf::loadView('pdf.laporan-pasien', compact('patients', 'dari', 'sampai'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("Laporan-Pasien-{$dari}-sd-{$sampai}.pdf");
    }

    private function exportKeuangan(string $dari, string $sampai, string $format)
    {
        if ($format === 'excel') {
            return Excel::download(
                new KeuanganExport($dari, $sampai),
                "Laporan-Keuangan-{$dari}-sd-{$sampai}.xlsx"
            );
        }

        $invoices = Invoice::with(['patient', 'payments'])
            ->whereBetween('created_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->orderByDesc('created_at')->get();

        $summary = [
            'total_tagihan'  => $invoices->sum('total'),
            'total_lunas'    => $invoices->where('status', 'lunas')->sum('total'),
            'total_pending'  => $invoices->where('status', 'belum_bayar')->sum('total'),
            'per_metode'     => Payments::whereBetween('tgl_bayar', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
                ->where('status', 'sukses')
                ->selectRaw('metode, SUM(jumlah_bayar) as total')
                ->groupBy('metode')
                ->pluck('total', 'metode'),
        ];

        $pdf = Pdf::loadView('pdf.laporan-keuangan', compact('invoices', 'summary', 'dari', 'sampai'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("Laporan-Keuangan-{$dari}-sd-{$sampai}.pdf");
    }

    private function exportImunisasi(string $dari, string $sampai, string $format)
    {
        if ($format === 'excel') {
            return Excel::download(
                new ImunisasiExport($dari, $sampai),
                "Laporan-Imunisasi-{$dari}-sd-{$sampai}.xlsx"
            );
        }

        $immunizations = Immunization::with(['baby.delivery.pregnancy.patient', 'admin'])
            ->whereBetween('tgl_imunisasi', [$dari, $sampai])
            ->orderByDesc('tgl_imunisasi')->get();

        $pdf = Pdf::loadView('pdf.laporan-imunisasi', compact('immunizations', 'dari', 'sampai'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("Laporan-Imunisasi-{$dari}-sd-{$sampai}.pdf");
    }

    private function exportKehamilan(string $dari, string $sampai, string $format)
    {
        $pregnancies = Pregnancy::with(['patient', 'examinations'])
            ->whereBetween('created_at', [$dari, $sampai])
            ->orderByDesc('created_at')->get();

        if ($format === 'excel') {
            // Simple collection export
            return Excel::download(
                new \App\Exports\KehamilanExport($dari, $sampai),
                "Laporan-Kehamilan-{$dari}-sd-{$sampai}.xlsx"
            );
        }

        $pdf = Pdf::loadView('pdf.laporan-kehamilan', compact('pregnancies', 'dari', 'sampai'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("Laporan-Kehamilan-{$dari}-sd-{$sampai}.pdf");
    }
}