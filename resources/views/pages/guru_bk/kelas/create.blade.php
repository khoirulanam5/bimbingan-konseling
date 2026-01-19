@extends('layouts.index')
@section('title', 'Tambah Kelas')
@section('content')
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Tambah Kelas</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item active">Tambah Kelas</li>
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
                        <form action="{{ route('kelas.store') }}" method="POST">
                            @csrf
        
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Nama Kelas</label>
                                <div class="col-sm-10">
                                    <input type="text" name="nama_kelas" class="form-control" placeholder="Masukan Nama Kelas" value="{{ old('nama_kelas') }}" required>
                                    @error('nama_kelas')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>
        
                            <div class="row mb-3">
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-dark">Simpan</button>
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
