<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bimbingan Konseling</title>
    <link href="{{ asset('theme/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        @media print {
            @page {
                margin: 2cm;
            }
        }
        body {
            font-family: 'Times New Roman', serif;
            color: #000;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            position: relative;
        }
        .kop-surat img {
            position: absolute;
            left: 40px;
            top: 5px;
            width: 80px;
        }
        .kop-surat h4, .kop-surat h5, .kop-surat p {
            margin: 0;
            line-height: 1.3;
        }
        .judul {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        table.table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .table-data th, .table-data td {
            border: 1px solid #000;
            padding: 6px 10px;
            vertical-align: top;
        }
        .table-data th {
            width: 30%;
            background-color: #f8f8f8;
        }
        .footer {
            margin-top: 30px;
        }
        .footer .ttd {
            float: right;
            text-align: center;
            margin-right: 30px;
        }
        .footer p {
            margin: 2px 0;
        }
    </style>
</head>
<body onload="window.print()">

    {{-- Header / Kop Surat --}}
    <div class="kop-surat">
        <img src="{{ asset('theme/images/smp.png') }}" alt="Logo Sekolah">
        <h4>PEMERINTAH KABUPATEN GROBOGAN</h4>
        <h4><strong>SMP NEGERI 1 KLAMBU</strong></h4>
        <p>Alamat: Klambu Kidul, Klambu, Kec. Klambu, Kabupaten Grobogan</p>
        <p>Telp. (021) 1234567 | Email: smpn1klambu@gmail.com</p>
    </div>

    {{-- Judul Surat --}}
    <div class="judul">
        BIMBINGAN KONSELING
    </div>

    {{-- Isi Data --}}
    <table class="table table-data">
        <tr>
            <th>Nama Siswa</th>
            <td>{{ $konseling->siswa->nama ?? '-' }}</td>
        </tr>
        <tr>
            <th>Kelas</th>
            <td>{{ $konseling->siswa->waliKelas->kelas->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <th>Guru BK</th>
            <td>{{ $konseling->guruBk->nama ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal</th>
            <td>{{ \Carbon\Carbon::parse($konseling->tanggal)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <th>Jam</th>
            <td>{{ \Carbon\Carbon::parse($konseling->jam)->format('h:i A') }}</td>
        </tr>
        <tr>
            <th>Topik</th>
            <td>{{ $konseling->topik }}</td>
        </tr>
        <tr>
            <th>Masalah</th>
            <td>{{ $konseling->masalah }}</td>
        </tr>
        <tr>
            <th>Hasil Konseling</th>
            <td>{{ $konseling->hasil_konseling }}</td>
        </tr>
        <tr>
            <th>Semester</th>
            <td>{{ $konseling->semester }}</td>
        </tr>
        <tr>
            <th>Tahun Ajaran</th>
            <td>{{ $konseling->tahun_ajaran }}</td>
        </tr>
    </table>

    {{-- Footer / Tanda Tangan --}}
    <div class="footer clearfix">
        <div class="ttd">
            <p>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Wali Kelas,</p>
            <br><br><br>
            <p><strong><u>{{ $konseling->siswa->waliKelas->nama ?? '________________' }}</u></strong></p>
        </div>
    </div>

</body>
</html>
