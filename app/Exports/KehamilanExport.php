<?php
// app/Exports/KehamilanExport.php

namespace App\Exports;

use App\Models\Pregnancy;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class KehamilanExport implements
    FromQuery, WithHeadings, WithMapping,
    WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        private string $dari,
        private string $sampai,
    ) {}

    public function query()
    {
        return Pregnancy::with(['patient', 'examinations'])
            ->whereBetween('created_at', [$this->dari, $this->sampai])
            ->orderByDesc('created_at');
    }

    public function headings(): array
    {
        return [
            'Nama Ibu', 'No. RM', 'HPHT', 'HPL',
            'GPA', 'Risiko', 'Status', 'Jml Pemeriksaan',
        ];
    }

    public function map($p): array
    {
        return [
            $p->patient->nama,
            $p->patient->no_rm_formatted,
            $p->hpht->format('d/m/Y'),
            $p->hpl->format('d/m/Y'),
            $p->gpa ?? '-',
            ucfirst($p->risiko),
            ucfirst($p->status),
            $p->examinations->count(),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EC4899']],
            ],
        ];
    }

    public function title(): string { return 'Kehamilan'; }
}