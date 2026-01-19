@extends('layouts.index')
@section('title', 'Edit Wali Kelas')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Wali Kelas</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('wali_kelas.index') }}">Data Wali Kelas</a></li>
                        <li class="breadcrumb-item active">Edit Wali Kelas</li>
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
                    <!-- Form Edit -->
                    <form action="{{ route('wali_kelas.update', $wali_kelas->wali_kelas_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Kelas</label>
                                <div class="col-sm-10">
                                <select name="kelas_id" class="form-control" value="{{ old('kelas_id', $wali_kelas->kelas_id) }}" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach ($kelas as $id => $nama)
                                        <option value="{{ $id }}" {{ old('kelas_id', $wali_kelas->kelas_id) == $id ? 'selected' : '' }}>{{ $nama }}</option>
                                    @endforeach
                                </select>
                                </div>
                            @error('kelas_id')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">NIP</label>
                            <div class="col-sm-10">
                                <input type="number" name="nip" class="form-control" 
                                       value="{{ old('nip', $wali_kelas->nip) }}" required>
                                @error('nip')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Nama</label>
                            <div class="col-sm-10">
                                <input type="text" name="nama" class="form-control" 
                                       value="{{ old('nama', $wali_kelas->nama) }}" required>
                                @error('nama')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-10">
                                <input type="text" name="username" class="form-control" 
                                       value="{{ old('username', $wali_kelas->user->username) }}" required>
                                @error('username')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Password (Opsional)</label>
                            <div class="col-sm-10">
                                <input type="password" name="password" class="form-control" 
                                       placeholder="Kosongkan jika tidak ingin mengganti password">
                                @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Konfirmasi Password</label>
                            <div class="col-sm-10">
                                <input type="password" name="password_confirmation" class="form-control" 
                                       placeholder="Ulangi password jika mengganti">
                                @error('password_confirmation')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="mt-3">
                                <button type="submit" class="btn btn-dark">Perbarui</button>
                                <a href="{{ route('wali_kelas.index') }}" class="btn btn-secondary ms-2">Batal</a>
                            </div>
                        </div>
                    </form>
                    <!-- End Form -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
