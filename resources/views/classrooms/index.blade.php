
@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Kelas</h2>
            <p class="text-muted mb-0">
                Kelola data kelas dan wali kelas peserta didik.
            </p>
        </div>

        <a href="{{ route('classrooms.create') }}"
           class="btn btn-primary rounded-3 px-4">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Kelas
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TABEL DATA KELAS --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 px-4 pt-4">
            <h5 class="fw-bold mb-1">Daftar Kelas</h5>
            <p class="text-muted small mb-0">
                Total {{ $classrooms->count() }} kelas terdaftar.
            </p>
        </div>

        <div class="card-body p-4">

            @if($classrooms->count() > 0)

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3">No.</th>
                                <th>Nama Kelas</th>
                                <th>Tingkat</th>
                                <th>Tahun Ajaran</th>
                                <th>Wali Kelas</th>
                                <th>Jumlah Siswa</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($classrooms as $classroom)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <span class="fw-semibold">
                                            {{ $classroom->name }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $classroom->grade_level }}
                                    </td>

                                    <td>
                                        {{ $classroom->academic_year }}
                                    </td>

                                    <td>
                                        {{ $classroom->homeroomTeacher->name ?? 'Belum ditentukan' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                            {{ $classroom->students_count }} Siswa
                                        </span>
                                    </td>

                                    {{-- TOMBOL AKSI --}}
                                    <td>
                                        <div class="d-flex justify-content-center flex-wrap gap-2">

                                            <a href="{{ route('classrooms.show', $classroom->id) }}"
                                               class="btn btn-sm btn-outline-info rounded-3">
                                                <i class="bi bi-eye me-1"></i>
                                                Detail
                                            </a>

                                            <a href="{{ route('classrooms.edit', $classroom->id) }}"
                                               class="btn btn-sm btn-outline-primary rounded-3">
                                                <i class="bi bi-pencil-square me-1"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('classrooms.destroy', $classroom->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger rounded-3">
                                                    <i class="bi bi-trash me-1"></i>
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-building text-muted"
                           style="font-size: 55px;"></i>
                    </div>

                    <h5 class="fw-bold">Belum Ada Data Kelas</h5>

                    <p class="text-muted">
                        Silakan tambahkan kelas terlebih dahulu.
                    </p>

                    <a href="{{ route('classrooms.create') }}"
                       class="btn btn-primary rounded-3 px-4">
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah Kelas
                    </a>
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
