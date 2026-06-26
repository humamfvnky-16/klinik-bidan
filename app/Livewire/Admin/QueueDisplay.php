<?php
// app/Livewire/Admin/QueueDisplay.php

namespace App\Livewire\Admin;

use App\Models\Queue;
use Livewire\Component;
use Livewire\Attributes\Poll;

class QueueDisplay extends Component
{
    public ?string $sedangDipanggil = null;
    public ?string $namaPasien = null;

    #[Poll(2000)] // polling setiap 2 detik
    public function render()
    {
        $queues = Queue::with(['appointment.patient'])
            ->whereDate('tgl', today())
            ->orderBy('no_antrian')
            ->get();

        $dipanggil = $queues->where('status', 'dipanggil')->first();
        $this->sedangDipanggil = $dipanggil?->no_antrian;
        $this->namaPasien      = $dipanggil?->appointment?->patient?->nama;

        $menunggu = $queues->where('status', 'menunggu');
        $selesai  = $queues->where('status', 'selesai');

        return view('livewire.admin.queue-display', compact(
            'queues', 'menunggu', 'selesai'
        ));
    }
}