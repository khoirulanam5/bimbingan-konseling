@extends('layouts.index')
@section('title', 'Tambah Jadwal')
@section('content')
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Tambah Jadwal</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item active">Tambah Jadwal</li>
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
                        <form action="{{ route('jadwal_konseling.store') }}" method="POST">
                            @csrf
        
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Tanggal</label>
                                <div class="col-sm-10">
                                    <input type="date" name="tanggal" class="form-control" placeholder="Masukan Tanggal" value="{{ old('tanggal') }}" required>
                                    @error('tanggal')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Jam</label>
                                <div class="col-sm-10">
                                    <input type="time" name="jam" class="form-control" placeholder="Masukan Jam" value="{{ old('jam') }}" required>
                                    @error('jam')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Topik</label>
                                <div class="col-sm-10">
                                    <textarea name="topik" class="form-control" placeholder="Masukan Topik" required>{{ old('topik') }}</textarea>
                                    @error('topik')<small class="text-danger">{{ $message }}</small>@enderror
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
