<?php
// app/Livewire/Admin/QueueManager.php

namespace App\Livewire\Admin;

use App\Models\Queue;
use Livewire\Component;
use Livewire\Attributes\Poll;

class QueueManager extends Component
{
    #[Poll(3000)]
    public function render()
    {
        $queues = Queue::with(['appointment.patient'])
            ->whereDate('tgl', today())
            ->orderBy('no_antrian')
            ->get();

        return view('livewire.admin.queue-manager', compact('queues'));
    }

    public function panggil(string $queueId): void
    {
        $queue = Queue::findOrFail($queueId);

        Queue::whereDate('tgl', today())
            ->where('status', 'dipanggil')
            ->update(['status' => 'selesai', 'selesai_at' => now()]);

        $queue->update(['status' => 'dipanggil', 'dipanggil_at' => now()]);
        $queue->appointment->update(['status' => 'dikonfirmasi']);

        $this->dispatch('antrian-dipanggil', [
            'no'   => $queue->no_antrian,
            'nama' => $queue->appointment->patient->nama,
        ]);
    }

    public function selesai(string $queueId): void
    {
        $queue = Queue::findOrFail($queueId);
        $queue->update(['status' => 'selesai', 'selesai_at' => now()]);
        $queue->appointment->update(['status' => 'selesai']);
    }

    public function skip(string $queueId): void
    {
        Queue::findOrFail($queueId)->update(['status' => 'skip']);
    }
}