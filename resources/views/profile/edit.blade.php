@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Profil</h2>
        <p class="text-muted">Kelola informasi dan foto profil akun kamu.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="text-center mb-4">
                    @if ($user->profile_photo)
                        <img
                            src="{{ asset('storage/' . $user->profile_photo) }}"
                            alt="Foto Profil"
                            class="rounded-circle mb-3"
                            width="130"
                            height="130"
                            style="object-fit: cover;"
                        >
                    @else
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 130px; height: 130px;">
                            <span class="text-muted">Belum ada foto</span>
                        </div>
                    @endif

                    <div>
                        <label for="profile_photo" class="form-label fw-semibold">
                            Foto Profil
                        </label>
                        <input
                            type="file"
                            name="profile_photo"
                            id="profile_photo"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <small class="text-muted">
                            Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                        </small>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold">
                        Email
                    </label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                </div>

                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('dashboard') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
