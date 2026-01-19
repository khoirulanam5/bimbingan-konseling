@extends('layouts.index')
@section('title', 'Edit Siswa')
@section('content')
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Siswa</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item active">Edit Siswa</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('siswa.update', $siswa->siswa_id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Wali Kelas -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Kelas</label>
                                <div class="col-sm-10">
                                    <select name="wali_kelas_id" class="form-control" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach ($wali_kelas as $val)
                                            <option value="{{ $val->wali_kelas_id }}" {{ $siswa->wali_kelas_id == $val->wali_kelas_id ? 'selected' : '' }}>
                                                {{ $val->nama }} - {{ $val->kelas->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('wali_kelas_id')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>

                            <!-- NIS -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">NISN</label>
                                <div class="col-sm-10">
                                    <input type="number" name="nis" class="form-control" value="{{ old('nis', $siswa->nis) }}" required>
                                    @error('nis')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <!-- Nama -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Nama</label>
                                <div class="col-sm-10">
                                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $siswa->nama) }}" required>
                                    @error('nama')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Tanggal Lahir</label>
                                <div class="col-sm-10">
                                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}" required>
                                    @error('tanggal_lahir')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Jenis Kelamin</label>
                                <div class="col-sm-10">
                                    <select name="jenis_kelamin" class="form-control" required>
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Alamat</label>
                                <div class="col-sm-10">
                                    <textarea name="alamat" class="form-control" required>{{ old('alamat', $siswa->alamat) }}</textarea>
                                    @error('alamat')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <!-- Username -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Username</label>
                                <div class="col-sm-10">
                                    <input type="text" name="username" class="form-control" value="{{ old('username', $siswa->user->username) }}" required>
                                    @error('username')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <!-- Password (opsional) -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Password</label>
                                <div class="col-sm-10">
                                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti">
                                    @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Konfirmasi Password</label>
                                <div class="col-sm-10">
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti">
                                    @error('password_confirmation')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="row mb-3">
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-dark">Perbarui</button>
                                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary ms-2">Kembali</a>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div> <!-- container-fluid -->
@endsection
