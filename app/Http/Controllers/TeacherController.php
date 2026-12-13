<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('type')
            ->orderBy('name')
            ->paginate(10);

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => ['nullable', 'string', 'max:30', 'unique:teachers,nip'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'type' => ['required', Rule::in(['guru', 'staff', 'operator'])],
        ]);

        Teacher::create($validated);

        return redirect()->route('teachers.index')
            ->with('success', 'Data personel berhasil ditambahkan!');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'nip' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('teachers', 'nip')->ignore($teacher->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'type' => ['required', Rule::in(['guru', 'staff', 'operator'])],
        ]);

        $teacher->update($validated);

        return redirect()->route('teachers.index')
            ->with('success', 'Data personel berhasil diperbarui!');
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->classrooms()->exists()) {
            return redirect()->route('teachers.index')
                ->with('error', 'Personel ini masih terdaftar sebagai wali kelas.');
        }

        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success', 'Data personel berhasil dihapus!');
    }
}
