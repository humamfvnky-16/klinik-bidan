<?php
// app/Exports/ImunisasiExport.php

namespace App\Exports;

use App\Models\Immunization;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ImunisasiExport implements
    FromQuery, WithHeadings, WithMapping,
    WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        private ?string $dari = null,
        private ?string $sampai = null,
    ) {}

    public function query()
    {
        return Immunization::with(['baby.delivery.pregnancy.patient', 'admin'])
            ->when($this->dari, fn($q) =>
                $q->whereDate('tgl_imunisasi', '>=', $this->dari)
            )
            ->when($this->sampai, fn($q) =>
                $q->whereDate('tgl_imunisasi', '<=', $this->sampai)
            )
            ->orderByDesc('tgl_imunisasi');
    }

    public function headings(): array
    {
        return [
            'Tanggal', 'Nama Bayi', 'Nama Ibu', 'No. RM Ibu',
            'Jenis Vaksin', 'Dosis ke-', 'No. Batch',
            'Jadwal Berikutnya', 'Petugas', 'Catatan',
        ];
    }

    public function map($imun): array
    {
        $patient = $imun->baby?->delivery?->pregnancy?->patient;
        return [
            $imun->tgl_imunisasi->format('d/m/Y'),
            $imun->baby?->nama ?? '-',
            $patient?->nama ?? '-',
            $patient?->no_rm_formatted ?? '-',
            $imun->jenis_vaksin,
            $imun->dosis_ke,
            $imun->no_batch ?? '-',
            $imun->jadwal_berikutnya?->format('d/m/Y') ?? '-',
            $imun->admin?->name ?? '-',
            $imun->catatan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
            ],
        ];
    }

    public function title(): string { return 'Imunisasi'; }
}