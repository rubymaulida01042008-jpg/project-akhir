@extends('layouts.app')

@section('title', 'Catat Pelanggaran')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Catat Pelanggaran</h2>
        <p class="text-muted mb-0">
            Masukkan data pelanggaran peserta didik.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('violations.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Peserta Didik
                    </label>

                    <select name="student_id" class="form-select" required>
                        <option value="">-- Pilih Peserta Didik --</option>

                        @foreach ($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }}
                                - {{ $student->student_number }}
                                ({{ $student->classroom->name ?? 'Tanpa Kelas' }})
                            </option>
                        @endforeach
                    </select>

                    @error('student_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jenis Pelanggaran
                    </label>

                    <select name="violation_category_id" class="form-select" required>
                        <option value="">-- Pilih Jenis Pelanggaran --</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('violation_category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                                - {{ ucfirst($category->severity) }}
                                ({{ $category->points }} poin)
                            </option>
                        @endforeach
                    </select>

                    @error('violation_category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tanggal Kejadian
                    </label>

                    <input
                        type="date"
                        name="incident_date"
                        class="form-control"
                        value="{{ old('incident_date', date('Y-m-d')) }}"
                        required
                    >

                    @error('incident_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Keterangan Tambahan
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Tuliskan keterangan kejadian jika diperlukan..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Pelanggaran
                    </button>

                    <a href="{{ route('violations.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
