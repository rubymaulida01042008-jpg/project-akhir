<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::with('homeroomTeacher')
            ->withCount('students')
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        return view('classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        $teachers = Teacher::orderBy('name')->get();

        return view('classrooms.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'grade_level' => ['required', Rule::in([7, 8, 9])],
            'academic_year' => ['required', 'string', 'max:9', 'regex:/^\d{4}\/\d{4}$/'],
            'homeroom_teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);

        Classroom::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function show(Classroom $classroom)
    {
        $classroom->load('homeroomTeacher');

        $students = $classroom->students()
            ->latest()
            ->paginate(12);

        return view('classrooms.show', compact('classroom', 'students'));
    }

    public function edit(Classroom $classroom)
    {
        $teachers = Teacher::orderBy('name')->get();

        return view('classrooms.edit', compact('classroom', 'teachers'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'grade_level' => ['required', Rule::in([7, 8, 9])],
            'academic_year' => ['required', 'string', 'max:9', 'regex:/^\d{4}\/\d{4}$/'],
            'homeroom_teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);

        $classroom->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy(Classroom $classroom)
    {
        if ($classroom->students()->exists()) {
            return redirect()
                ->route('students.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }

        $classroom->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Kelas berhasil dihapus!');
    }
}
