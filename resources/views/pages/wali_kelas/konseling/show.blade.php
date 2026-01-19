@extends('layouts.index')
@section('title', 'Detail Riwayat Bimbingan')

@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Detail Riwayat Bimbingan</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('wali_kelas.konseling.index') }}">Riwayat Bimbingan</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Informasi Riwayat Bimbingan</h5>

                    <table class="table table-bordered">
                        <tr>
                            <th width="25%">Nama Siswa</th>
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
                            <tr>
                                <th>Print</th>
                                <td>
                                    <a href="{{ route('wali_kelas.konseling.print', $konseling->konseling_id) }}" target="_blank" class="btn btn-dark btn-sm">
                                        <i class="bi bi-printer"></i> Print
                                    </a>        
                                </td>
                            </tr>
                    </table>

                    <a href="{{ route('wali_kelas.konseling.index') }}" class="btn btn-secondary mt-3">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
