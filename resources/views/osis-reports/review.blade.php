
@extends('layouts.app')

@section('title', 'Verifikasi Laporan OSIS')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Verifikasi Laporan OSIS</h2>
        <p class="text-muted mb-0">
            Periksa laporan kejadian yang dikirim oleh pengurus OSIS.
        </p>
    </div>

    {{-- PESAN --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Verifikasi gagal:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DAFTAR LAPORAN --}}
    @forelse($reports as $report)

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                {{-- IDENTITAS LAPORAN --}}
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">

                    <div>
                        <h5 class="fw-bold mb-1">
                            {{ $report->student->name ?? 'Siswa tidak ditemukan' }}
                        </h5>

                        <div class="text-muted small">
                            {{ $report->student->classroom->name ?? 'Tanpa kelas' }}
                            · NIS: {{ $report->student->student_number ?? '-' }}
                        </div>

                        <div class="text-muted small mt-1">
                            Dilaporkan oleh:
                            {{ $report->reporter->name ?? 'Pengguna OSIS' }}
                        </div>
                    </div>

                    @if($report->status === 'pending')
                        <span class="badge bg-warning-subtle text-warning px-3 py-2">
                            Menunggu Verifikasi
                        </span>
                    @elseif($report->status === 'accepted')
                        <span class="badge bg-success-subtle text-success px-3 py-2">
                            Diterima
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger px-3 py-2">
                            Ditolak
                        </span>
                    @endif

                </div>

                <hr>

                {{-- INFORMASI KEJADIAN --}}
                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="small text-muted mb-1">Tanggal Kejadian</div>
                        <div class="fw-semibold">
                            {{ $report->incident_date->format('d/m/Y') }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="small text-muted mb-1">Kategori dari OSIS</div>
                        <div class="fw-semibold">
                            {{ $report->category->name ?? 'Belum ditentukan' }}
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="small text-muted mb-1">Keterangan Kejadian</div>
                        <div style="white-space: pre-line;">{{ $report->description }}</div>
                    </div>

                </div>

                {{-- FORM VERIFIKASI --}}
                @if($report->status === 'pending')

                    <hr>

                    <form action="{{ route('osis-reports.verify', $report) }}"
                          method="POST"
                          class="verification-form">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Hasil Verifikasi
                            </label>

                            <select name="status"
                                    class="form-select status-select"
                                    required>
                                <option value="">-- Pilih Hasil --</option>
                                <option value="accepted">Terima Laporan</option>
                                <option value="rejected">Tolak Laporan</option>
                            </select>
                        </div>

                        <div class="mb-3 category-field">
                            <label class="form-label fw-semibold">
                                Kategori Pelanggaran
                            </label>

                            <select name="violation_category_id"
                                    class="form-select category-select">
                                <option value="">-- Pilih Kategori --</option>

                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                        ({{ $category->points }} poin)
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-muted">
                                Kategori wajib dipilih jika laporan diterima.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Catatan Verifikasi
                            </label>

                            <textarea name="verification_note"
                                      rows="3"
                                      maxlength="2000"
                                      class="form-control"
                                      placeholder="Tuliskan hasil pemeriksaan atau alasan penolakan..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Verifikasi
                            </button>
                        </div>

                    </form>

                @else

                    <hr>

                    <div class="alert alert-light border mb-0">
                        <div class="fw-semibold mb-1">Hasil Verifikasi</div>

                        <div class="small text-muted mb-2">
                            Diverifikasi oleh:
                            {{ $report->verifier->name ?? 'Petugas' }}

                            @if($report->verified_at)
                                · {{ $report->verified_at->format('d/m/Y H:i') }}
                            @endif
                        </div>

                        {{ $report->verification_note ?: 'Tidak ada catatan verifikasi.' }}
                    </div>

                @endif

            </div>
        </div>

    @empty

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-clipboard-check text-muted"
                   style="font-size: 50px;"></i>

                <h5 class="fw-bold mt-3">Belum Ada Laporan OSIS</h5>

                <p class="text-muted mb-0">
                    Laporan yang dikirim OSIS akan muncul di halaman ini.
                </p>
            </div>
        </div>

    @endforelse

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $reports->links() }}
    </div>

</div>

<style>
    .verification-form {
        background: #f8fafc;
        padding: 20px;
        border-radius: 14px;
    }
</style>

<script>
document.querySelectorAll('.verification-form').forEach(function(form) {
    const statusSelect = form.querySelector('.status-select');
    const categoryField = form.querySelector('.category-field');
    const categorySelect = form.querySelector('.category-select');

    function updateCategoryField() {
        const accepted = statusSelect.value === 'accepted';

        categoryField.style.display = accepted ? 'block' : 'none';
        categorySelect.required = accepted;

        if (!accepted) {
            categorySelect.value = '';
        }
    }

    statusSelect.addEventListener('change', updateCategoryField);
    updateCategoryField();
});
</script>
@endsection
