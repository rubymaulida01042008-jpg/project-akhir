
@extends('layouts.app')

@section('title', 'Detail Kelas')

@section('content')
<div class="container-fluid">

    {{-- HEADER KELAS --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <a href="{{ route('students.index') }}"
               class="text-decoration-none text-muted mb-2 d-inline-block">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Peserta Didik
            </a>

            <h2 class="fw-bold mb-1">{{ $classroom->name }}</h2>
            <p class="text-muted mb-0">
                Kelas {{ $classroom->grade_level }}
                · Tahun Ajaran {{ $classroom->academic_year }}
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Tambah Siswa
            </a>
        @endif
    </div>

    {{-- INFORMASI KELAS --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">Wali Kelas</div>
                    <div class="fw-semibold">
                        {{ $classroom->homeroomTeacher->name ?? 'Belum ditentukan' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Jumlah Seluruh Siswa</div>
                    <div class="fw-semibold">
                        {{ $classroom->students()->count() }} Siswa
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Tahun Ajaran</div>
                    <div class="fw-semibold">{{ $classroom->academic_year }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- DAFTAR SISWA --}}
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Daftar Peserta Didik</h5>
        <p class="text-muted small mb-0">
            Klik kartu siswa untuk melihat foto dan biodata lengkap.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($students->count() > 0)
        <div class="row g-3">
            @foreach($students as $student)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                    {{-- KARTU SISWA --}}
                    <button
                        type="button"
                        class="card border-0 shadow-sm rounded-4 h-100 student-card w-100 text-start"
                        data-bs-toggle="modal"
                        data-bs-target="#studentModal{{ $student->id }}"
                    >
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">

                                @if($student->photo)
                                    <img
                                        src="{{ asset('storage/' . $student->photo) }}"
                                        alt="Foto {{ $student->name }}"
                                        class="student-photo"
                                    >
                                @else
                                    <div class="student-photo photo-placeholder">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                @endif

                                <div class="flex-grow-1 overflow-hidden">
                                    <h6 class="fw-bold mb-1 text-truncate">
                                        {{ $student->name }}
                                    </h6>

                                    <div class="text-muted small mb-1">
                                        NIS: {{ $student->student_number }}
                                    </div>

                                    <div class="small text-muted mb-2">
                                        {{ $student->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}
                                    </div>

                                    @if($student->is_active)
                                        <span class="badge bg-success-subtle text-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </button>

                    {{-- MODAL BIODATA SISWA --}}
                    <div
                        class="modal fade"
                        id="studentModal{{ $student->id }}"
                        tabindex="-1"
                        aria-labelledby="studentModalLabel{{ $student->id }}"
                        aria-hidden="true"
                    >
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 rounded-4 shadow">

                                <div class="modal-header border-0 px-4 pt-4">
                                    <div>
                                        <h5 class="modal-title fw-bold"
                                            id="studentModalLabel{{ $student->id }}">
                                            Biodata Peserta Didik
                                        </h5>
                                        <p class="text-muted small mb-0">
                                            Informasi lengkap siswa
                                        </p>
                                    </div>

                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"
                                            aria-label="Tutup">
                                    </button>
                                </div>

                                <div class="modal-body px-4 pb-4">
                                    <div class="row g-4">

                                        {{-- FOTO SISWA --}}
                                        <div class="col-md-4 text-center">
                                            @if($student->photo)
                                                <img
                                                    src="{{ asset('storage/' . $student->photo) }}"
                                                    alt="Foto {{ $student->name }}"
                                                    class="student-detail-photo"
                                                >
                                            @else
                                                <div class="student-detail-placeholder">
                                                    <i class="bi bi-person-fill"></i>
                                                </div>
                                            @endif

                                            <h6 class="fw-bold mt-3 mb-1">
                                                {{ $student->name }}
                                            </h6>

                                            <span class="badge {{ $student->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                                {{ $student->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                            </span>
                                        </div>

                                        {{-- BIODATA SISWA --}}
                                        <div class="col-md-8">
                                            <h6 class="fw-bold mb-3">
                                                <i class="bi bi-person-vcard me-2 text-primary"></i>
                                                Identitas Siswa
                                            </h6>

                                            <div class="biodata-item">
                                                <span>NIS</span>
                                                <strong>{{ $student->student_number ?: '-' }}</strong>
                                            </div>

                                            <div class="biodata-item">
                                                <span>Nama Lengkap</span>
                                                <strong>{{ $student->name }}</strong>
                                            </div>

                                            <div class="biodata-item">
                                                <span>Kelas</span>
                                                <strong>{{ $classroom->name }}</strong>
                                            </div>

                                            <div class="biodata-item">
                                                <span>Jenis Kelamin</span>
                                                <strong>
                                                    {{ $student->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}
                                                </strong>
                                            </div>

                                            <hr class="my-3">

                                            <h6 class="fw-bold mb-3">
                                                <i class="bi bi-people me-2 text-primary"></i>
                                                Data Orang Tua / Wali
                                            </h6>

                                            <div class="biodata-item">
                                                <span>Nama Orang Tua / Wali</span>
                                                <strong>{{ $student->guardian_name ?: '-' }}</strong>
                                            </div>

                                            <div class="biodata-item">
                                                <span>Nomor WhatsApp Wali</span>
                                                <strong>{{ $student->guardian_phone ?: '-' }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- TOMBOL AKSI --}}
                                <div class="modal-footer border-0 px-4 pb-4">

                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('students.edit', $student->id) }}"
                                           class="btn btn-primary rounded-3 px-4">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Edit Biodata
                                        </a>

                                        <form action="{{ route('students.destroy', $student->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger rounded-3 px-4">
                                                <i class="bi bi-trash me-1"></i>
                                                Hapus Siswa
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button"
                                            class="btn btn-light rounded-3 px-4"
                                            data-bs-dismiss="modal">
                                        Tutup
                                    </button>

                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $students->links() }}
        </div>

    @else
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-people text-muted" style="font-size: 45px;"></i>
                <h5 class="fw-bold mt-3">Belum Ada Siswa</h5>
                <p class="text-muted">
                    Belum ada peserta didik yang terdaftar di kelas ini.
                </p>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('students.create') }}" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> Tambah Siswa
                    </a>
                @endif
            </div>
        </div>
    @endif

</div>

<style>
    .student-card {
        cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease;
        background: #fff;
    }

    .student-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, .10) !important;
    }

    .student-photo {
        width: 65px;
        height: 65px;
        min-width: 65px;
        border-radius: 12px;
        object-fit: cover;
    }

    .photo-placeholder {
        background: #e8f4fb;
        color: #0077b6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
    }

    .student-detail-photo {
        width: 145px;
        height: 185px;
        object-fit: cover;
        object-position: center;
        border-radius: 12px;
        border: 3px solid #e8f4fb;
    }

    .student-detail-placeholder {
        width: 145px;
        height: 185px;
        margin: auto;
        border-radius: 12px;
        background: #e8f4fb;
        color: #0077b6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 65px;
    }

    .biodata-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 10px 0;
        border-bottom: 1px solid #edf0f2;
        font-size: 14px;
    }

    .biodata-item span {
        color: #6c757d;
    }

    .biodata-item strong {
        text-align: right;
        overflow-wrap: anywhere;
    }
</style>
@endsection
