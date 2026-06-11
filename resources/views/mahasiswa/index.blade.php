@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Data Mahasiswa</h3>
        <p class="text-muted mb-0">Manajemen data profil dan akademik mahasiswa</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('mahasiswa.export-csv') }}" class="btn btn-outline-secondary shadow-sm rounded-pill px-3">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
        <a href="{{ route('mahasiswa.export-excel') }}" class="btn btn-outline-success shadow-sm rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('mahasiswa.print') }}" target="_blank" class="btn btn-outline-danger shadow-sm rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Print PDF
        </a>
        <a href="{{ route('mahasiswas.create') }}" class="btn btn-primary shadow-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 border-start border-4 border-success shadow-sm rounded-3" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill text-success fs-5 me-2"></i> 
            <strong>Berhasil!</strong><span class="ms-1">{{ session('success') }}</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card overflow-hidden border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 border-bottom-0 pt-4 px-4">
        <form action="{{ route('mahasiswas.index') }}" method="GET" class="d-flex">
            <div class="position-relative w-100 me-2" style="max-width: 400px;">
                <i class="bi bi-search position-absolute top-50 translate-middle-y text-muted ms-3"></i>
                <input type="text" name="search" class="form-control rounded-pill ps-5 bg-light border-0" placeholder="Cari Nama atau NIM..." value="{{ request('search') }}">
            </div>
            <button type="submit" class="btn btn-primary rounded-pill px-3 shadow-sm hover-elevate">Cari</button>
            @if(request('search'))
                <a href="{{ route('mahasiswas.index') }}" class="btn btn-light rounded-pill px-3 ms-2 shadow-sm text-muted">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="text-center px-4" width="5%">No</th>
                    <th width="15%">NIM</th>
                    <th width="35%">Nama Lengkap</th>
                    <th width="25%">Jurusan</th>
                    <th class="text-center" width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($mahasiswas as $key => $mahasiswa)
                <tr>
                    <td class="text-center text-muted fw-medium px-4">{{ $mahasiswas->firstItem() + $key }}</td>
                    <td>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1 rounded-pill fw-medium">
                            <i class="bi bi-person-badge me-1"></i>{{ $mahasiswa->nim }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3 fw-bold" style="width: 40px; height: 40px;">
                                {{ substr($mahasiswa->nama, 0, 1) }}
                            </div>
                            <span class="fw-semibold text-dark">{{ $mahasiswa->nama }}</span>
                        </div>
                    </td>
                    <td class="text-muted fw-medium">{{ $mahasiswa->jurusan->nama_jurusan ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route('mahasiswas.edit', $mahasiswa->id_mahasiswa) }}" class="btn btn-sm btn-light text-primary rounded-pill px-3 shadow-sm me-1 hover-elevate">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('mahasiswas.destroy', $mahasiswa->id_mahasiswa) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light text-danger rounded-pill px-3 shadow-sm hover-elevate">
                                <i class="bi bi-trash3"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <div class="bg-light rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-search text-secondary fs-1"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Data Tidak Ditemukan</h5>
                        <p>Tidak ada data mahasiswa yang cocok dengan pencarian Anda.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($mahasiswas->hasPages())
    <div class="card-footer bg-white border-top pt-4 pb-3 px-4 d-flex justify-content-center">
        {{ $mahasiswas->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
