@extends('layouts.index')
@section('title', 'Edit Bimbingan Konseling')
@section('content')
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Bimbingan Konseling</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item active">Edit Bimbingan Konseling</li>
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
                        <form action="{{ route('konseling.update', $konseling->konseling_id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Nama Siswa</label>
                                <div class="col-sm-10">
                                    <select name="siswa_id" class="form-control" required>
                                        <option value="">-- Pilih Siswa --</option>
                                        @foreach ($siswa as $val)
                                            <option value="{{ $val->siswa_id }}" {{ $konseling->siswa_id == $val->siswa_id ? 'selected' : '' }}>{{ $val->nama }}</option>
                                        @endforeach
                                    </select>
                                    @error('siswa_id')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>
        
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Tanggal</label>
                                <div class="col-sm-10">
                                    <input type="date" name="tanggal" class="form-control" 
                                           value="{{ old('tanggal', $konseling->tanggal) }}" required>
                                    @error('tanggal')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Jam</label>
                                <div class="col-sm-10">
                                    <input type="time" name="jam" class="form-control" 
                                           value="{{ old('jam', $konseling->jam) }}" required>
                                    @error('jam')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Topik</label>
                                <div class="col-sm-10">
                                    <textarea name="topik" class="form-control" required>{{ old('topik', $konseling->topik) }}</textarea>
                                    @error('topik')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Masalah</label>
                                <div class="col-sm-10">
                                    <textarea name="masalah" class="form-control" required>{{ old('masalah', $konseling->masalah) }}</textarea>
                                    @error('masalah')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Hasil</label>
                                <div class="col-sm-10">
                                    <textarea name="hasil_konseling" class="form-control" required>{{ old('hasil_konseling', $konseling->hasil_konseling) }}</textarea>
                                    @error('hasil_konseling')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Semester</label>
                                <div class="col-sm-10">
                                    <select name="semester" class="form-control" required>
                                        <option value="">-- Pilih Semester --</option>
                                        <option value="Ganjil" {{ $konseling->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                        <option value="Genap" {{ $konseling->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                                    </select>
                                    @error('semester')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Tahun Ajaran</label>
                                <div class="col-sm-10">
                                    <input type="text" name="tahun_ajaran" class="form-control" placeholder="Masukan Tahun Ajaran" value="{{ old('tahun_ajaran', $konseling->tahun_ajaran) }}" required>
                                    @error('tahun_ajaran')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>
        
                            <div class="row mb-3">
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                    <a href="{{ route('konseling.index') }}" class="btn btn-secondary">Batal</a>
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
