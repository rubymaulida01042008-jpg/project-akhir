@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    @include('dashboard._hero')

    @php
        $genderTotal = $maleStudents + $femaleStudents;
        $malePercent = $genderTotal > 0 ? round(($maleStudents / $genderTotal) * 100) : 0;
        $femalePercent = $genderTotal > 0 ? round(($femaleStudents / $genderTotal) * 100) : 0;
    @endphp

    <div class="dashboard-heading mb-4">
        <h2 class="fw-bold mb-1">Ringkasan Sekolah</h2>
        <p class="text-muted mb-0">Pantau informasi dan perkembangan data sekolah.</p>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="row g-4 mb-4">

        <div class="col-6 col-lg-3">
            <div class="circle-stat-card">
                <div class="stat-circle blue-circle">
                    <div class="circle-content">
                        <i class="bi bi-people-fill"></i>
                        <span class="counter" data-target="{{ $totalStudents }}">0</span>
                    </div>
                </div>
                <h6>Peserta Didik Aktif</h6>
                <small>Total siswa aktif</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="circle-stat-card">
                <div class="stat-circle cyan-circle">
                    <div class="circle-content">
                        <i class="bi bi-door-open-fill"></i>
                        <span class="counter" data-target="{{ $totalClassrooms }}">0</span>
                    </div>
                </div>
                <h6>Total Kelas</h6>
                <small>Kelas terdaftar</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="circle-stat-card">
                <div class="stat-circle purple-circle">
                    <div class="circle-content">
                        <i class="bi bi-person-workspace"></i>
                        <span class="counter" data-target="{{ $totalTeachers }}">0</span>
                    </div>
                </div>
                <h6>Total Guru</h6>
                <small>Guru terdaftar</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="circle-stat-card">
                <div class="stat-circle teal-circle">
                    <div class="circle-content">
                        <i class="bi bi-person-check-fill"></i>
                        <span class="counter" data-target="{{ $totalUsers }}">0</span>
                    </div>
                </div>
                <h6>Total Pengguna</h6>
                <small>Akun terdaftar</small>
            </div>
        </div>

    </div>

    {{-- STATISTIK KEDISIPLINAN --}}
    <div class="dashboard-heading mb-3">
        <h4 class="fw-bold mb-1">Ringkasan Kedisiplinan</h4>
        <p class="text-muted mb-0">Informasi pelanggaran peserta didik.</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-6 col-md-4">
            <div class="mini-stat-card">
                <div class="mini-stat-icon text-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <span class="counter" data-target="{{ $withViolations }}">0</span>
                    <p>Pernah Melanggar</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="mini-stat-card">
                <div class="mini-stat-icon text-success">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <span class="counter" data-target="{{ $withoutViolations }}">0</span>
                    <p>Tidak Pernah Melanggar</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="mini-stat-card">
                <div class="mini-stat-icon text-danger">
                    <i class="bi bi-clipboard2-pulse-fill"></i>
                </div>
                <div>
                    <span class="counter" data-target="{{ $totalViolations }}">0</span>
                    <p>Total Pelanggaran</p>
                </div>
            </div>
        </div>

    </div>

    {{-- DIAGRAM JENIS KELAMIN --}}
    <div class="dashboard-heading mb-3">
        <h4 class="fw-bold mb-1">Komposisi Peserta Didik</h4>
        <p class="text-muted mb-0">Perbandingan jumlah siswa laki-laki dan perempuan.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-4">

                <div class="col-md-5 text-center">
                    <div class="gender-donut"
                         style="--male: {{ $malePercent }}%;">
                        <div class="donut-center">
                            <strong>{{ $genderTotal }}</strong>
                            <small>Total Siswa</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="gender-info mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span><span class="legend-dot male-dot"></span> Laki-laki</span>
                            <strong>{{ $maleStudents }} siswa ({{ $malePercent }}%)</strong>
                        </div>
                        <div class="progress rounded-pill">
                            <div class="progress-bar male-bar"
                                 style="width: {{ $malePercent }}%"></div>
                        </div>
                    </div>

                    <div class="gender-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span><span class="legend-dot female-dot"></span> Perempuan</span>
                            <strong>{{ $femaleStudents }} siswa ({{ $femalePercent }}%)</strong>
                        </div>
                        <div class="progress rounded-pill">
                            <div class="progress-bar female-bar"
                                 style="width: {{ $femalePercent }}%"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- AKSES CEPAT --}}
    <div class="dashboard-heading mb-3">
        <h4 class="fw-bold mb-1">Akses Cepat</h4>
        <p class="text-muted mb-0">Kelola data sekolah dengan lebih mudah.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <a href="{{ route('students.index') }}" class="quick-action">
                <i class="bi bi-people-fill"></i>
                <span>
                    <strong>Data Peserta Didik</strong>
                    <small>Lihat seluruh kelas dan siswa</small>
                </span>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('students.create') }}" class="quick-action">
                <i class="bi bi-person-plus-fill"></i>
                <span>
                    <strong>Tambah Siswa</strong>
                    <small>Daftarkan peserta didik baru</small>
                </span>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('classrooms.create') }}" class="quick-action">
                <i class="bi bi-building-add"></i>
                <span>
                    <strong>Tambah Kelas</strong>
                    <small>Tambahkan kelas baru</small>
                </span>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
        </div>
    </div>

    {{-- AKTIVITAS SISWA TERBARU --}}
    <div class="dashboard-heading mb-3">
        <h4 class="fw-bold mb-1">Peserta Didik Terbaru</h4>
        <p class="text-muted mb-0">Lima data siswa yang terakhir ditambahkan.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            @forelse($recentStudents as $student)
                <div class="recent-student">
                    <div class="recent-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="flex-grow-1">
                        <strong>{{ $student->name }}</strong>
                        <small class="d-block text-muted">
                            NIS: {{ $student->student_number }}
                            · {{ $student->classroom->name ?? 'Belum ada kelas' }}
                        </small>
                    </div>
                    <span class="badge {{ $student->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                        {{ $student->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    Belum ada data peserta didik.
                </div>
            @endforelse
        </div>
    </div>

    <style>
        .circle-stat-card {
            background: #fff;
            border-radius: 22px;
            padding: 24px 12px;
            text-align: center;
            height: 100%;
            box-shadow: 0 4px 18px rgba(0,0,0,.045);
            transition: transform .3s ease, box-shadow .3s ease;
            animation: cardAppear .7s ease both;
        }

        .circle-stat-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 25px rgba(0,119,182,.13);
        }

        .stat-circle {
            width: 125px;
            height: 125px;
            border-radius: 50%;
            margin: 0 auto 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: circleFloat 3s ease-in-out infinite;
        }

        .circle-stat-card:nth-child(2) .stat-circle { animation-delay: .2s; }
        .circle-stat-card:nth-child(3) .stat-circle { animation-delay: .4s; }
        .circle-stat-card:nth-child(4) .stat-circle { animation-delay: .6s; }

        .blue-circle { background: #d9f1fc; border: 5px solid #168ac0; color: #075985; }
        .cyan-circle { background: #dff7fc; border: 5px solid #06a6c7; color: #087e9b; }
        .purple-circle { background: #eee6ff; border: 5px solid #9065d8; color: #6842aa; }
        .teal-circle { background: #def5f0; border: 5px solid #20a58d; color: #087965; }

        .circle-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
        }

        .circle-content i { font-size: 23px; }

        .circle-content span {
            font-size: 27px;
            font-weight: 800;
            line-height: 1.2;
        }

        .circle-stat-card h6 {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .circle-stat-card small { color: #84909b; }

        .mini-stat-card {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #fff;
            padding: 19px;
            border-radius: 17px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,.045);
        }

        .mini-stat-icon {
            font-size: 27px;
            background: #f2f6f9;
            width: 52px;
            height: 52px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mini-stat-card span { font-size: 23px; font-weight: 800; }
        .mini-stat-card p { color: #84909b; font-size: 12px; margin: 0; }

        .gender-donut {
            width: 190px;
            height: 190px;
            border-radius: 50%;
            margin: auto;
            display: grid;
            place-items: center;
            background: conic-gradient(
                #168ac0 0% var(--male),
                #b68ce8 var(--male) 100%
            );
            animation: donutAppear 1.3s ease both;
        }

        .donut-center {
            width: 135px;
            height: 135px;
            border-radius: 50%;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .donut-center strong { font-size: 30px; color: #075985; }
        .donut-center small { color: #84909b; }

        .legend-dot {
            display: inline-block;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            margin-right: 7px;
        }

        .male-dot, .male-bar { background: #168ac0; }
        .female-dot, .female-bar { background: #b68ce8; }

        .progress { height: 9px; background: #edf1f5; }

        .quick-action {
            display: flex;
            align-items: center;
            gap: 13px;
            background: white;
            color: #263746;
            padding: 18px;
            border-radius: 17px;
            text-decoration: none;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,.045);
            transition: .25s ease;
        }

        .quick-action:hover {
            transform: translateY(-4px);
            color: #0077b6;
            box-shadow: 0 9px 22px rgba(0,119,182,.12);
        }

        .quick-action > i:first-child {
            font-size: 25px;
            color: #0077b6;
        }

        .quick-action span { display: flex; flex-direction: column; }
        .quick-action small { font-size: 11px; color: #84909b; }

        .recent-student {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px 20px;
            border-bottom: 1px solid #edf1f5;
        }

        .recent-student:last-child { border-bottom: none; }

        .recent-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #e1f3fa;
            color: #0077b6;
            display: grid;
            place-items: center;
            font-size: 21px;
        }

        @keyframes circleFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-9px); }
        }

        @keyframes cardAppear {
            from { opacity: 0; transform: translateY(22px) scale(.92); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes donutAppear {
            from { transform: scale(.5) rotate(-90deg); opacity: 0; }
            to { transform: scale(1) rotate(0); opacity: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            .circle-stat-card, .stat-circle, .gender-donut {
                animation: none;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.counter').forEach(function (counter) {
                const target = Number(counter.dataset.target) || 0;
                const duration = 1100;
                const start = performance.now();

                function update(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    counter.textContent = Math.floor(target * eased).toLocaleString('id-ID');

                    if (progress < 1) {
                        requestAnimationFrame(update);
                    }
                }

                requestAnimationFrame(update);
            });
        });
    </script>
@endsection
