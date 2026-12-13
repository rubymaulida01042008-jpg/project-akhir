
@extends('layouts.app')

@section('title', 'Tes WhatsApp')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Tes Integrasi WhatsApp</h2>
        <p class="text-muted mb-0">
            Uji koneksi WhatsApp menggunakan nomor penerima tes.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('whatsapp-test.send') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">
                        Nomor WhatsApp Penerima
                    </label>

                    <input
                        type="tel"
                        name="phone"
                        id="phone"
                        class="form-control"
                        placeholder="Contoh: 628123456789"
                        value="{{ old('phone') }}"
                        required
                    >

                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <small class="text-muted">
                        Masukkan nomor WhatsApp penerima pesan.
                    </small>
                </div>

                {{-- TAMBAHAN KOLOM PESAN --}}
                <div class="mb-3">
                    <label for="message" class="form-label fw-semibold">
                        Isi Pesan WhatsApp
                    </label>

                    <textarea
                        name="message"
                        id="message"
                        class="form-control"
                        rows="7"
                        maxlength="5000"
                        placeholder="Ketik pesan yang ingin dikirim kepada orang tua/wali siswa..."
                        required
                    >{{ old('message') }}</textarea>

                    @error('message')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <small class="text-muted">
                        Guru BK dapat menulis pesan sendiri, termasuk pesan berbentuk surat peringatan.
                    </small>
                </div>

                <div class="alert alert-info">
                    Pesan akan dikirim sesuai dengan isi yang ditulis
                    oleh Guru BK melalui WhatsApp Fonnte.
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-whatsapp me-1"></i>
                    Kirim Pesan WhatsApp
                </button>
            </form>

        </div>
    </div>

</div>
@endsection
