<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class WhatsAppService
{
    /**
     * Mengirim pesan WhatsApp melalui Fonnte.
     */
    public function sendMessage(string $to, string $message): array
    {
        $token = config('services.whatsapp.token');

        if (!$token) {
            throw new RuntimeException(
                'Token Fonnte belum dikonfigurasi.'
            );
        }

        $phone = preg_replace('/\D+/', '', $to);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }

        if (strlen($phone) < 10) {
            throw new RuntimeException(
                'Nomor WhatsApp penerima tidak valid.'
            );
        }

        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target' => $phone,
            'message' => $message,
        ]);

        $result = $response->json();

        if ($response->failed() || !($result['status'] ?? false)) {
            throw new RuntimeException(
                $result['reason']
                ?? $result['detail']
                ?? 'Gagal mengirim pesan melalui Fonnte.'
            );
        }

        return $result;
    }

    /**
     * Mengirim pesan percobaan.
     */
    public function sendHelloWorld(string $to): array
    {
        return $this->sendMessage(
            $to,
            'Halo! Ini adalah pesan percobaan dari sistem SIKAP. WhatsApp berhasil terhubung.'
        );
    }
}
