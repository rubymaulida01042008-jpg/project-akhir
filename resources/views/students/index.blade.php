
@extends('layouts.app')

@section('title', 'Data Peserta Didik')

@section('content')

<style>
    .class-card {
        border: none;
        border-radius: 20px;
        transition: all 0.25s ease;
        cursor: pointer;
        overflow: hidden;
    }

    .class-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 28px rgba(0, 119, 182, 0.15) !important;
    }

    .class-card:active {
        transform: scale(0.98);
    }

    .class-card-link {
        text-decoration: none;
        color: inherit;
    }

    .class-card-link:hover {
        color: inherit;
    }
</style>

<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Peserta Didik</h2>
            <p class="text-muted mb-0">
                Informasi peserta didik berdasarkan kelas.
            </p>
        </div>

        {{-- Tombol pengelolaan hanya untuk Admin dan Staf --}}
        @if (in_array(auth()->user()->role, ['admin', 'staff']))
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('classrooms.create') }}"
                   class="btn btn-outline-primary rounded-pill px-4">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Kelas
                </a>

                <a href="{{ route('students.create') }}"
                   class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-person-plus me-1"></i>
                    Tambah Siswa
                </a>
            </div>
        @endif
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success rounded-3">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger rounded-3">
            {{ session('error') }}
        </div>
    @endif

    {{-- Kartu Kelas --}}
    <div class="row g-4">

        @forelse ($classrooms as $classroom)
            <div class="col-12 col-md-6 col-xl-4">

                <a href="{{ route('classrooms.show', $classroom->id) }}"
                   class="class-card-link">

                    <div class="card class-card shadow-sm h-100">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge rounded-pill px-3 py-2 mb-2"
                                          style="background:#E0F2FE;color:#0369A1;">
                                        KELAS {{ $classroom->grade_level }}
                                    </span>

                                    <h4 class="fw-bold mb-1">
                                        {{ $classroom->name }}
                                    </h4>

                                    <small class="text-muted">
                                        Tahun Ajaran {{ $classroom->academic_year }}
                                    </small>
                                </div>

                                <div class="rounded-3 d-flex align-items-center justify-content-center"
                                     style="width:48px;height:48px;background:#E0F2FE;color:#0284C7;">
                                    <i class="bi bi-people-fill fs-4"></i>
                                </div>
                            </div>

                            <hr>

                            <div class="rounded-3 p-3 mb-3"
                                 style="background:#F0F9FF;">
                                <small class="text-muted">
                                    Total Peserta Didik Aktif
                                </small>

                                <div class="d-flex align-items-center gap-2">
                                    <h2 class="fw-bold mb-0" style="color:#0369A1;">
                                        {{ $classroom->total_students }}
                                    </h2>
                                    <span class="text-muted">Siswa</span>
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="rounded-3 p-3 h-100"
                                         style="background:#EFF6FF;">
                                        <small class="text-muted d-block mb-1">
                                            <i class="bi bi-gender-male"></i>
                                            Laki-laki
                                        </small>

                                        <h4 class="fw-bold mb-0 text-primary">
                                            {{ $classroom->male_students }}
                                        </h4>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="rounded-3 p-3 h-100"
                                         style="background:#FDF2F8;">
                                        <small class="text-muted d-block mb-1">
                                            <i class="bi bi-gender-female"></i>
                                            Perempuan
                                        </small>

                                        <h4 class="fw-bold mb-0" style="color:#DB2777;">
                                            {{ $classroom->female_students }}
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2 pt-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width:40px;height:40px;background:#F1F5F9;color:#475569;">
                                    <i class="bi bi-person-badge fs-5"></i>
                                </div>

                                <div>
                                    <small class="text-muted d-block">Wali Kelas</small>
                                    <span class="fw-semibold">
                                        {{ $classroom->homeroomTeacher->name ?? 'Belum ditentukan' }}
                                    </span>
                                </div>
                            </div>

                            <div class="text-primary fw-semibold mt-4 pt-3 border-top">
                                Lihat Daftar Siswa
                                <i class="bi bi-arrow-right float-end"></i>
                            </div>

                        </div>
                    </div>
                </a>
            </div>

        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-building fs-1 text-muted"></i>

                        <h5 class="fw-bold mt-3">Belum Ada Data Kelas</h5>

                        <p class="text-muted">
                            Belum tersedia data kelas untuk ditampilkan.
                        </p>

                        @if (in_array(auth()->user()->role, ['admin', 'staff']))
                            <a href="{{ route('classrooms.create') }}"
                               class="btn btn-primary rounded-pill px-4">
                                + Tambah Kelas
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforelse

    </div>
</div>
@endsection
