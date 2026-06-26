<?php
// app/Exports/PasienExport.php

namespace App\Exports;

use App\Models\Patient;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PasienExport implements
    FromQuery, WithHeadings, WithMapping,
    WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        private ?string $dari = null,
        private ?string $sampai = null,
        private ?string $search = null,
    ) {}

    public function query()
    {
        return Patient::query()
            ->when($this->dari, fn($q) =>
                $q->whereDate('created_at', '>=', $this->dari)
            )
            ->when($this->sampai, fn($q) =>
                $q->whereDate('created_at', '<=', $this->sampai)
            )
            ->when($this->search, fn($q, $s) =>
                $q->where('nama', 'like', "%$s%")
                  ->orWhere('no_rm', 'like', "%$s%")
            )
            ->orderBy('no_rm');
    }

    public function headings(): array
    {
        return [
            'No. RM', 'Nama Pasien', 'NIK', 'Tempat Lahir',
            'Tanggal Lahir', 'Umur', 'Jenis Kelamin', 'Alamat',
            'No. HP', 'Gol. Darah', 'BPJS', 'No. BPJS',
            'Riwayat Alergi', 'Tanggal Daftar',
        ];
    }

    public function map($patient): array
    {
        return [
            $patient->no_rm_formatted,
            $patient->nama,
            $patient->nik ?? '-',
            $patient->tempat_lahir ?? '-',
            $patient->tgl_lahir->format('d/m/Y'),
            $patient->umur . ' tahun',
            $patient->jenis_kelamin === 'P' ? 'Perempuan' : 'Laki-laki',
            $patient->alamat ?? '-',
            $patient->phone ?? '-',
            $patient->gol_darah ?? '-',
            $patient->is_bpjs ? 'Ya' : 'Tidak',
            $patient->no_bpjs ?? '-',
            $patient->riwayat_alergi ?? '-',
            $patient->created_at->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'EC4899'],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Data Pasien';
    }
}