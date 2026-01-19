@extends('layouts.index')
@section('title', 'Edit Jadwal')
@section('content')
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Jadwal</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item active">Edit Jadwal</li>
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
                        <form action="{{ route('jadwal_konseling.update', $jadwal_konseling->jadwal_id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Tanggal</label>
                                <div class="col-sm-10">
                                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $jadwal_konseling->tanggal) }}" required>
                                    @error('tanggal')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Jam</label>
                                <div class="col-sm-10">
                                    <input type="time" name="jam" class="form-control" value="{{ old('jam', $jadwal_konseling->jam) }}" required>
                                    @error('jam')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Topik</label>
                                <div class="col-sm-10">
                                    <textarea name="topik" class="form-control" required>{{ old('topik', $jadwal_konseling->topik) }}</textarea>
                                    @error('topik')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-dark">Perbarui</button>
                                    <a href="{{ route('jadwal_konseling.index') }}" class="btn btn-secondary">Kembali</a>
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
