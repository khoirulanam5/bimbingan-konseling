@extends('layouts.index')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">

    {{-- Baris Atas: 4 Card --}}
    <div class="row">
        {{-- Total Kategori --}}
        <div class="col-md-3 mb-0">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Siswa</h5>
                    <h3 class="fw-bold">{{ $siswa }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Produk --}}
        <div class="col-md-3 mb-0">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Wali Kelas</h5>
                    <h3 class="fw-bold">{{ $wali_kelas }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Barang Masuk --}}
        <div class="col-md-3 mb-0">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Jadwal Konseling</h5>
                    <h3 class="fw-bold">{{ $jadwal_konseling }}</h3>
                </div>
            </div>
        </div>

        {{-- Total Barang Keluar --}}
        <div class="col-md-3 mb-0">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Bimbingan</h5>
                    <h3 class="fw-bold">{{ $konseling }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Besar: Gambar Custom --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h1 class="font-size-16 mb-1">Selamat Datang, {{ auth()->user()->nama }} di Sistem Bimbingan Konseling</h1>
                    <h1 class="font-size-16 mb-1">Anda bisa melakukan pekerjaan sesuai jabatan anda</h1>
                    <img src="{{ asset('theme/images/home.png') }}" alt="Dashboard Banner" class="img-fluid rounded" width="700">
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
