
@extends('layouts.app')

@section('title', 'Monitoring Kedisiplinan')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Monitoring Kedisiplinan</h2>
        <p class="text-muted mb-0">
            Pantau akumulasi poin pelanggaran seluruh peserta didik.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body border-bottom">
            <h5 class="fw-bold mb-1">Rekapitulasi Poin Peserta Didik</h5>
            <small class="text-muted">
                Data diurutkan berdasarkan nama peserta didik.
            </small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Peserta Didik</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Total Poin</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)
                        @php
                            $totalPoints = $student->violations_sum_points ?? 0;
                        @endphp

                        <tr>
                            <td>{{ $students->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">
                                {{ $student->name }}
                            </td>

                            <td>
                                {{ $student->student_number ?? '-' }}
                            </td>

                            <td>
                                {{ $student->classroom->name ?? '-' }}
                            </td>

                            <td>
                                <span class="badge text-bg-danger">
                                    {{ $totalPoints }} poin
                                </span>
                            </td>

                            <td>
                                @if ($totalPoints == 0)
                                    <span class="badge text-bg-success">
                                        Tidak Ada Catatan
                                    </span>
                                @else
                                    <span class="badge text-bg-warning">
                                        Memiliki Catatan Pelanggaran
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data peserta didik.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body">
            {{ $students->links() }}
        </div>
    </div>

</div>
@endsection
