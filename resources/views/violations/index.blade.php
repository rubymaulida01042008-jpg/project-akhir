
@extends('layouts.app')

@section('title', 'Data Pelanggaran')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Pelanggaran</h2>
            <p class="text-muted mb-0">
                Catatan pelanggaran dan poin kedisiplinan peserta didik.
            </p>
        </div>

        <a href="{{ route('violations.create') }}" class="btn btn-primary">
            + Catat Pelanggaran
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Peserta Didik</th>
                        <th>Kelas</th>
                        <th>Jenis Pelanggaran</th>
                        <th>Tingkat</th>
                        <th>Poin</th>
                        <th>Dicatat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($violations as $violation)
                        <tr>
                            <td>{{ $violations->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $violation->incident_date->format('d-m-Y') }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $violation->student->name }}
                                </div>
                                <small class="text-muted">
                                    NIS: {{ $violation->student->student_number }}
                                </small>
                            </td>

                            <td>
                                {{ $violation->student->classroom->name ?? '-' }}
                            </td>

                            <td>
                                {{ $violation->category->name }}
                            </td>

                            <td>
                                @php
                                    $severity = $violation->category->severity ?? 'ringan';
                                @endphp

                                <span class="badge {{ $severity == 'berat' ? 'text-bg-danger' : ($severity == 'sedang' ? 'text-bg-warning' : 'text-bg-success') }}">
                                    {{ ucfirst($severity) }}
                                </span>
                            </td>

                            <td>
                                <span class="badge text-bg-danger">
                                    {{ $violation->points }} poin
                                </span>
                            </td>

                            <td>
                                {{ $violation->recorder->name ?? '-' }}
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route('violations.notification-preview', $violation) }}"
                                       class="btn btn-sm btn-info">
                                        Pratinjau
                                    </a>

                                    <a href="{{ route('violations.edit', $violation) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('violations.destroy', $violation) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus catatan pelanggaran ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                Belum ada catatan pelanggaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body">
            {{ $violations->links() }}
        </div>
    </div>

</div>
@endsection
