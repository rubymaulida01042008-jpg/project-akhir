
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SIKAP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/sikap.css') }}?v=12346" rel="stylesheet">
</head>

<body class="app-body">

<header class="app-header">
    <div class="container d-flex align-items-center gap-3 py-2">
        <span class="brand">SIKAP</span>

        <span class="brand-sub d-none d-md-inline">
            Sistem Informasi Kedisiplinan dan Administrasi Peserta Didik
        </span>
    </div>
</header>

<main class="app-main login-wrap">
    <div class="container">
        <div class="login-grid">

            <!-- FORM LOGIN -->
            <section class="login-form-panel">
                <div class="login-form-inner">

                    <h2 class="text-white fw-bold mb-2">
                        Selamat Datang!
                    </h2>

                    <p class="text-white mb-4">
                        Silakan masuk ke akun SIKAP Anda.
                    </p>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('login.attempt') }}" method="POST" novalidate>
                        @csrf

                        <label for="email" class="visually-hidden">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="login-input"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            autofocus
                        >

                        @error('email')
                            <div class="login-error">
                                {{ $message }}
                            </div>
                        @enderror

                        <label for="password" class="visually-hidden">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="login-input"
                            placeholder="Password"
                        >

                        @error('password')
                            <div class="login-error">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-check login-remember">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="remember"
                                id="remember"
                            >

                            <label class="form-check-label" for="remember">
                                Ingat saya
                            </label>
                        </div>

                        <button type="submit" class="btn-pill btn-login">
                            Login
                        </button>

                    </form>
                </div>
            </section>

        </div>
    </div>
</main>

<footer class="app-footer">
    SIKAP &copy; {{ date('Y') }} - Sistem Informasi Kedisiplinan dan Administrasi Peserta Didik
</footer>

</body>
</html>
