
@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <a href="{{ url()->previous() }}"
           class="text-decoration-none text-muted mb-2 d-inline-block">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <h2 class="fw-bold mb-1">Edit Data Siswa</h2>
        <p class="text-muted mb-0">
            Perbarui informasi peserta didik di sistem SIKAP.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('students.update', $student->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- FOTO SISWA --}}
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <img
                            id="preview-photo"
                            src="{{ $student->photo ? asset('storage/' . $student->photo) : '' }}"
                            alt="Foto Siswa"
                            class="edit-student-photo"
                            style="{{ $student->photo ? '' : 'display:none;' }}"
                        >

                        <div id="photo-placeholder"
                             class="edit-photo-placeholder"
                             style="{{ $student->photo ? 'display:none;' : '' }}">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    </div>

                    <label for="photo" class="form-label fw-semibold">
                        Ganti Foto Siswa
                    </label>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    @error('photo')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror

                    <small class="text-muted d-block mt-2">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>
                </div>

                <hr>

                {{-- IDENTITAS SISWA --}}
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-person-vcard text-primary me-2"></i>
                    Informasi Siswa
                </h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">NIS</label>
                        <input
                            type="text"
                            name="student_number"
                            class="form-control"
                            value="{{ old('student_number', $student->student_number) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $student->name) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kelas</label>
                        <select name="classroom_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>

                            @foreach ($classrooms as $classroom)
                                <option
                                    value="{{ $classroom->id }}"
                                    {{ old('classroom_id', $student->classroom_id) == $classroom->id ? 'selected' : '' }}
                                >
                                    {{ $classroom->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                        <select name="gender" class="form-select" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>

                            <option value="male"
                                {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>
                                Laki-laki
                            </option>

                            <option value="female"
                                {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                    </div>

                </div>

                <hr>

                {{-- DATA WALI --}}
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-people text-primary me-2"></i>
                    Informasi Orang Tua / Wali
                </h5>

                <p class="text-muted small mb-3">
                    Informasi kontak wali untuk komunikasi resmi sekolah.
                </p>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Orang Tua / Wali
                        </label>

                        <input
                            type="text"
                            name="guardian_name"
                            class="form-control"
                            value="{{ old('guardian_name', $student->guardian_name) }}"
                            placeholder="Masukkan nama orang tua atau wali"
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor WhatsApp Wali
                        </label>

                        <input
                            type="tel"
                            name="guardian_phone"
                            class="form-control"
                            value="{{ old('guardian_phone', $student->guardian_phone) }}"
                            placeholder="Contoh: 628123456789"
                            maxlength="20"
                        >

                        <small class="text-muted">
                            Gunakan kode negara 62 jika nomor Indonesia.
                        </small>
                    </div>

                </div>

                <hr>

                {{-- STATUS SISWA --}}
                <div class="form-check mb-4">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="form-check-input"
                        id="is_active"
                        {{ old('is_active', $student->is_active) ? 'checked' : '' }}
                    >

                    <label for="is_active" class="form-check-label fw-semibold">
                        Siswa Aktif
                    </label>
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ url()->previous() }}"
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

<style>
    .edit-student-photo,
    .edit-photo-placeholder {
        width: 145px;
        height: 185px;
        border-radius: 12px;
        object-fit: cover;
        object-position: center;
        border: 3px solid #e8f4fb;
    }

    .edit-photo-placeholder {
        margin: auto;
        background: #e8f4fb;
        color: #0077b6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 65px;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
        padding: 10px 13px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #0077b6;
        box-shadow: 0 0 0 .2rem rgba(0, 119, 182, .12);
    }
</style>

<script>
    document.getElementById('photo').addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            const preview = document.getElementById('preview-photo');
            const placeholder = document.getElementById('photo-placeholder');

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'inline-block';
            placeholder.style.display = 'none';
        }
    });
</script>
@endsection
