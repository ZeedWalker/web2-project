@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold mb-0 text-dark">Dashboard</h2>
            <div class="text-muted fw-medium"><i class="bi bi-calendar3 me-2"></i>{{ date('l, d F Y') }}</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card bg-primary text-white overflow-hidden position-relative mb-4 border-0 shadow-sm rounded-4">
            <!-- Decorative circle -->
            <div class="position-absolute" style="width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; top: -100px; right: -50px;"></div>
            <div class="position-absolute" style="width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%; bottom: -50px; left: 10%;"></div>
            
            <div class="card-body p-5 position-relative z-1">
                <h2 class="fw-bold mb-3 text-white">Selamat datang kembali, {{ auth()->user()->name }}! 👋</h2>
                <p class="fs-5 text-white-50 mb-4" style="max-width: 600px;">Senang melihat Anda kembali di Sistem Informasi Akademik. Anda dapat mengelola seluruh data mahasiswa, matakuliah, dan program studi secara terpusat melalui panel navigasi di atas.</p>
                <div class="d-inline-flex align-items-center bg-white bg-opacity-25 rounded-pill px-4 py-2 border border-white border-opacity-25">
                    <i class="bi bi-envelope-fill me-2"></i>
                    <span class="fw-medium">{{ auth()->user()->email }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3 Kartu Ringkasan (Statistik) -->
<div class="row mb-4">
    <!-- Total Jurusan -->
    <div class="col-md-4 mb-4 mb-md-0">
        <div class="card h-100 border-0 shadow-sm rounded-4 hover-elevate">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                    <i class="bi bi-buildings fs-1"></i>
                </div>
                <div>
                    <h6 class="text-muted fw-semibold mb-1 text-uppercase tracking-wide" style="font-size: 0.85rem; letter-spacing: 0.5px;">Total Jurusan</h6>
                    <h2 class="fw-bold mb-0 text-dark">{{ $totalJurusan }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Mahasiswa -->
    <div class="col-md-4 mb-4 mb-md-0">
        <div class="card h-100 border-0 shadow-sm rounded-4 hover-elevate">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                    <i class="bi bi-people fs-1"></i>
                </div>
                <div>
                    <h6 class="text-muted fw-semibold mb-1 text-uppercase tracking-wide" style="font-size: 0.85rem; letter-spacing: 0.5px;">Total Mahasiswa</h6>
                    <h2 class="fw-bold mb-0 text-dark">{{ $totalMahasiswa }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Matakuliah -->
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4 hover-elevate">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                    <i class="bi bi-book fs-1"></i>
                </div>
                <div>
                    <h6 class="text-muted fw-semibold mb-1 text-uppercase tracking-wide" style="font-size: 0.85rem; letter-spacing: 0.5px;">Total Matakuliah</h6>
                    <h2 class="fw-bold mb-0 text-dark">{{ $totalMatakuliah }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Ringkasan -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-4 border-bottom-0">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-bar-chart-steps text-primary me-2"></i>Status Sistem Akademik</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3" width="40%">Modul Sistem</th>
                                <th class="py-3" width="30%">Jumlah Data</th>
                                <th class="py-3 text-center" width="30%">Status</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                                            <i class="bi bi-buildings"></i>
                                        </div>
                                        <span class="fw-semibold text-dark">Data Jurusan / Program Studi</span>
                                    </div>
                                </td>
                                <td class="py-3 fw-bold text-dark">{{ $totalJurusan }} Entri</td>
                                <td class="py-3 text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-medium">
                                        <i class="bi bi-check-circle me-1"></i> Active
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 text-success rounded p-2 me-3">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <span class="fw-semibold text-dark">Data Mahasiswa</span>
                                    </div>
                                </td>
                                <td class="py-3 fw-bold text-dark">{{ $totalMahasiswa }} Entri</td>
                                <td class="py-3 text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-medium">
                                        <i class="bi bi-check-circle me-1"></i> Active
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning bg-opacity-10 text-warning rounded p-2 me-3">
                                            <i class="bi bi-book"></i>
                                        </div>
                                        <span class="fw-semibold text-dark">Data Matakuliah</span>
                                    </div>
                                </td>
                                <td class="py-3 fw-bold text-dark">{{ $totalMatakuliah }} Entri</td>
                                <td class="py-3 text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-medium">
                                        <i class="bi bi-check-circle me-1"></i> Active
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
