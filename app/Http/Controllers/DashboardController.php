<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function index(Request $request): mixed
    {
        $user = $request->user();

        if ($user->hasRole('super_admin')) {
            return redirect()->route('super-admin.users.index')
                ->with('success', 'Selamat datang, Super Admin!');
        }

        if ($user->hasRole('admin')) {
            return view('admin.dashboard', [
                'stats' => $this->adminStats(),
            ]);
        }

        if ($user->hasRole('pasien')) {
            return redirect()->route('pasien.dashboard');
        }

        abort(403);
    }

    private function adminStats(): array
    {
        return [
            'pasien_hari_ini'   => \App\Models\Appointment::whereDate('tgl_appointment', today())->count(),
            'total_pasien'      => \App\Models\Patient::count(),
            'ibu_hamil_aktif'   => \App\Models\Pregnancy::where('status', 'aktif')->count(),
            'pendapatan_hari_ini' => \App\Models\Payments::whereDate('tgl_bayar', today())->where('status', 'sukses')->sum('jumlah_bayar'),
        ];
    }
}
