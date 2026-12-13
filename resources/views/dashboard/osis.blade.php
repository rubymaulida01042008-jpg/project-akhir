
@extends('layouts.app')

@section('title', 'Dashboard OSIS')

@section('content')
<div class="container-fluid py-4">

    {{-- HERO DASHBOARD --}}
    @include('dashboard._hero')

    {{-- SAPAAN --}}
    <div class="mb-4 mt-4">
        <h4 class="fw-bold mb-1">Dashboard OSIS</h4>
        <p class="text-muted mb-0">
            Selamat datang di halaman pengelolaan laporan kedisiplinan siswa.
        </p>
    </div>

    {{-- MENU UTAMA --}}
    <div class="row g-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary-subtle text-primary rounded-4 p-3">
                            <i class="bi bi-clipboard-plus fs-2"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Buat Laporan</h5>
                            <p class="text-muted small mb-0">
                                Laporkan kejadian pelanggaran siswa.
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('osis-reports.create') }}"
                       class="btn btn-primary rounded-3 px-4">
                        Buat Laporan
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-success-subtle text-success rounded-4 p-3">
                            <i class="bi bi-clock-history fs-2"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Riwayat Laporan</h5>
                            <p class="text-muted small mb-0">
                                Pantau laporan yang sudah dikirim.
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('osis-reports.index') }}"
                       class="btn btn-outline-primary rounded-3 px-4">
                        Lihat Riwayat
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- INFORMASI --}}
    <div class="card border-0 shadow-sm rounded-4 mt-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="bg-info-subtle text-info rounded-3 p-3">
                    <i class="bi bi-info-circle fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-2">Informasi</h5>
                    <p class="text-muted mb-0">
                        Setiap laporan yang dikirim oleh OSIS akan ditinjau
                        oleh Admin atau Guru BK sebelum dicatat sebagai
                        pelanggaran resmi.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
