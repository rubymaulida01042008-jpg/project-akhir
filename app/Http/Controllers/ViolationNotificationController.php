<?php

namespace App\Http\Controllers;

use App\Models\Violation;

class ViolationNotificationController extends Controller
{
    public function preview(Violation $violation)
    {
        $violation->load([
            'student.classroom',
            'category',
            'recorder',
        ]);

        $student = $violation->student;

        // Gunakan sapaan umum jika nama wali belum tersedia.
        $guardianName = $student->guardian_name
            ?: 'Bapak/Ibu Wali Siswa';

        // Pesan umum tanpa menyebut detail pelanggaran siswa.
        $message = "Yth. {$guardianName},\n\n"
            . "Kami dari pihak sekolah ingin mengundang Bapak/Ibu "
            . "untuk berkomunikasi dengan pihak sekolah terkait "
            . "perkembangan kedisiplinan peserta didik.\n\n"
            . "Silakan menghubungi pihak Guru BK melalui jalur "
            . "komunikasi resmi sekolah.\n\n"
            . "Terima kasih atas perhatian dan kerja samanya.\n"
            . "Tim SIKAP";

        // Periksa kelengkapan kontak wali.
        $contactComplete = !empty($student->guardian_name)
            && !empty($student->guardian_phone);

        return view('violations.notification-preview', [
            'violation' => $violation,
            'student' => $student,
            'message' => $message,
            'contactComplete' => $contactComplete,
        ]);
    }
}
