<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Violation;
use App\Models\ViolationCategory;
use Illuminate\Http\Request;

class ViolationController extends Controller
{
    // RIWAYAT PELANGGARAN
    public function index()
    {
        $violations = Violation::with([
            'student.classroom',
            'category',
            'recorder'
        ])
        ->latest('incident_date')
        ->latest()
        ->paginate(10);

        return view('violations.index', compact('violations'));
    }

    // FORM CATAT PELANGGARAN
    public function create()
    {
        $students = Student::with('classroom')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = ViolationCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('violations.create', compact(
            'students',
            'categories'
        ));
    }

    // SIMPAN PELANGGARAN
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation_category_id' => 'required|exists:violation_categories,id',
            'incident_date' => 'required|date',
            'description' => 'nullable|string|max:2000',
        ]);

        $student = Student::where('is_active', true)
            ->findOrFail($validated['student_id']);

        $category = ViolationCategory::where('is_active', true)
            ->findOrFail($validated['violation_category_id']);

        Violation::create([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'recorded_by' => auth()->id(),
            'incident_date' => $validated['incident_date'],
            'description' => $validated['description'] ?? null,
            'points' => $category->points,
        ]);

        return redirect()
            ->route('violations.index')
            ->with('success', 'Pelanggaran berhasil dicatat!');
    }

    // FORM EDIT
    public function edit(Violation $violation)
    {
        $students = Student::with('classroom')
            ->where(function ($query) use ($violation) {
                $query->where('is_active', true)
                    ->orWhere('id', $violation->student_id);
            })
            ->orderBy('name')
            ->get();

        $categories = ViolationCategory::where('is_active', true)
            ->orWhere('id', $violation->violation_category_id)
            ->orderBy('name')
            ->get();

        return view('violations.edit', compact(
            'violation',
            'students',
            'categories'
        ));
    }

    // UPDATE PELANGGARAN
    public function update(Request $request, Violation $violation)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation_category_id' => 'required|exists:violation_categories,id',
            'incident_date' => 'required|date',
            'description' => 'nullable|string|max:2000',
        ]);

        $student = Student::where('is_active', true)
            ->orWhere('id', $violation->student_id)
            ->findOrFail($validated['student_id']);

        $category = ViolationCategory::where('is_active', true)
            ->orWhere('id', $violation->violation_category_id)
            ->findOrFail($validated['violation_category_id']);

        $violation->update([
            'student_id' => $student->id,
            'violation_category_id' => $category->id,
            'incident_date' => $validated['incident_date'],
            'description' => $validated['description'] ?? null,
            'points' => $category->points,
        ]);

        return redirect()
            ->route('violations.index')
            ->with('success', 'Catatan pelanggaran berhasil diperbarui!');
    }

    // HAPUS PELANGGARAN
    public function destroy(Violation $violation)
    {
        $violation->delete();

        return redirect()
            ->route('violations.index')
            ->with('success', 'Catatan pelanggaran berhasil dihapus!');
    }
}
