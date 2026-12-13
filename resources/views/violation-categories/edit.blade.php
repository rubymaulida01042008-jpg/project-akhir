
@extends('layouts.app')

@section('title', 'Edit Jenis Pelanggaran')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Jenis Pelanggaran</h2>
        <p class="text-muted">Perbarui informasi jenis pelanggaran siswa.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('violation-categories.update', $violationCategory) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Pelanggaran</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $violationCategory->name) }}"
                           required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tingkat Pelanggaran</label>
                    <select name="severity" class="form-select" required>
                        <option value="ringan" @selected(old('severity', $violationCategory->severity) == 'ringan')>Ringan</option>
                        <option value="sedang" @selected(old('severity', $violationCategory->severity) == 'sedang')>Sedang</option>
                        <option value="berat" @selected(old('severity', $violationCategory->severity) == 'berat')>Berat</option>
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
                           value="{{ old('points', $violationCategory->points) }}"
                           min="1"
                           max="65535"
                           required>
                    @error('points')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description', $violationCategory->description) }}</textarea>
                    @error('description')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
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
