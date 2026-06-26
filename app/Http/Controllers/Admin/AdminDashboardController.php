<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Patient, Appointment, Pregnancy, Payments, Queue};

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pasien_hari_ini'     => Appointment::whereDate('tgl_appointment', today())->count(),
            'total_pasien'        => Patient::count(),
            'ibu_hamil_aktif'     => Pregnancy::where('status', 'aktif')->count(),
            'pendapatan_hari_ini' => Payments::whereDate('tgl_bayar', today())->where('status', 'sukses')->sum('jumlah_bayar'),
            'antrean_menunggu'    => Queue::whereDate('tgl', today())->where('status', 'menunggu')->count(),
            'pasien_baru_bulan'   => Patient::whereMonth('created_at', now()->month)->count(),
        ];

        // Grafik kunjungan 7 hari terakhir
        $grafik = Appointment::selectRaw('DATE(tgl_appointment) as tgl, COUNT(*) as total')
            ->whereBetween('tgl_appointment', [now()->subDays(6), now()])
            ->where('status', '!=', 'batal')
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get()
            ->keyBy('tgl');

        $appointmentsHariIni = Appointment::with('patient')
            ->whereDate('tgl_appointment', today())
            ->orderBy('jam_appointment')
            ->get();

        return view('admin.dashboard', compact('stats', 'grafik', 'appointmentsHariIni'));
    }
}
