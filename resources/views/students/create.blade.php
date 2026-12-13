
@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Tambah Siswa</h2>
        <p class="text-muted">Masukkan informasi siswa baru ke dalam sistem SIKAP.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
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

            <form action="{{ route('students.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="text-center mb-4">
                    <div class="mb-3">
                        <img
                            id="preview-photo"
                            src="https://placehold.co/130x130?text=Foto"
                            alt="Preview Foto Siswa"
                            width="130"
                            height="130"
                            class="rounded-circle"
                            style="object-fit: cover;"
                        >
                    </div>

                    <label for="photo" class="form-label fw-semibold">
                        Foto Siswa
                    </label>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <hr>

                <h5 class="fw-bold mb-3">Informasi Siswa</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">NIS</label>
                        <input
                            type="text"
                            name="student_number"
                            class="form-control"
                            value="{{ old('student_number') }}"
                            placeholder="Masukkan NIS"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama siswa"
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
                                    {{ old('classroom_id') == $classroom->id ? 'selected' : '' }}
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
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                    </div>
                </div>

                <hr>

                <h5 class="fw-bold mb-1">Informasi Orang Tua / Wali</h5>
                <p class="text-muted small mb-3">
                    Data ini digunakan untuk persiapan komunikasi resmi sekolah.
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
                            value="{{ old('guardian_name') }}"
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
                            value="{{ old('guardian_phone') }}"
                            placeholder="Contoh: 628123456789"
                            maxlength="20"
                        >

                        <small class="text-muted">
                            Gunakan kode negara 62. Contoh: 628123456789.
                        </small>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="form-check-input"
                        id="is_active"
                        {{ old('is_active', '1') ? 'checked' : '' }}
                    >

                    <label for="is_active" class="form-check-label">
                        Siswa Aktif
                    </label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('students.index') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Data Siswa
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('photo').addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            document.getElementById('preview-photo').src =
                URL.createObjectURL(file);
        }
    });
</script>
@endsection
