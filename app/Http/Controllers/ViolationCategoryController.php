<?php

namespace App\Http\Controllers;

use App\Models\ViolationCategory;
use Illuminate\Http\Request;

class ViolationCategoryController extends Controller
{
    public function index()
    {
        $categories = ViolationCategory::latest()->get();

        return view('violation-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('violation-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:violation_categories,name',
            'severity' => 'required|in:ringan,sedang,berat',
            'description' => 'nullable|string',
            'points' => 'required|integer|min:1|max:65535',
        ]);

        ViolationCategory::create($validated);

        return redirect()
            ->route('violation-categories.index')
            ->with('success', 'Jenis pelanggaran berhasil ditambahkan.');
    }

    public function edit(ViolationCategory $violationCategory)
    {
        return view('violation-categories.edit', compact('violationCategory'));
    }

    public function update(Request $request, ViolationCategory $violationCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:violation_categories,name,' . $violationCategory->id,
            'severity' => 'required|in:ringan,sedang,berat',
            'description' => 'nullable|string',
            'points' => 'required|integer|min:1|max:65535',
        ]);

        $violationCategory->update($validated);

        return redirect()
            ->route('violation-categories.index')
            ->with('success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    public function destroy(ViolationCategory $violationCategory)
    {
        if ($violationCategory->violations()->exists()) {
            return back()->with('error', 'Jenis pelanggaran sudah digunakan dan tidak dapat dihapus.');
        }

        $violationCategory->delete();

        return redirect()
            ->route('violation-categories.index')
            ->with('success', 'Jenis pelanggaran berhasil dihapus.');
    }
}
