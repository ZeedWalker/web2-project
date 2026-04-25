@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Tambah Jurusan</h3>
                <p class="text-muted mb-0">Lengkapi form di bawah untuk menambahkan data baru</p>
            </div>
            <a href="{{ route('jurusans.index') }}" class="btn btn-light shadow-sm rounded-pill px-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('jurusans.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="nama_jurusan" class="form-label text-muted fw-semibold small text-uppercase tracking-wide">Nama Jurusan</label>
                        <input type="text" class="form-control form-control-lg fs-6 @error('nama_jurusan') is-invalid @enderror" id="nama_jurusan" name="nama_jurusan" value="{{ old('nama_jurusan') }}" placeholder="Contoh: Teknik Informatika">
                        @error('nama_jurusan')
                            <div class="invalid-feedback fw-medium mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="akreditasi" class="form-label text-muted fw-semibold small text-uppercase tracking-wide">Akreditasi</label>
                        <select class="form-select form-select-lg fs-6 @error('akreditasi') is-invalid @enderror" id="akreditasi" name="akreditasi">
                            <option value="" disabled selected>-- Pilih Akreditasi --</option>
                            <option value="A" {{ old('akreditasi') == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('akreditasi') == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ old('akreditasi') == 'C' ? 'selected' : '' }}>C</option>
                        </select>
                        @error('akreditasi')
                            <div class="invalid-feedback fw-medium mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold hover-elevate">
                            <i class="bi bi-save me-2"></i> Simpan Data Jurusan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
