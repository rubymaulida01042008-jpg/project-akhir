@extends('layouts.app')

@section('title', 'Dashboard Staf Sekolah')

@section('content')
    @include('dashboard._hero')

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            @include('dashboard._stat', [
                'label' => 'Peserta Didik Aktif',
                'value' => $totalStudents
            ])
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="section-title">Cari Peserta Didik</h2>

            <form action="{{ route('staff.dashboard') }}" method="GET" class="row g-2">
                <div class="col-12 col-md">
                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        class="form-control"
                        placeholder="Ketik nama atau NIS peserta didik"
                    >
                </div>

                <div class="col-12 col-md-auto">
                    <button type="submit" class="btn btn-primary w-100">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($q === '')
        <p class="text-muted">Masukkan nama atau NIS untuk mulai mencari.</p>

    @elseif ($students->isEmpty())
        <div class="alert alert-warning">
            Tidak ada peserta didik yang cocok dengan "{{ $q }}".
        </div>

    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td>{{ $student->student_number }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->classroom->name ?? '-' }}</td>
                                <td>
                                    {{ $student->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}
                                </td>
                                <td>
                                    @if ($student->is_active)
                                        <span class="badge text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge text-bg-secondary">Tidak aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
