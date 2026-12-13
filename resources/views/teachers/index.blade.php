@extends('layouts.app')

@section('title', 'Data Personel')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Personel Sekolah</h2>
            <p class="text-muted mb-0">Kelola data guru, staff, dan operator sekolah.</p>
        </div>

        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            + Tambah Personel
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-md-4">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Personel</th>
                            <th>NIP/NIK</th>
                            <th>Jenis Personel</th>
                            <th>Nomor HP</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($teachers as $teacher)
                            <tr>
                                <td>{{ $teachers->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $teacher->name }}</td>
                                <td>{{ $teacher->nip ?? '-' }}</td>
                                <td>
                                    @php
                                        $labels = [
                                            'guru' => 'Guru',
                                            'staff' => 'Staff',
                                            'operator' => 'Operator',
                                        ];
                                    @endphp

                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ $labels[$teacher->type] ?? ucfirst($teacher->type) }}
                                    </span>
                                </td>
                                <td>{{ $teacher->phone ?? '-' }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('teachers.edit', $teacher) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('teachers.destroy', $teacher) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data personel ini?')">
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
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data personel.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $teachers->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
