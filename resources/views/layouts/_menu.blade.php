
@php
    $menus = [
        'admin' => [
            ['Dashboard', 'dashboard'],
            ['Data Peserta Didik', 'students.index'],
            ['Data Kelas', 'classrooms.index'],
            ['Data Guru', 'teachers.index'],
            ['Kategori Pelanggaran', 'violation-categories.index'],
            ['Data Pelanggaran', 'violations.index'],
            ['Pengaturan Poin dan SP', 'warning-letters.index'],
            ['Kelola Pengguna', null],
            ['Laporan', 'reports.index'],
        ],

        'counselor' => [
            ['Dashboard', 'dashboard'],
            ['Data Peserta Didik', 'students.index'],
            ['Catat Pelanggaran', 'violations.create'],
            ['Riwayat Pelanggaran', 'violations.index'],
            ['Monitoring Kedisiplinan', 'monitoring.index'],
            ['Surat Peringatan', 'warning-letters.index'],
            ['Laporan OSIS', 'osis-reports.review'],
            ['Apresiasi', 'appreciation.index'],
            ['Riwayat WhatsApp', 'whatsapp-history.index'],
            ['Laporan', 'reports.index'],
        ],

        'staff' => [
            ['Dashboard', 'dashboard'],
            ['Data Peserta Didik', 'students.index'],
            ['Data Kelas', 'classrooms.index'],
        ],

        'osis' => [
            ['Dashboard', 'dashboard'],
            ['Kirim Laporan', 'osis-reports.create'],
            ['Riwayat Laporan', 'osis-reports.index'],
        ],
    ];
@endphp

@foreach ($menus[auth()->user()->role] ?? [] as [$label, $routeName])
    @if ($routeName && \Illuminate\Support\Facades\Route::has($routeName))
        @php
            $activePattern = match ($routeName) {
                'dashboard' => '*.dashboard',
                'students.index' => 'students.*',
                'classrooms.index' => 'classrooms.*',
                'teachers.index' => 'teachers.*',
                'violation-categories.index' => 'violation-categories.*',
                'violations.index', 'violations.create' => 'violations.*',
                'monitoring.index' => 'monitoring.*',
                'appreciation.index' => 'appreciation.*',
                'warning-letters.index' => 'warning-letters.*',
                'whatsapp-history.index' => 'whatsapp-history.*',
                'reports.index' => 'reports.*',
                'osis-reports.create',
                'osis-reports.index',
                'osis-reports.review' => 'osis-reports.*',
                default => $routeName,
            };

            $isActive = request()->routeIs($activePattern);
        @endphp

        <a href="{{ route($routeName) }}"
           class="menu-link {{ $isActive ? 'active' : '' }}">
            {{ $label }}
        </a>
    @else
        <span class="menu-link disabled" aria-disabled="true">
            {{ $label }} <small class="menu-soon">Segera</small>
        </span>
    @endif
@endforeach
