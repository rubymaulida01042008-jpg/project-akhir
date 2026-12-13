
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SIKAP</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2933;
        }

        h2, p {
            text-align: center;
            margin: 4px 0;
        }

        .summary {
            margin: 20px 0;
            width: 100%;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table.data th {
            background: #0077B6;
            color: white;
        }

        table.data th,
        table.data td {
            border: 1px solid #bbb;
            padding: 6px;
            text-align: left;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN KEDISIPLINAN PESERTA DIDIK</h2>
    <h2>SIKAP</h2>
    <p>Sistem Informasi Kedisiplinan dan Administrasi Peserta Didik</p>
    <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Siswa</strong><br>
                {{ $totalStudents }}
            </td>
            <td>
                <strong>Total Pelanggaran</strong><br>
                {{ $totalViolations }}
            </td>
            <td>
                <strong>Ringan</strong><br>
                {{ $lightViolations }}
            </td>
            <td>
                <strong>Sedang</strong><br>
                {{ $mediumViolations }}
            </td>
            <td>
                <strong>Berat</strong><br>
                {{ $heavyViolations }}
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Kategori</th>
                <th>Tingkat</th>
                <th>Poin</th>
                <th>Dicatat Oleh</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($violations as $index => $violation)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $violation->incident_date?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $violation->student?->name ?? '-' }}</td>
                    <td>{{ $violation->student?->classroom?->name ?? '-' }}</td>
                    <td>{{ $violation->category?->name ?? '-' }}</td>
                    <td>{{ ucfirst($violation->category?->severity ?? '-') }}</td>
                    <td>{{ $violation->points }}</td>
                    <td>{{ $violation->recorder?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center">
                        Belum ada data pelanggaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen dibuat secara otomatis melalui aplikasi SIKAP.
    </div>

</body>
</html>
