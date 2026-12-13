
@extends('layouts.app')

@section('title', 'Laporan SIKAP')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Laporan SIKAP</h2>
            <p class="text-muted mb-0">
                Ringkasan data peserta didik dan kedisiplinan sekolah.
            </p>
        </div>

        {{-- TOMBOL EXPORT --}}
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reports.export.excel') }}"
               class="btn btn-success rounded-3 px-3">
                <i class="bi bi-file-earmark-excel me-1"></i>
                Export Excel
            </a>

            <a href="{{ route('reports.export.pdf') }}"
               class="btn btn-danger rounded-3 px-3">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Export PDF
            </a>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Peserta Didik</p>
                    <h3 class="fw-bold">{{ $totalStudents }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pelanggaran</p>
                    <h3 class="fw-bold">{{ $totalViolations }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Pelanggaran Ringan</p>
                    <h3 class="fw-bold">{{ $lightViolations }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Pelanggaran Sedang</p>
                    <h3 class="fw-bold">{{ $mediumViolations }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Pelanggaran Berat</p>
                    <h3 class="fw-bold">{{ $heavyViolations }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL RIWAYAT PELANGGARAN --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Riwayat Pelanggaran</h5>
                <span class="badge bg-light text-dark">
                    {{ $violations->total() }} Data
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Kategori</th>
                            <th>Tingkat</th>
                            <th>Poin</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($violations as $violation)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($violations->currentPage() - 1) * $violations->perPage() }}
                                </td>

                                <td>
                                    {{ $violation->incident_date?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $violation->student?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $violation->student?->classroom?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $violation->category?->name ?? '-' }}
                                </td>

                                <td>
                                    @php
                                        $severity = $violation->category?->severity;
                                        $badgeClass = match ($severity) {
                                            'ringan' => 'bg-success',
                                            'sedang' => 'bg-warning text-dark',
                                            'berat' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp

                                    <span class="badge {{ $badgeClass }}">
                                        {{ ucfirst($severity ?? '-') }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $violation->points }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data pelanggaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $violations->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
