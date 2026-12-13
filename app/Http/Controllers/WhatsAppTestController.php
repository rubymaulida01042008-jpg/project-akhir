<?php

namespace App\Http\Controllers;

use App\Models\WhatsappMessageLog;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Throwable;

class WhatsAppTestController extends Controller
{
    public function index()
    {
        return view('whatsapp-test.index');
    }

    public function send(Request $request, WhatsAppService $whatsapp)
    {
        // Validasi nomor WhatsApp dan isi pesan
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // Membersihkan format nomor telepon
        $phone = preg_replace('/\D+/', '', $validated['phone']);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }

        // Mengambil pesan yang diketik oleh Guru BK
        $message = trim($validated['message']);

        // Memeriksa konfigurasi token Fonnte
        if (!config('services.whatsapp.token')) {
            return back()
                ->withInput()
                ->with('error', 'Token Fonnte belum dikonfigurasi.');
        }

        try {
            // Mengirim pesan sesuai isi yang diketik
            $response = $whatsapp->sendMessage($phone, $message);

            // Menyimpan riwayat pesan berhasil
            WhatsappMessageLog::create([
                'student_id' => null,
                'sent_by' => auth()->id(),
                'recipient_phone' => $phone,
                'message_type' => 'test',
                'message_body' => $message,
                'status' => 'sent',
                'api_response' => json_encode($response),
                'sent_at' => Carbon::now(),
            ]);

            return back()->with(
                'success',
                'Pesan WhatsApp berhasil dikirim dan riwayat tersimpan!'
            );

        } catch (Throwable $e) {

            // Menyimpan riwayat jika pengiriman gagal
            WhatsappMessageLog::create([
                'student_id' => null,
                'sent_by' => auth()->id(),
                'recipient_phone' => $phone,
                'message_type' => 'test',
                'message_body' => $message,
                'status' => 'failed',
                'api_response' => $e->getMessage(),
                'sent_at' => null,
            ]);

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pengiriman WhatsApp gagal. Silakan periksa kembali konfigurasi Fonnte.'
                );
        }
    }
}
