@extends('layouts.app')

@section('title', 'Tambah Personel')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Tambah Personel</h2>
        <p class="text-muted mb-0">Tambahkan data guru, staff, atau operator sekolah.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('teachers.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">NIP/NIK</label>
                    <input
                        type="text"
                        name="nip"
                        class="form-control @error('nip') is-invalid @enderror"
                        value="{{ old('nip') }}"
                        placeholder="Masukkan NIP atau NIK"
                    >
                    @error('nip')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Personel</label>
                    <select
                        name="type"
                        class="form-select @error('type') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Jenis Personel --</option>
                        <option value="guru" {{ old('type') == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="staff" {{ old('type') == 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="operator" {{ old('type') == 'operator' ? 'selected' : '' }}>Operator</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Nomor HP</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}"
                        placeholder="Contoh: 08xxxxxxxxxx"
                    >
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('teachers.index') }}" class="btn btn-light border">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Personel
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
