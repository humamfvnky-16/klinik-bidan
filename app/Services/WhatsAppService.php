<?php
// app/Services/WhatsAppService.php

namespace App\Services;

use App\Models\WaNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private string $gatewayUrl;
    private string $token;

    public function __construct()
    {
        $this->gatewayUrl = config('services.whatsapp.url');
        $this->token      = config('services.whatsapp.token');
    }

    // Kirim pesan WA langsung
    public function send(string $phone, string $message): bool
    {
        $phone = $this->formatPhone($phone);

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post($this->gatewayUrl, [
                'target'  => $phone,
                'message' => $message,
            ]);

            $success = $response->successful();

            Log::info('WA sent', [
                'phone'   => $phone,
                'success' => $success,
                'status'  => $response->status(),
            ]);

            return $success;
        } catch (\Exception $e) {
            Log::error('WA send failed', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    // Kirim & simpan ke log
    public function sendAndLog(
        string $phone,
        string $message,
        string $type,
        ?int $userId = null,
    ): bool {
        $log = WaNotification::create([
            'user_id' => $userId,
            'phone'   => $phone,
            'type'    => $type,
            'message' => $message,
            'status'  => 'pending',
        ]);

        $success = $this->send($phone, $message);

        $log->update([
            'status'  => $success ? 'terkirim' : 'gagal',
            'sent_at' => now(),
        ]);

        return $success;
    }

    // Template pesan
    public function templateReminderKontrol(string $nama, string $tanggal, string $jam): string
    {
        return "Halo *{$nama}* 👋\n\n"
            . "Klinik Bidan mengingatkan bahwa Anda memiliki jadwal kontrol:\n\n"
            . "📅 *{$tanggal}*\n"
            . "🕐 Pukul *{$jam} WIB*\n\n"
            . "Harap hadir tepat waktu. Jika ingin reschedule, hubungi kami.\n\n"
            . "_Klinik Bidan — Melayani dengan Sepenuh Hati_ 🏥";
    }

    public function templateReminderImunisasi(string $namaBayi, string $namaIbu, string $vaksin, string $tanggal): string
    {
        return "Halo *{$namaIbu}* 👋\n\n"
            . "Jangan lupa imunisasi untuk *{$namaBayi}*:\n\n"
            . "💉 *{$vaksin}*\n"
            . "📅 Jadwal: *{$tanggal}*\n\n"
            . "Imunisasi penting untuk kesehatan si kecil. Segera hubungi kami untuk reservasi.\n\n"
            . "_Klinik Bidan — Melayani dengan Sepenuh Hati_ 🏥";
    }

    public function templateInvoice(string $nama, string $noInv, string $total, string $dueDate): string
    {
        return "Halo *{$nama}* 👋\n\n"
            . "Invoice pembayaran klinik telah dibuat:\n\n"
            . "🧾 No. Invoice: *{$noInv}*\n"
            . "💰 Total: *Rp {$total}*\n"
            . "📅 Jatuh Tempo: *{$dueDate}*\n\n"
            . "Silakan lakukan pembayaran sebelum jatuh tempo.\n\n"
            . "_Klinik Bidan — Melayani dengan Sepenuh Hati_ 🏥";
    }

    public function templateKonfirmasiBooking(string $nama, string $keperluan, string $tanggal, string $jam, string $noAntrian): string
    {
        return "Halo *{$nama}* 👋\n\n"
            . "Booking Anda telah dikonfirmasi:\n\n"
            . "📋 Keperluan: *{$keperluan}*\n"
            . "📅 Tanggal: *{$tanggal}*\n"
            . "🕐 Pukul: *{$jam} WIB*\n"
            . "🔢 No. Antrian: *{$noAntrian}*\n\n"
            . "Harap tiba 10 menit sebelum jadwal. Terima kasih!\n\n"
            . "_Klinik Bidan — Melayani dengan Sepenuh Hati_ 🏥";
    }

    private function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }
        return $phone;
    }
}