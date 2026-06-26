<?php
// app/Http/Controllers/Admin/InvoiceController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Patient;
use App\Services\InvoiceService;
use App\Services\MidtransService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(
        private InvoiceService  $invoiceService,
        private MidtransService $midtransService,
    ) {}

    public function index(Request $request)
    {
        $invoices = Invoice::with(['patient', 'payments'])
            ->when($request->search, fn($q, $s) =>
                $q->where('no_invoice', 'like', "%$s%")
                  ->orWhereHas('patient', fn($p) =>
                      $p->where('nama', 'like', "%$s%")
                  )
            )
            ->when($request->status, fn($q, $s) =>
                $q->where('status', $s)
            )
            ->when($request->tanggal, fn($q, $t) =>
                $q->whereDate('created_at', $t)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Summary hari ini
        $summary = [
            'total_hari_ini'    => Invoice::whereDate('created_at', today())->sum('total'),
            'lunas_hari_ini'    => Invoice::whereDate('created_at', today())->where('status', 'lunas')->count(),
            'belum_bayar'       => Invoice::where('status', 'belum_bayar')->count(),
            'pendapatan_bulan'  => Invoice::whereMonth('created_at', now()->month)
                ->where('status', 'lunas')->sum('total'),
        ];

        return view('admin.invoices.index', compact('invoices', 'summary'));
    }

    public function create(Request $request)
    {
        $patient = null;
        if ($request->patient_id) {
            $patient = Patient::with(['appointments' => fn($q) =>
                $q->where('status', 'selesai')->latest()->limit(5)
            ])->findOrFail($request->patient_id);
        }

        $patients = Patient::orderBy('nama')->get();
        $tarif = $this->invoiceService->getTarifList();
        return view('admin.invoices.create', compact('patient', 'patients', 'tarif'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'items'            => 'required|array|min:1',
            'items.*.nama'     => 'required|string',
            'items.*.qty'      => 'required|integer|min:1',
            'items.*.harga'    => 'required|numeric|min:0',
            'diskon'           => 'nullable|numeric|min:0',
            'catatan'          => 'nullable|string',
            'appointment_id'   => 'nullable|exists:appointments,id',
        ]);

        $patient = Patient::findOrFail($request->patient_id);
        $invoice = $this->invoiceService->store($patient, $request->all());

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', "Invoice {$invoice->no_invoice} berhasil dibuat.");
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'payments.admin', 'admin', 'appointment']);

        // Buat snap token untuk pembayaran online jika belum lunas
        $snapToken = null;
        if ($invoice->status !== 'lunas' && $invoice->sisa_tagihan > 0) {
            try {
                $snapToken = $this->midtransService->createSnapToken($invoice);
            } catch (\Exception $e) {
                // Midtrans belum dikonfigurasi, skip
            }
        }

        return view('admin.invoices.show', compact('invoice', 'snapToken'));
    }

    // Bayar tunai
    public function bayarTunai(Request $request, Invoice $invoice)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1|max:' . $invoice->sisa_tagihan,
        ]);

        $this->invoiceService->bayarTunai($invoice, $request->jumlah_bayar);

        return back()->with('success', 'Pembayaran tunai berhasil dicatat.');
    }

    // Download PDF Invoice
    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load(['patient', 'payments', 'admin']);

        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'))
            ->setPaper('a5', 'portrait');

        return $pdf->download("Invoice-{$invoice->no_invoice}.pdf");
    }

    // Webhook Midtrans
    public function midtransWebhook(Request $request)
    {
        try {
            $this->midtransService->handleNotification();
            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // Laporan keuangan harian
    public function laporanHarian(Request $request)
    {
        $tanggal = $request->tanggal ?? today()->toDateString();

        $invoices = Invoice::with(['patient', 'payments'])
            ->whereDate('created_at', $tanggal)
            ->get();

        $summary = [
            'total_invoice'  => $invoices->count(),
            'total_tagihan'  => $invoices->sum('total'),
            'total_lunas'    => $invoices->where('status', 'lunas')->sum('total'),
            'total_pending'  => $invoices->where('status', 'belum_bayar')->sum('total'),
            'per_metode'     => \App\Models\Payments::whereDate('tgl_bayar', $tanggal)
                ->where('status', 'sukses')
                ->selectRaw('metode, SUM(jumlah_bayar) as total')
                ->groupBy('metode')
                ->get(),
        ];

        return view('admin.invoices.laporan-harian', compact('invoices', 'summary', 'tanggal'));
    }
}
