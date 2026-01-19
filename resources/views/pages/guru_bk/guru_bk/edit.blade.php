@extends('layouts.index')
@section('title', 'Edit Guru BK')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Guru BK</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('guru_bk.index') }}">Data Guru BK</a></li>
                        <li class="breadcrumb-item active">Edit Guru BK</li>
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
                    <form action="{{ route('guru_bk.update', $guru_bk->guru_bk_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">NIP</label>
                            <div class="col-sm-10">
                                <input type="number" name="nip" class="form-control" 
                                       value="{{ old('nip', $guru_bk->nip) }}" required>
                                @error('nip')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Nama</label>
                            <div class="col-sm-10">
                                <input type="text" name="nama" class="form-control" 
                                       value="{{ old('nama', $guru_bk->nama) }}" required>
                                @error('nama')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-10">
                                <input type="text" name="username" class="form-control" 
                                       value="{{ old('username', $guru_bk->user->username) }}" required>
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
                                <a href="{{ route('guru_bk.index') }}" class="btn btn-secondary ms-2">Batal</a>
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
