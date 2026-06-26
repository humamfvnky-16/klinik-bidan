<?php
// app/Exports/KeuanganExport.php

namespace App\Exports;

use App\Models\Invoice;
use App\Models\Payments;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class KeuanganExport implements WithMultipleSheets
{
    public function __construct(
        private string $dari,
        private string $sampai,
    ) {}

    public function sheets(): array
    {
        return [
            new InvoiceSheet($this->dari, $this->sampai),
            new PaymentsSheet($this->dari, $this->sampai),
            new RingkasanSheet($this->dari, $this->sampai),
        ];
    }
}

// Sheet 1: Daftar Invoice
class InvoiceSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(private string $dari, private string $sampai) {}

    public function collection()
    {
        return Invoice::with(['patient', 'payments'])
            ->whereBetween('created_at', [$this->dari . ' 00:00:00', $this->sampai . ' 23:59:59'])
            ->orderByDesc('created_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No. Invoice', 'Tanggal', 'Nama Pasien', 'No. RM',
            'Total Tagihan', 'Diskon', 'Total Bersih',
            'Total Dibayar', 'Sisa', 'Status',
        ];
    }

    public function map($invoice): array
    {
        return [
            $invoice->no_invoice,
            $invoice->created_at->format('d/m/Y'),
            $invoice->patient->nama,
            $invoice->patient->no_rm_formatted,
            $invoice->subtotal,
            $invoice->diskon,
            $invoice->total,
            $invoice->total_bayar,
            $invoice->sisa_tagihan,
            ucfirst(str_replace('_', ' ', $invoice->status)),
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

    public function title(): string { return 'Invoice'; }
}

// Sheet 2: Riwayat Pembayaran
class PaymentsSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(private string $dari, private string $sampai) {}

    public function collection()
    {
        return Payments::with(['invoice.patient'])
            ->whereBetween('tgl_bayar', [$this->dari . ' 00:00:00', $this->sampai . ' 23:59:59'])
            ->where('status', 'sukses')
            ->orderByDesc('tgl_bayar')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal Bayar', 'No. Invoice', 'Nama Pasien',
            'Metode', 'Jumlah', 'Ref. Transaksi', 'Status',
        ];
    }

    public function map($payments): array
    {
        return [
            $payments->tgl_bayar?->format('d/m/Y H:i'),
            $payments->invoice->no_invoice,
            $payments->invoice->patient->nama,
            ucfirst($payments->metode),
            $payments->jumlah_bayar,
            $payments->ref_transaksi ?? '-',
            ucfirst($payments->status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '059669']],
            ],
        ];
    }

    public function title(): string { return 'Pembayaran'; }
}

// Sheet 3: Ringkasan per Metode
class RingkasanSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(private string $dari, private string $sampai) {}

    public function collection()
    {
        $perMetode = Payments::whereBetween('tgl_bayar', [$this->dari . ' 00:00:00', $this->sampai . ' 23:59:59'])
            ->where('status', 'sukses')
            ->selectRaw('metode, COUNT(*) as jumlah_transaksi, SUM(jumlah_bayar) as total')
            ->groupBy('metode')
            ->get()
            ->map(fn($p) => [
                ucfirst($p->metode),
                $p->jumlah_transaksi,
                $p->total,
            ]);

        return $perMetode;
    }

    public function headings(): array
    {
        return ['Metode Pembayaran', 'Jumlah Transaksi', 'Total (Rp)'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '7C3AED']],
            ],
        ];
    }

    public function title(): string { return 'Ringkasan'; }
}