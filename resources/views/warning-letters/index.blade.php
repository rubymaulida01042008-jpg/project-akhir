
@extends('layouts.app')

@section('title', 'Surat Peringatan')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Surat Peringatan Peserta Didik</h2>
        <p class="text-muted mb-0">
            SMP Negeri 6 Bati-Bati — Sistem Rekomendasi Surat Peringatan
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Aturan SP --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold text-success">SP 1</h5>
                    <h3 class="fw-bold">25–49 Poin</h3>
                    <p class="text-muted mb-0">Peringatan tahap pertama</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold text-warning">SP 2</h5>
                    <h3 class="fw-bold">50–74 Poin</h3>
                    <p class="text-muted mb-0">Peringatan tahap kedua</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold text-danger">SP 3</h5>
                    <h3 class="fw-bold">75+ Poin</h3>
                    <p class="text-muted mb-0">Peringatan tahap ketiga</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Rekomendasi SP --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Rekomendasi Surat Peringatan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Peserta Didik</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>Total Poin</th>
                            <th>Rekomendasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($students as $index => $student)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $student->name }}</td>
                                <td>{{ $student->student_number }}</td>
                                <td>{{ $student->classroom->name ?? '-' }}</td>
                                <td>
                                    <span class="fw-bold">
                                        {{ $student->total_points }} poin
                                    </span>
                                </td>
                                <td>
                                    @if ($student->recommended_sp === 'SP 1')
                                        <span class="badge bg-success">SP 1</span>
                                    @elseif ($student->recommended_sp === 'SP 2')
                                        <span class="badge bg-warning text-dark">SP 2</span>
                                    @elseif ($student->recommended_sp === 'SP 3')
                                        <span class="badge bg-danger">SP 3</span>
                                    @else
                                        <span class="badge bg-secondary">Belum mendapat SP</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($student->recommended_sp === 'Belum mendapat SP')
                                        <span class="text-muted small">Belum memenuhi syarat</span>
                                    @elseif ($student->already_issued)
                                        <span class="badge bg-secondary">Sudah diterbitkan</span>
                                    @else
                                        <form action="{{ route('warning-letters.store') }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menerbitkan {{ $student->recommended_sp }} untuk peserta didik ini?')">
                                            @csrf
                                            <input type="hidden" name="student_id" value="{{ $student->id }}">

                                            <button type="submit" class="btn btn-primary btn-sm">
                                                Terbitkan SP
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data peserta didik.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Riwayat Surat --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Riwayat Surat Peringatan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nomor Surat</th>
                            <th>Peserta Didik</th>
                            <th>Jenis SP</th>
                            <th>Tanggal Terbit</th>
                            <th>Poin Saat Terbit</th>
                            <th>Diterbitkan Oleh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($warningLetters as $index => $letter)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $letter->letter_number }}</td>
                                <td>{{ $letter->student->name ?? '-' }}</td>
                                <td>{{ $letter->letter_type }}</td>
                                <td>{{ $letter->issued_date->format('d-m-Y') }}</td>
                                <td>{{ $letter->points_at_issue }} poin</td>
                                <td>{{ $letter->issuer->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('warning-letters.print', $letter) }}"
                                       target="_blank"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-printer"></i> Cetak Surat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada surat peringatan yang diterbitkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
