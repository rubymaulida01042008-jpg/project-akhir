
@php
    $user = auth()->user();
    $profilePhotoUrl = $user->profile_photo
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_photo)
        : null;
@endphp

<div class="hero">
    <div class="hero-side">
        <div class="hero-icon">
            @if ($profilePhotoUrl)
                <img
                    src="{{ $profilePhotoUrl }}"
                    alt="Foto Profil {{ $user->name }}"
                    class="hero-profile-photo"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >
                <div class="hero-profile-fallback" style="display:none;">
                    <i class="bi bi-person-fill"></i>
                </div>
            @else
                <div class="hero-profile-fallback">
                    <i class="bi bi-person-fill"></i>
                </div>
            @endif
        </div>
    </div>

    <div class="hero-body">
        <div>
            <div class="hero-greeting">Selamat Datang,</div>

            <div class="hero-name">{{ $user->name }}</div>

            <ul class="hero-info">
                <li>{{ $user->role_label }}</li>
                <li>{{ $user->email }}</li>
            </ul>

            <div class="hero-actions">
                <button type="button" class="btn-pill btn-pill-primary"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#mainMenu">
                    Buka Menu
                </button>

                <a href="{{ route('profile.edit') }}"
                   class="btn-pill btn-pill-primary">
                    Edit Profil
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-pill btn-pill-primary">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .hero-profile-photo,
    .hero-profile-fallback {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        object-position: center;
    }

    .hero-profile-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f4fb;
        color: #0077b6;
        font-size: 45px;
    }

    .hero-icon {
        overflow: hidden;
        border-radius: 50%;
    }
</style>
