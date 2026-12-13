
@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('classrooms.index') }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Kelas
        </a>

        <h2 class="fw-bold mt-3 mb-1">Edit Data Kelas</h2>
        <p class="text-muted">
            Perbarui informasi kelas dan wali kelas.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('classrooms.update', $classroom->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <h5 class="fw-bold mb-3">Informasi Kelas</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Kelas
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $classroom->name) }}"
                               placeholder="Contoh: X A"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tingkat Kelas
                        </label>

                        <select name="grade_level"
                                class="form-select"
                                required>
                            <option value="">Pilih Tingkat</option>

                            @foreach ([7, 8, 9] as $grade)
                                <option value="{{ $grade }}"
                                    {{ old('grade_level', $classroom->grade_level) == $grade ? 'selected' : '' }}>
                                    Kelas {{ $grade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tahun Ajaran
                        </label>

                        <input type="text"
                               name="academic_year"
                               class="form-control"
                               value="{{ old('academic_year', $classroom->academic_year) }}"
                               placeholder="2026/2027"
                               pattern="[0-9]{4}/[0-9]{4}"
                               required>

                        <small class="text-muted">
                            Contoh: 2026/2027
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Wali Kelas
                        </label>

                        <select name="homeroom_teacher_id"
                                class="form-select">

                            <option value="">
                                Belum Ditentukan
                            </option>

                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('homeroom_teacher_id', $classroom->homeroom_teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('classrooms.index') }}"
                       class="btn btn-outline-secondary rounded-3 px-4">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-primary rounded-3 px-4">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
