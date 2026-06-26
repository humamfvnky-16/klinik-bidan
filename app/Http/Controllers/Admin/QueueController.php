<?php
// app/Http/Controllers/Admin/QueueController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Models\Appointment;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index(Request $request)
    {
        $queues = Queue::with(['appointment.patient'])
            ->whereDate('tgl', today())
            ->orderBy('no_antrian')
            ->get();

        return view('admin.queues.index', compact('queues'));
    }

    public function panggil(Queue $queue)
    {
        // Set antrian sebelumnya selesai
        Queue::whereDate('tgl', today())
            ->where('status', 'dipanggil')
            ->update(['status' => 'selesai', 'selesai_at' => now()]);

        $queue->update([
            'status'       => 'dipanggil',
            'dipanggil_at' => now(),
        ]);

        $queue->appointment->update(['status' => 'dikonfirmasi']);

        return response()->json([
            'success'    => true,
            'no_antrian' => $queue->no_antrian,
            'nama'       => $queue->appointment->patient->nama,
        ]);
    }

    public function selesai(Queue $queue)
    {
        $queue->update([
            'status'     => 'selesai',
            'selesai_at' => now(),
        ]);
        $queue->appointment->update(['status' => 'selesai']);

        return response()->json(['success' => true]);
    }
}