
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat Peringatan - SIKAP</title>

    <style>
        @page {
            size: A4;
            margin: 2.5cm;
        }

        body {
            font-family: "Times New Roman", serif;
            color: #000;
            font-size: 12pt;
            line-height: 1.6;
        }

        .toolbar {
            text-align: center;
            margin-bottom: 25px;
        }

        .toolbar button {
            padding: 10px 22px;
            border: none;
            border-radius: 6px;
            background: #0077B6;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .school-header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }

        .school-header h2 {
            margin: 0;
            font-size: 18pt;
        }

        .school-header p {
            margin: 3px 0;
        }

        .letter-title {
            text-align: center;
            margin: 25px 0;
        }

        .letter-title h3 {
            margin: 0;
            text-decoration: underline;
        }

        .letter-title p {
            margin: 3px 0;
        }

        .identity {
            margin: 20px 0;
        }

        .identity table {
            border-collapse: collapse;
        }

        .identity td {
            padding: 3px 8px 3px 0;
            vertical-align: top;
        }

        .signature {
            width: 260px;
            margin-left: auto;
            margin-top: 45px;
            text-align: center;
        }

        .signature-space {
            height: 75px;
        }

        .draft-note {
            margin-top: 35px;
            font-size: 9pt;
            font-style: italic;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar no-print">
        <button onclick="window.print()">Cetak Surat</button>
    </div>

    <div class="school-header">
        <h2>PEMERINTAH KABUPATEN TANAH LAUT</h2>
        <h2>SMP NEGERI 6 BATI-BATI</h2>
        <p>Kecamatan Bati-Bati, Kabupaten Tanah Laut, Kalimantan Selatan</p>
    </div>

    <div class="letter-title">
        <h3>SURAT PERINGATAN {{ strtoupper($letter->letter_type) }}</h3>
        <p>Nomor: {{ $letter->letter_number }}</p>
    </div>

    <p>
        Dengan hormat,
    </p>

    <p>
        Berdasarkan hasil pencatatan dan evaluasi kedisiplinan peserta didik,
        sekolah menerbitkan surat peringatan kepada peserta didik berikut:
    </p>

    <div class="identity">
        <table>
            <tr>
                <td width="150">Nama</td>
                <td>:</td>
                <td>{{ $letter->student->name }}</td>
            </tr>
            <tr>
                <td>NIS</td>
                <td>:</td>
                <td>{{ $letter->student->student_number }}</td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>:</td>
                <td>{{ $letter->student->classroom->name ?? '-' }}</td>
            </tr>
            <tr>
                <td>Total poin pelanggaran</td>
                <td>:</td>
                <td>{{ $letter->points_at_issue }} poin</td>
            </tr>
        </table>
    </div>

    <p>
        Surat peringatan ini diberikan sebagai bentuk pembinaan agar peserta
        didik dapat meningkatkan kedisiplinan, menaati tata tertib sekolah,
        serta tidak mengulangi pelanggaran yang telah dilakukan.
    </p>

    @if($letter->notes)
        <p>
            <strong>Catatan:</strong> {{ $letter->notes }}
        </p>
    @endif

    <p>
        Demikian surat peringatan ini disampaikan untuk menjadi perhatian
        peserta didik dan orang tua/wali.
    </p>

    <div class="signature">
        <p>Bati-Bati, {{ $letter->issued_date->format('d-m-Y') }}</p>
        <p>Petugas yang menerbitkan,</p>

        <div class="signature-space"></div>

        <strong><u>{{ $letter->issuer->name }}</u></strong>
    </div>

    <div class="draft-note">
        Format surat ini merupakan rancangan demonstrasi SIKAP dan perlu
        disesuaikan serta disetujui pihak sekolah sebelum digunakan secara resmi.
    </div>

</body>
</html>
