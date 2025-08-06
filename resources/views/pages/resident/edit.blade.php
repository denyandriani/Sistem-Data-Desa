@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        {{ isset($resident) ? 'Edit Penduduk' : 'Tambah Penduduk' }}
    </h1>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col">
        <form action="{{ isset($resident) ? route('resident.update', $resident->id) : route('resident.store') }}" method="POST">
            @csrf
            @if (isset($resident))
                @method('PUT')
            @endif

            <div class="card">
                <div class="card-body">
                    <!-- NIK -->
                    <div class="form-group mb-3">
                        <label for="nik">NIK</label>
                        <input type="number" name="nik" id="nik" class="form-control @error('nik') is-invalid @enderror"
                            value="{{ old('nik', $resident->nik ?? '') }}">
                        @error('nik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama -->
                    <div class="form-group mb-3">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $resident->name ?? '') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div class="form-group mb-3">
                        <label for="gender">Jenis Kelamin</label>
                        <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror">
                            @foreach (['male' => 'Laki-laki', 'female' => 'Perempuan'] as $key => $label)
                                <option value="{{ $key }}" @selected(old('gender', $resident->gender ?? '') == $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="form-group mb-3">
                        <label for="birth_date">Tanggal Lahir</label>
                        <input type="date" name="birth_date" id="birth_date" class="form-control @error('birth_date') is-invalid @enderror"
                            value="{{ old('birth_date', $resident->birth_date ?? '') }}">
                        @error('birth_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tempat Lahir -->
                    <div class="form-group mb-3">
                        <label for="birth_place">Tempat Lahir</label>
                        <input type="text" name="birth_place" id="birth_place" class="form-control @error('birth_place') is-invalid @enderror"
                            value="{{ old('birth_place', $resident->birth_place ?? '') }}">
                        @error('birth_place')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Agama -->
                    <div class="form-group mb-3">
                        <label for="religion">Agama</label>
                        <input type="text" name="religion" id="religion" class="form-control @error('religion') is-invalid @enderror"
                            value="{{ old('religion', $resident->religion ?? '') }}">
                        @error('religion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="form-group mb-3">
                        <label for="address">Alamat</label>
                        <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $resident->address ?? '') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Perkawinan -->
                    <div class="form-group mb-3">
                        <label for="marital_status">Status Perkawinan</label>
                        <select name="marital_status" id="marital_status" class="form-control @error('marital_status') is-invalid @enderror">
                            @foreach ([
                                'single' => 'Belum Menikah',
                                'married' => 'Sudah Menikah',
                                'divorced' => 'Cerai',
                                'widowed' => 'Janda/Duda',
                            ] as $key => $label)
                                <option value="{{ $key }}" @selected(old('marital_status', $resident->marital_status ?? '') == $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('marital_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pekerjaan -->
                    <div class="form-group mb-3">
                        <label for="job">Pekerjaan</label>
                        <input type="text" name="job" id="job" class="form-control @error('job') is-invalid @enderror"
                            value="{{ old('job', $resident->job ?? '') }}">
                        @error('job')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Telepon -->
                    <div class="form-group mb-3">
                        <label for="phone">Telepon</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $resident->phone ?? '') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Penduduk -->
                    <div class="form-group mb-3">
                        <label for="resident_status">Status Penduduk</label>
                        <select name="resident_status" id="resident_status" class="form-control @error('resident_status') is-invalid @enderror">
                            @foreach ([
                                'active' => 'Aktif',
                                'moved' => 'Pindah',
                                'deceased' => 'Almarhum',
                            ] as $key => $label)
                                <option value="{{ $key }}" @selected(old('resident_status', $resident->resident_status ?? '') == $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('resident_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Sistem -->
                    <div class="form-group mb-3">
                        <label for="status">Status Sistem</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="">-- Pilih Status --</option>
                            <option value="active" @selected(old('status', $resident->status ?? '') == 'active')>Aktif</option>
                            <option value="inactive" @selected(old('status', $resident->status ?? '') == 'inactive')>Tidak Aktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- Tombol Simpan -->
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('resident.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    <
