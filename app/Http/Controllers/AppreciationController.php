<?php

namespace App\Http\Controllers;

use App\Models\Student;

class AppreciationController extends Controller
{
    public function index()
    {
        $students = Student::with('classroom')
            ->withCount('violations')
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->filter(function ($student) {
                return $student->violations_count == 0;
            });

        return view('appreciation.index', compact('students'));
    }
}
