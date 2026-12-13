
@extends('layouts.app')

@section('title', 'Edit Pelanggaran')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Catatan Pelanggaran</h2>
        <p class="text-muted">Perbarui informasi pelanggaran peserta didik.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('violations.update', $violation->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Peserta Didik</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Pilih Peserta Didik --</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id', $violation->student_id) == $student->id ? 'selected' : '' }}>
                                {{ $student->name }} - {{ $student->student_number }}
                                ({{ $student->classroom->name ?? 'Tanpa Kelas' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori Pelanggaran</label>
                    <select name="violation_category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('violation_category_id', $violation->violation_category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} - {{ ucfirst($category->severity) }}
                                ({{ $category->points }} poin)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Pelanggaran</label>
                    <input type="date"
                        name="incident_date"
                        class="form-control"
                        value="{{ old('incident_date', $violation->incident_date->format('Y-m-d')) }}"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <textarea name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Tambahkan keterangan jika diperlukan">{{ old('description', $violation->description) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('violations.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
