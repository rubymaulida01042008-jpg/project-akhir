<?php

namespace App\Http\Controllers;

use App\Models\OsisReport;
use App\Models\Student;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OsisReportController extends Controller
{
    // FORM KIRIM LAPORAN OSIS
    public function create()
    {
        $students = Student::with('classroom')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = ViolationCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('osis-reports.create', compact(
            'students',
            'categories'
        ));
    }

    // SIMPAN LAPORAN DARI OSIS
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                Rule::exists('students', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
            'violation_category_id' => [
                'nullable',
                'exists:violation_categories,id',
            ],
            'incident_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'description' => [
                'required',
                'string',
                'min:10',
                'max:2000',
            ],
        ], [
            'student_id.required' => 'Silakan pilih siswa yang dilaporkan.',
            'student_id.exists' => 'Siswa yang dipilih tidak ditemukan atau tidak aktif.',
            'incident_date.required' => 'Tanggal kejadian wajib diisi.',
            'incident_date.before_or_equal' => 'Tanggal kejadian tidak boleh melebihi hari ini.',
            'description.required' => 'Keterangan kejadian wajib diisi.',
            'description.min' => 'Keterangan minimal 10 karakter.',
        ]);

        $validated['reported_by'] = auth()->id();
        $validated['status'] = 'pending';

        OsisReport::create($validated);

        return redirect()
            ->route('osis-reports.index')
            ->with('success', 'Laporan berhasil dikirim dan menunggu verifikasi Guru BK.');
    }

    // RIWAYAT LAPORAN MILIK OSIS
    public function index()
    {
        $reports = OsisReport::with([
                'student.classroom',
                'category',
                'verifier',
            ])
            ->where('reported_by', auth()->id())
            ->latest()
            ->paginate(10);

        return view('osis-reports.index', compact('reports'));
    }

    // DAFTAR LAPORAN UNTUK GURU BK DAN ADMIN
    public function review()
    {
        $reports = OsisReport::with([
                'student.classroom',
                'reporter',
                'category',
                'verifier',
            ])
            ->latest()
            ->paginate(10);

        $categories = ViolationCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('osis-reports.review', compact(
            'reports',
            'categories'
        ));
    }

    // VERIFIKASI LAPORAN
    public function verify(Request $request, OsisReport $osisReport)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['accepted', 'rejected']),
            ],
            'violation_category_id' => [
                'nullable',
                'required_if:status,accepted',
                Rule::exists('violation_categories', 'id')
                    ->where('is_active', true),
            ],
            'verification_note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'status.required' => 'Silakan tentukan hasil verifikasi.',
            'violation_category_id.required_if' => 'Kategori wajib dipilih jika laporan diterima.',
            'violation_category_id.exists' => 'Kategori tidak ditemukan atau tidak aktif.',
        ]);

        DB::transaction(function () use ($osisReport, $validated) {

            $report = OsisReport::whereKey($osisReport->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($report->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Laporan ini sudah pernah diverifikasi.',
                ]);
            }

            if ($validated['status'] === 'accepted') {

                $category = ViolationCategory::where('is_active', true)
                    ->findOrFail($validated['violation_category_id']);

                Violation::create([
                    'student_id' => $report->student_id,
                    'violation_category_id' => $category->id,
                    'recorded_by' => auth()->id(),
                    'osis_report_id' => $report->id,
                    'incident_date' => $report->incident_date,
                    'description' => $report->description,
                    'points' => $category->points,
                ]);

                $report->violation_category_id = $category->id;
            }

            $report->status = $validated['status'];
            $report->verified_by = auth()->id();
            $report->verified_at = now();
            $report->verification_note = $validated['verification_note'] ?? null;

            $report->save();
        });

        return redirect()
            ->route('osis-reports.review')
            ->with('success', 'Laporan berhasil diverifikasi.');
    }
}
