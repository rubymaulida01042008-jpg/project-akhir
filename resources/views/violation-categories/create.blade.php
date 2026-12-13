
@extends('layouts.app')

@section('title', 'Tambah Jenis Pelanggaran')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Tambah Jenis Pelanggaran</h2>
        <p class="text-muted">Masukkan informasi jenis pelanggaran siswa.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('violation-categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Pelanggaran</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Terlambat datang ke sekolah"
                           required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tingkat Pelanggaran</label>
                    <select name="severity" class="form-select" required>
                        <option value="">-- Pilih Tingkat --</option>
                        <option value="ringan" @selected(old('severity') == 'ringan')>Ringan</option>
                        <option value="sedang" @selected(old('severity') == 'sedang')>Sedang</option>
                        <option value="berat" @selected(old('severity') == 'berat')>Berat</option>
                    </select>
                    @error('severity')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Bobot Poin</label>
                    <input type="number"
                           name="points"
                           class="form-control"
                           value="{{ old('points') }}"
                           min="1"
                           max="65535"
                           placeholder="Contoh: 5"
                           required>
                    @error('points')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3"
                              placeholder="Keterangan tambahan (opsional)">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('violation-categories.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
