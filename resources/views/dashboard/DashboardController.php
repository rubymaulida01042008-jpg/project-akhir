<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\OsisReport;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Mengarahkan pengguna ke dashboard sesuai role-nya
    public function redirectByRole()
    {
        return match (auth()->user()->role) {
            User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_COUNSELOR => redirect()->route('counselor.dashboard'),
            User::ROLE_STAFF => redirect()->route('staff.dashboard'),
            User::ROLE_OSIS => redirect()->route('osis.dashboard'),
            default => abort(403, 'Role pengguna tidak dikenali.'),
        };
    }

    // Jumlah siswa aktif, yang pernah melanggar, dan yang tidak pernah melanggar
    private function studentInfo(): array
    {
        $total = Student::where('is_active', true)->count();

        $withViolations = Student::where('is_active', true)
            ->whereHas('violations')
            ->count();

        return [
            'totalStudents' => $total,
            'withViolations' => $withViolations,
            // Siswa tanpa catatan tetap ikut terhitung
            'withoutViolations' => $total - $withViolations,
        ];
    }

    public function admin()
    {
        return view('dashboard.admin', $this->studentInfo() + [
            'totalClassrooms' => Classroom::count(),
            'totalTeachers' => Teacher::count(),
            'totalUsers' => User::count(),
            'totalViolations' => Violation::count(),
        ]);
    }

    public function counselor()
    {
        return view('dashboard.counselor', $this->studentInfo() + [
            'totalViolations' => Violation::count(),
            'totalPoints' => (int) Violation::sum('points'),
        ]);
    }

    public function staff(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $students = collect();

        if ($q !== '') {
            $students = Student::with('classroom')
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                          ->orWhere('student_number', 'like', "%{$q}%");
                })
                ->orderBy('name')
                ->limit(20)
                ->get();
        }

        return view('dashboard.staff', [
            'totalStudents' => Student::where('is_active', true)->count(),
            'q' => $q,
            'students' => $students,
        ]);
    }

    public function osis()
    {
        $byStatus = OsisReport::where('reported_by', auth()->id())
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard.osis', [
            'totalReports' => $byStatus->sum(),
            'pending' => $byStatus['pending'] ?? 0,
            'accepted' => $byStatus['accepted'] ?? 0,
            'rejected' => $byStatus['rejected'] ?? 0,
        ]);
    }
}