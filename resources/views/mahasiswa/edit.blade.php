@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Edit Mahasiswa</h3>
                <p class="text-muted mb-0">Perbarui informasi profil dan akademik mahasiswa</p>
            </div>
            <a href="{{ route('mahasiswas.index') }}" class="btn btn-light shadow-sm rounded-pill px-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('mahasiswas.update', $mahasiswa->id_mahasiswa) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="nim" class="form-label text-muted fw-semibold small text-uppercase tracking-wide">Nomor Induk Mahasiswa (NIM)</label>
                        <input type="text" class="form-control form-control-lg fs-6 @error('nim') is-invalid @enderror" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" placeholder="Masukkan NIM mahasiswa">
                        @error('nim')
                            <div class="invalid-feedback fw-medium mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="nama" class="form-label text-muted fw-semibold small text-uppercase tracking-wide">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-lg fs-6 @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" placeholder="Masukkan nama lengkap sesuai identitas">
                        @error('nama')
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
                                <option value="{{ $jurusan->id_jurusan }}" {{ old('id_jurusan', $mahasiswa->id_jurusan) == $jurusan->id_jurusan ? 'selected' : '' }}>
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
                            <i class="bi bi-check2-circle me-2"></i> Update Data Mahasiswa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
