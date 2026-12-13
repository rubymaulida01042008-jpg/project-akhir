@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('students.index') }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <h2 class="fw-bold mt-3 mb-1">Tambah Kelas</h2>
        <p class="text-muted">Masukkan informasi kelas baru.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('classrooms.store') }}" method="POST">
                @csrf

                {{-- Nama Kelas --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kelas</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control rounded-3 @error('name') is-invalid @enderror"
                        placeholder="Contoh: X IPA 1"
                        value="{{ old('name') }}"
                        required
                    >

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tingkat Kelas --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tingkat Kelas</label>

                    <select
                        name="grade_level"
                        class="form-select rounded-3 @error('grade_level') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih tingkat kelas</option>
                        <option value="7" {{ old('grade_level') == 7 ? 'selected' : '' }}>VII (7)</option>
                        <option value="8" {{ old('grade_level') == 8 ? 'selected' : '' }}>VIII (8)</option>
                        <option value="9" {{ old('grade_level') == 9 ? 'selected' : '' }}>IX (9)</option>
                    </select>

                    @error('grade_level')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tahun Ajaran --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tahun Ajaran</label>

                    <input
                        type="text"
                        name="academic_year"
                        class="form-control rounded-3 @error('academic_year') is-invalid @enderror"
                        placeholder="Contoh: 2026/2027"
                        value="{{ old('academic_year') }}"
                        maxlength="9"
                        required
                    >

                    @error('academic_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Wali Kelas --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Wali Kelas</label>

                    <select
                        name="homeroom_teacher_id"
                        class="form-select rounded-3 @error('homeroom_teacher_id') is-invalid @enderror"
                    >
                        <option value="">Pilih wali kelas (opsional)</option>

                        @foreach ($teachers as $teacher)
                            <option
                                value="{{ $teacher->id }}"
                                {{ old('homeroom_teacher_id') == $teacher->id ? 'selected' : '' }}
                            >
                                {{ $teacher->name }}
                                @if ($teacher->nip)
                                    - {{ $teacher->nip }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('homeroom_teacher_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        Simpan Kelas
                    </button>

                    <a href="{{ route('students.index') }}"
                       class="btn btn-light rounded-pill px-4">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
