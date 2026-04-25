@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Edit Matakuliah</h3>
                <p class="text-muted mb-0">Perbarui informasi matakuliah</p>
            </div>
            <a href="{{ route('matakuliahs.index') }}" class="btn btn-light shadow-sm rounded-pill px-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('matakuliahs.update', $matakuliah->id_matakuliah) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="nama_matakuliah" class="form-label text-muted fw-semibold small text-uppercase tracking-wide">Nama Matakuliah</label>
                        <input type="text" class="form-control form-control-lg fs-6 @error('nama_matakuliah') is-invalid @enderror" id="nama_matakuliah" name="nama_matakuliah" value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}" placeholder="Contoh: Pemrograman Web Lanjut">
                        @error('nama_matakuliah')
                            <div class="invalid-feedback fw-medium mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="sks" class="form-label text-muted fw-semibold small text-uppercase tracking-wide">Beban SKS</label>
                        <input type="number" class="form-control form-control-lg fs-6 @error('sks') is-invalid @enderror" id="sks" name="sks" value="{{ old('sks', $matakuliah->sks) }}" placeholder="Contoh: 3">
                        @error('sks')
                            <div class="invalid-feedback fw-medium mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="id_jurusan" class="form-label text-muted fw-semibold small text-uppercase tracking-wide">Program Studi / Jurusan</label>
                        <select class="form-select form-select-lg fs-6 @error('id_jurusan') is-invalid @enderror" id="id_jurusan" name="id_jurusan">
                            <option value="" disabled>-- Pilih Program Studi --</option>
                            @foreach($jurusans as $jurusan)
                                <option value="{{ $jurusan->id_jurusan }}" {{ old('id_jurusan', $matakuliah->id_jurusan) == $jurusan->id_jurusan ? 'selected' : '' }}>
                                    {{ $jurusan->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_jurusan')
                            <div class="invalid-feedback fw-medium mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold hover-elevate">
                            <i class="bi bi-check2-circle me-2"></i> Update Data Matakuliah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
