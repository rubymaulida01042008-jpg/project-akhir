
@extends('layouts.app')

@section('title', 'Apresiasi Peserta Didik')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Apresiasi Peserta Didik</h2>
        <p class="text-muted mb-0">
            Daftar peserta didik aktif yang belum memiliki catatan pelanggaran.
        </p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success-subtle text-success p-3">
                    <i class="bi bi-award fs-2"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $students->count() }}</h3>
                    <span class="text-muted">Peserta Didik Tanpa Catatan Pelanggaran</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body border-bottom">
            <h5 class="fw-bold mb-0">Daftar Peserta Didik</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Peserta Didik</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $student->name }}</td>
                            <td>{{ $student->student_number ?? '-' }}</td>
                            <td>{{ $student->classroom->name ?? '-' }}</td>
                            <td>
                                <span class="badge text-bg-success">
                                    <i class="bi bi-award"></i>
                                    Layak Diapresiasi
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada peserta didik dalam daftar apresiasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
