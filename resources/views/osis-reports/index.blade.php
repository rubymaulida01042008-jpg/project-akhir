
@extends('layouts.app')

@section('title', 'Riwayat Laporan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Riwayat Laporan</h2>
            <p class="text-muted mb-0">
                Pantau perkembangan laporan yang telah kamu kirim.
            </p>
        </div>

        <a href="{{ route('osis-reports.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Kirim Laporan
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- DAFTAR LAPORAN --}}
    @if($reports->count() > 0)

        <div class="row g-3">
            @foreach($reports as $report)
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 report-card">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                                <div>
                                    <h5 class="fw-bold mb-1">
                                        {{ $report->student->name ?? 'Siswa tidak ditemukan' }}
                                    </h5>

                                    <p class="text-muted mb-2">
                                        <i class="bi bi-people me-1"></i>
                                        {{ $report->student->classroom->name ?? 'Tanpa kelas' }}
                                        · NIS:
                                        {{ $report->student->student_number ?? '-' }}
                                    </p>

                                    <div class="small text-muted">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        Tanggal kejadian:
                                        {{ $report->incident_date->format('d/m/Y') }}
                                    </div>
                                </div>

                                {{-- STATUS --}}
                                <div>
                                    @if($report->status === 'pending')
                                        <span class="badge bg-warning-subtle text-warning px-3 py-2">
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif($report->status === 'accepted')
                                        <span class="badge bg-success-subtle text-success px-3 py-2">
                                            Diterima
                                        </span>
                                    @elseif($report->status === 'rejected')
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                                            {{ ucfirst($report->status) }}
                                        </span>
                                    @endif
                                </div>

                            </div>

                            <hr>

                            <div class="mb-3">
                                <div class="small text-muted mb-1">
                                    Kategori Kejadian
                                </div>
                                <div class="fw-semibold">
                                    {{ $report->category->name ?? 'Belum ditentukan' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="small text-muted mb-1">
                                    Keterangan Kejadian
                                </div>
                                <p class="mb-0" style="white-space: pre-line;">
                                    {{ $report->description }}
                                </p>
                            </div>

                            @if($report->status !== 'pending')
                                <div class="alert alert-light border mb-0 mt-3">
                                    <div class="fw-semibold mb-1">
                                        Hasil Verifikasi
                                    </div>

                                    <div class="small text-muted mb-2">
                                        Diverifikasi oleh:
                                        {{ $report->verifier->name ?? 'Petugas' }}

                                        @if($report->verified_at)
                                            · {{ $report->verified_at->format('d/m/Y H:i') }}
                                        @endif
                                    </div>

                                    <div>
                                        {{ $report->verification_note ?: 'Tidak ada catatan verifikasi.' }}
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        <div class="mt-4">
            {{ $reports->links() }}
        </div>

    @else

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-clipboard2-x text-muted" style="font-size: 50px;"></i>

                <h5 class="fw-bold mt-3">Belum Ada Laporan</h5>

                <p class="text-muted">
                    Kamu belum mengirim laporan apa pun.
                </p>

                <a href="{{ route('osis-reports.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Buat Laporan Pertama
                </a>
            </div>
        </div>

    @endif

</div>

<style>
    .report-card {
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .report-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, .08) !important;
    }
</style>
@endsection
