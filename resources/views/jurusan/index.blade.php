@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Data Jurusan</h3>
        <p class="text-muted mb-0">Manajemen program studi dan akreditasi</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('jurusan.export-csv') }}" class="btn btn-outline-secondary shadow-sm rounded-pill px-3">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
        <a href="{{ route('jurusan.export-excel') }}" class="btn btn-outline-success shadow-sm rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('jurusan.print') }}" target="_blank" class="btn btn-outline-danger shadow-sm rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Print PDF
        </a>
        <a href="{{ route('jurusans.create') }}" class="btn btn-primary shadow-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Jurusan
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
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th width="45%">Nama Jurusan</th>
                    <th width="30%">Akreditasi</th>
                    <th class="text-center" width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($jurusans as $key => $jurusan)
                <tr>
                    <td class="text-center text-muted fw-medium">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 text-primary rounded d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                <i class="bi bi-building fs-5"></i>
                            </div>
                            <span class="fw-semibold text-dark">{{ $jurusan->nama_jurusan }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-{{ $jurusan->akreditasi == 'A' ? 'success' : ($jurusan->akreditasi == 'B' ? 'primary' : 'warning') }} bg-opacity-10 text-{{ $jurusan->akreditasi == 'A' ? 'success' : ($jurusan->akreditasi == 'B' ? 'primary' : 'warning') }} px-3 py-2 rounded-pill fw-bold border border-{{ $jurusan->akreditasi == 'A' ? 'success' : ($jurusan->akreditasi == 'B' ? 'primary' : 'warning') }} border-opacity-25">
                            {{ $jurusan->akreditasi }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('jurusans.edit', $jurusan->id_jurusan) }}" class="btn btn-sm btn-light text-primary rounded-pill px-3 shadow-sm me-1 hover-elevate">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('jurusans.destroy', $jurusan->id_jurusan) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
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
                    <td colspan="4" class="text-center py-5 text-muted">
                        <div class="bg-light rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-inbox text-secondary fs-1"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Data Kosong</h5>
                        <p>Belum ada data jurusan yang ditambahkan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
