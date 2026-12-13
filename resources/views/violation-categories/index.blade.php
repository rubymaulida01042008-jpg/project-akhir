
@extends('layouts.app')

@section('title', 'Jenis Pelanggaran')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Jenis Pelanggaran</h2>
            <p class="text-muted mb-0">
                Kelola kategori dan bobot poin pelanggaran siswa.
            </p>
        </div>

        <a href="{{ route('violation-categories.create') }}"
           class="btn btn-primary">
            + Tambah Jenis
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Nama Pelanggaran</th>
                            <th>Tingkat</th>
                            <th>Poin</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $category->name }}</strong>
                                    <div class="small text-muted">
                                        {{ $category->description ?: 'Tidak ada deskripsi' }}
                                    </div>
                                </td>

                                <td>
                                    {{ ucfirst($category->severity) }}
                                </td>

                                <td>
                                    {{ $category->points }}
                                </td>

                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('violation-categories.edit', $category) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('violation-categories.destroy', $category) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus jenis pelanggaran ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada jenis pelanggaran.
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
