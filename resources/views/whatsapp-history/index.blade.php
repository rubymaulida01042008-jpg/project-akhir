@extends('layouts.app')

@section('title', 'Riwayat WhatsApp')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Riwayat WhatsApp</h2>
            <p class="text-muted mb-0">
                Catatan pengiriman pesan melalui WhatsApp Cloud API.
            </p>
        </div>

        <a href="{{ route('whatsapp-test.index') }}"
           class="btn btn-success">
            <i class="bi bi-whatsapp me-1"></i>
            Tes WhatsApp
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">No.</th>
                            <th>Penerima</th>
                            <th>Jenis Pesan</th>
                            <th>Pengirim</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td class="px-3">
                                    {{ $logs->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $log->student?->name ?? $log->recipient_phone }}
                                    @if ($log->student)
                                        <br>
                                        <small class="text-muted">
                                            {{ $log->recipient_phone }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $log->message_type)) }}
                                </td>

                                <td>
                                    {{ $log->sender?->name ?? '-' }}
                                </td>

                                <td>
                                    @if ($log->status === 'sent')
                                        <span class="badge bg-success">Berhasil</span>
                                    @else
                                        <span class="badge bg-danger">Gagal</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $log->sent_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Belum ada riwayat pengiriman WhatsApp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        @if ($logs->hasPages())
            <div class="card-footer bg-white">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection