<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::with('homeroomTeacher')
            ->withCount([
                'students as total_students' => function ($query) {
                    $query->where('is_active', true);
                },
                'students as male_students' => function ($query) {
                    $query->where('is_active', true)
                          ->where('gender', 'male');
                },
                'students as female_students' => function ($query) {
                    $query->where('is_active', true)
                          ->where('gender', 'female');
                },
            ])
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        return view('students.index', compact('classrooms'));
    }

    public function create()
    {
        $classrooms = Classroom::orderBy('name')->get();

        return view('students.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'student_number' => [
                'required', 'string', 'max:20',
                'unique:students,student_number'
            ],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'guardian_name' => [
                'nullable',
                'required_with:guardian_phone',
                'string',
                'max:255',
            ],
            'guardian_phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],
            'photo' => [
                'nullable', 'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'guardian_name.required_with' =>
                'Nama wali wajib diisi jika nomor WhatsApp wali diisi.',
            'guardian_phone.regex' =>
                'Nomor WhatsApp hanya boleh berisi angka dan tanda +, -, atau kurung.',
            'guardian_phone.max' =>
                'Nomor WhatsApp maksimal 20 karakter.',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('student-photos', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit(Student $student)
    {
        $classrooms = Classroom::orderBy('name')->get();

        return view('students.edit', compact('student', 'classrooms'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'student_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('students', 'student_number')
                    ->ignore($student->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'guardian_name' => [
                'nullable',
                'required_with:guardian_phone',
                'string',
                'max:255',
            ],
            'guardian_phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],
            'photo' => [
                'nullable', 'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'guardian_name.required_with' =>
                'Nama wali wajib diisi jika nomor WhatsApp wali diisi.',
            'guardian_phone.regex' =>
                'Nomor WhatsApp hanya boleh berisi angka dan tanda +, -, atau kurung.',
            'guardian_phone.max' =>
                'Nomor WhatsApp maksimal 20 karakter.',
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('student-photos', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $student->update($validated);

        return redirect()
            ->route('classrooms.show', $student->classroom_id)
            ->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Student $student)
    {
        $classroomId = $student->classroom_id;

        $student->delete();

        return redirect()
            ->route('classrooms.show', $classroomId)
            ->with('success', 'Data siswa berhasil dihapus!');
    }
}
