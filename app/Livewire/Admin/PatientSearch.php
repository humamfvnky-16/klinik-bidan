<?php
// app/Livewire/Admin/PatientSearch.php

namespace App\Livewire\Admin;

use App\Models\Patient;
use Livewire\Component;

class PatientSearch extends Component
{
    public string $search = '';
    public bool $showResults = false;

    public function updatedSearch(): void
    {
        $this->showResults = strlen($this->search) >= 2;
    }

    public function selectPatient(string $id, string $nama): void
    {
        $this->dispatch('patient-selected', id: $id, nama: $nama);
        $this->search      = $nama;
        $this->showResults = false;
    }

    public function render()
    {
        $patients = collect();
        if ($this->showResults) {
            $patients = Patient::where('nama', 'like', "%{$this->search}%")
                ->orWhere('no_rm', 'like', "%{$this->search}%")
                ->orWhere('nik', 'like', "%{$this->search}%")
                ->limit(8)
                ->get();
        }

        return view('livewire.admin.patient-search', compact('patients'));
    }
}