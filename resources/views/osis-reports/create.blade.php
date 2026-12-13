
@extends('layouts.app')

@section('title', 'Kirim Laporan')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Kirim Laporan Pelanggaran</h2>
        <p class="text-muted mb-0">
            Laporkan kejadian yang ditemukan di lingkungan sekolah.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('osis-reports.store') }}" method="POST">
                @csrf

                {{-- SISWA --}}
                <div class="mb-4">
                    <label for="student_id" class="form-label fw-semibold">
                        Siswa yang Dilaporkan
                    </label>

                    <select name="student_id" id="student_id"
                            class="form-select @error('student_id') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Siswa --</option>

                        @foreach($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }}
                                — {{ $student->classroom->name ?? 'Tanpa Kelas' }}
                                (NIS: {{ $student->student_number }})
                            </option>
                        @endforeach
                    </select>

                    @error('student_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- KATEGORI --}}
                <div class="mb-4">
                    <label for="violation_category_id" class="form-label fw-semibold">
                        Kategori Kejadian (Opsional)
                    </label>

                    <select name="violation_category_id" id="violation_category_id"
                            class="form-select @error('violation_category_id') is-invalid @enderror">
                        <option value="">-- Belum Menentukan Kategori --</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('violation_category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('violation_category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Guru BK akan memeriksa dan menentukan kategori akhir.
                    </small>
                </div>

                {{-- TANGGAL --}}
                <div class="mb-4">
                    <label for="incident_date" class="form-label fw-semibold">
                        Tanggal Kejadian
                    </label>

                    <input type="date"
                           name="incident_date"
                           id="incident_date"
                           max="{{ date('Y-m-d') }}"
                           value="{{ old('incident_date', date('Y-m-d')) }}"
                           class="form-control @error('incident_date') is-invalid @enderror"
                           required>

                    @error('incident_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- DESKRIPSI --}}
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">
                        Keterangan Kejadian
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="5"
                              maxlength="2000"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Tuliskan informasi kejadian secara faktual, jelas, dan tidak berdasarkan dugaan..."
                              required>{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-info rounded-3">
                    <i class="bi bi-info-circle me-1"></i>
                    Laporan akan dikirim kepada Guru BK untuk diperiksa.
                    Pengiriman laporan belum berarti siswa dinyatakan melakukan pelanggaran.
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex flex-wrap gap-2 justify-content-end">
                    <a href="{{ route('osis-reports.index') }}"
                       class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i>
                        Kirim Laporan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
