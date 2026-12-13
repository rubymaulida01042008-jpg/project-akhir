<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Violation;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\User;

class DashboardController extends Controller
{
    public function redirectByRole()
    {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'counselor' => redirect()->route('counselor.dashboard'),
            'staff' => redirect()->route('staff.dashboard'),
            'osis' => redirect()->route('osis.dashboard'),
            default => abort(403),
        };
    }

    public function admin()
    {
        $totalClassrooms = Classroom::count();
        $totalTeachers = Teacher::count();
        $totalUsers = User::count();

        $totalStudents = Student::where('is_active', true)->count();

        $maleStudents = Student::where('is_active', true)
            ->where('gender', 'L')->count();

        $femaleStudents = Student::where('is_active', true)
            ->where('gender', 'P')->count();

        $withViolations = Student::where('is_active', true)
            ->whereHas('violations')->count();

        $withoutViolations = $totalStudents - $withViolations;

        $totalViolations = Violation::count();

        $recentStudents = Student::with('classroom')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalClassrooms',
            'totalTeachers',
            'totalUsers',
            'totalStudents',
            'maleStudents',
            'femaleStudents',
            'withViolations',
            'withoutViolations',
            'totalViolations',
            'recentStudents'
        ));
    }

    public function counselor()
    {
        $totalStudents = Student::where('is_active', true)->count();

        $withViolations = Student::where('is_active', true)
            ->whereHas('violations')->count();

        $withoutViolations = $totalStudents - $withViolations;

        $totalViolations = Violation::count();

        // Menghitung total akumulasi poin pelanggaran
        $totalPoints = Violation::sum('points');

        return view('dashboard.counselor', compact(
            'totalStudents',
            'withViolations',
            'withoutViolations',
            'totalViolations',
            'totalPoints'
        ));
    }

    public function staff()
    {
        return view('dashboard.placeholder', [
            'title' => 'Dashboard Staf Sekolah',
        ]);
    }

    public function osis()
    {
        return view('dashboard.osis');
    }
}
