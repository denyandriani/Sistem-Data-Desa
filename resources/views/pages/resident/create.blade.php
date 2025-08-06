@extends('layouts.app')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Penduduk</h1> 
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
        <form action="/resident" method="POST">
            @csrf

            <div class="card">
                <div class="card-body">

                    <!-- NIK -->
                    <div class="form-group mb-3">
                        <label for="nik">NIK</label>
                        <input type="number" name="nik" id="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik') }}">
                        @error('nik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama -->
                    <div class="form-group mb-3">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div class="form-group mb-3">
                        <label for="gender">Jenis Kelamin</label>
                        <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror">
                            @foreach ([(object)['label' => 'Laki-laki', 'value' => 'male'], (object)['label' => 'Perempuan', 'value' => 'female']] as $item)
                                <option value="{{ $item->value }}" @selected(old('gender') == $item->value)>{{ $item->label }}</option>
                            @endforeach
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="form-group mb-3">
                        <label for="birth_date">Tanggal Lahir</label>
                        <input type="date" name="birth_date" id="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date') }}">
                        @error('birth_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tempat Lahir -->
                    <div class="form-group mb-3">
                        <label for="birth_place">Tempat Lahir</label>
                        <input type="text" name="birth_place" id="birth_place" class="form-control @error('birth_place') is-invalid @enderror" value="{{ old('birth_place') }}">
                        @error('birth_place')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Agama -->
                    <div class="form-group mb-3">
                        <label for="religion">Agama</label>
                        <input type="text" name="religion" id="religion" class="form-control @error('religion') is-invalid @enderror" value="{{ old('religion') }}">
                        @error('religion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="form-group mb-3">
                        <label for="address">Alamat</label>
                        <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Perkawinan -->
                    <div class="form-group mb-3">
                        <label for="marital_status">Status Perkawinan</label>
                        <select name="marital_status" id="marital_status" class="form-control @error('marital_status') is-invalid @enderror">
                            @foreach ([
                                (object)['label' => 'Belum Menikah', 'value' => 'single'],
                                (object)['label' => 'Sudah Menikah', 'value' => 'married'],
                                (object)['label' => 'Cerai', 'value' => 'divorced'],
                                (object)['label' => 'Janda/Duda', 'value' => 'widowed'],
                            ] as $item)
                                <option value="{{ $item->value }}" @selected(old('marital_status') == $item->value)>{{ $item->label }}</option>
                            @endforeach
                        </select>
                        @error('marital_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pekerjaan -->
                    <div class="form-group mb-3">
                        <label for="job">Pekerjaan</label>
                        <input type="text" name="job" id="job" class="form-control @error('job') is-invalid @enderror" value="{{ old('job') }}">
                        @error('job')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Telepon -->
                    <div class="form-group mb-3">
                        <label for="phone">Telepon</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <<div class="mb-3">
    <label for="resident_status" class="form-label">Status Penduduk</label>
    <select name="resident_status" id="resident_status" class="form-control @error('resident_status') is-invalid @enderror">
        @foreach ([
            (object) ['label' => 'Aktif', 'value' => 'active'],
            (object) ['label' => 'Pindah', 'value' => 'moved'],
            (object) ['label' => 'Almarhum', 'value' => 'deceased'],
        ] as $item)
            <option value="{{ $item->value }}" @selected(old('resident_status', $resident->resident_status ?? '') == $item->value)>
                {{ $item->label }}
            </option>
        @endforeach
    </select>
    @error('resident_status')
        <span class="invalid-feedback d-block">{{ $message }}</span>
    @enderror
</div>


                </div>

                <!-- Tombol Simpan -->
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="/resident" class="btn btn-outline-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection
