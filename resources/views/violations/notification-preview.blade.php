
@extends('layouts.app')

@section('title', 'Pratinjau Notifikasi Wali')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Pratinjau Notifikasi Wali</h2>
        <p class="text-muted mb-0">
            Periksa informasi penerima sebelum menghubungi wali siswa.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="alert alert-info">
                <strong>Mode pratinjau.</strong>
                Belum ada pesan WhatsApp yang dikirim.
            </div>

            <h5 class="fw-bold mb-3">Informasi Siswa</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <tr>
                        <th width="35%">Nama Siswa</th>
                        <td>{{ $student->name }}</td>
                    </tr>

                    <tr>
                        <th>Kelas</th>
                        <td>{{ $student->classroom->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Nama Wali</th>
                        <td>
                            {{ $student->guardian_name ?: 'Belum diisi' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Nomor WhatsApp Wali</th>
                        <td>
                            {{ $student->guardian_phone ?: 'Belum diisi' }}
                        </td>
                    </tr>
                </table>
            </div>

            <h5 class="fw-bold mt-4 mb-3">Status Kontak Wali</h5>

            @if ($contactComplete)
                <div class="alert alert-success">
                    <strong>Kontak wali lengkap.</strong>
                    Nama dan nomor WhatsApp wali sudah tersedia.
                </div>
            @else
                <div class="alert alert-warning">
                    <strong>Kontak wali belum lengkap.</strong>
                    @if (empty($student->guardian_name) && empty($student->guardian_phone))
                        Nama dan nomor WhatsApp wali belum diisi.
                    @elseif (empty($student->guardian_name))
                        Nama wali belum diisi.
                    @else
                        Nomor WhatsApp wali belum diisi.
                    @endif

                    <div class="mt-2">
                        Silakan lengkapi melalui menu Edit Data Siswa.
                    </div>
                </div>
            @endif

            <h5 class="fw-bold mt-4 mb-3">Pratinjau Pesan</h5>

            <div class="p-3 rounded-3 bg-light border"
                 style="white-space: pre-line;">
                {{ $message }}
            </div>

            <div class="alert alert-secondary mt-3 mb-0">
                Pesan ini hanya pratinjau. Sistem belum mengirim pesan
                WhatsApp kepada wali siswa.
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('violations.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
