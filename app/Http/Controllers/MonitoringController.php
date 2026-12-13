<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index()
    {
        $students = Student::with('classroom')
            ->withSum('violations', 'points')
            ->orderBy('name')
            ->paginate(15);

        return view('monitoring.index', compact('students'));
    }
}
