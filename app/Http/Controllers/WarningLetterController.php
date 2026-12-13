<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\WarningThreshold;
use App\Models\WarningLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarningLetterController extends Controller
{
    public function index()
    {
        $students = Student::with('classroom')
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($student) {
                $student->total_points = $student->total_points;

                $threshold = WarningThreshold::where(
                    'min_points',
                    '<=',
                    $student->total_points
                )->orderByDesc('min_points')->first();

                $student->recommended_sp = $threshold?->name ?? 'Belum mendapat SP';

                $student->already_issued = $threshold
                    ? $student->warningLetters()
                        ->where('letter_type', $threshold->name)
                        ->exists()
                    : false;

                return $student;
            });

        $warningLetters = WarningLetter::with(['student', 'issuer'])
            ->latest('issued_date')
            ->get();

        return view('warning-letters.index', compact(
            'students',
            'warningLetters'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $student = Student::where('is_active', true)
            ->findOrFail($request->student_id);

        $totalPoints = $student->total_points;

        $threshold = WarningThreshold::where(
            'min_points',
            '<=',
            $totalPoints
        )->orderByDesc('min_points')->first();

        if (!$threshold) {
            return back()->with('error', 'Peserta didik belum memenuhi batas poin untuk mendapatkan SP.');
        }

        $alreadyIssued = $student->warningLetters()
            ->where('letter_type', $threshold->name)
            ->exists();

        if ($alreadyIssued) {
            return back()->with('error', 'Surat ' . $threshold->name . ' untuk peserta didik ini sudah pernah diterbitkan.');
        }

        DB::transaction(function () use ($student, $threshold, $totalPoints, $request) {
            $sequence = WarningLetter::whereYear('issued_date', now()->year)->count() + 1;

            do {
                $letterNumber = sprintf(
                    '%03d/%s/SIKAP/%s',
                    $sequence++,
                    str_replace(' ', '', $threshold->name),
                    now()->year
                );
            } while (WarningLetter::where('letter_number', $letterNumber)->exists());

            WarningLetter::create([
                'student_id' => $student->id,
                'issued_by' => auth()->id(),
                'letter_number' => $letterNumber,
                'letter_type' => $threshold->name,
                'issued_date' => now()->toDateString(),
                'points_at_issue' => $totalPoints,
                'notes' => $request->notes,
            ]);
        });

        return redirect()
            ->route('warning-letters.index')
            ->with('success', 'Surat peringatan berhasil diterbitkan.');
    }

    public function print(WarningLetter $warningLetter)
    {
        $warningLetter->load(['student.classroom', 'issuer']);

        return view('warning-letters.print', [
            'letter' => $warningLetter,
        ]);
    }
}
