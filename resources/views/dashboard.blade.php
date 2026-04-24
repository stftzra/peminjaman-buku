@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">📚 Dashboard Perpustakaan</h2>
        <span class="text-muted">{{ now()->format('d F Y') }}</span>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1">Total Anggota</h6>
                        <h2 class="fw-bold mb-0 text-primary">{{ $stats['totalAnggota'] }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-4">
                        <i class="bi bi-people-fill text-primary fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1">Total Buku</h6>
                        <h2 class="fw-bold mb-0 text-success">{{ $stats['totalBuku'] }}</h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-4">
                        <i class="bi bi-journal-bookmark-fill text-success fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1">Total Stok</h6>
                        <h2 class="fw-bold mb-0 text-info">{{ $stats['totalStok'] }}</h2>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-4">
                        <i class="bi bi-box-seam text-info fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1">Belum Disetujui</h6>
                        <h2 class="fw-bold mb-0 text-warning">{{ $stats['pending'] }}</h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-4">
                        <i class="bi bi-clock text-warning fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1">Sedang Dipinjam</h6>
                        <h2 class="fw-bold mb-0 text-primary">{{ $stats['dipinjam'] }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-4">
                        <i class="bi bi-book text-primary fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1">Menunggu Pengembalian</h6>
                        <h2 class="fw-bold mb-0 text-info">{{ $stats['return_requested'] }}</h2>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-4">
                        <i class="bi bi-arrow-return-left text-info fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1">Terlambat</h6>
                        <h2 class="fw-bold mb-0 text-danger">{{ $stats['terlambat'] }}</h2>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded-4">
                        <i class="bi bi-exclamation-triangle text-danger fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1">Total Denda</h6>
                        <h2 class="fw-bold mb-0 text-danger">Rp {{ number_format($stats['totalDenda'],0,',','.') }}</h2>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded-4">
                        <i class="bi bi-wallet2 text-danger fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Grafik Peminjaman per Bulan</h5>
                <div style="height: 350px;">
                    <canvas id="chartPeminjaman"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartPeminjaman').getContext('2d');
    
    // Membuat gradient warna untuk bar
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(67, 97, 238, 0.8)');
    gradient.addColorStop(1, 'rgba(67, 97, 238, 0.1)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData->pluck('bulan')) !!},
            datasets: [{
                label: 'Total Peminjaman',
                data: {!! json_encode($chartData->pluck('total')) !!},
                backgroundColor: gradient,
                borderColor: '#4361ee',
                borderWidth: 2,
                borderRadius: 8, // Bikin ujung batang grafik membulat
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // Sembunyikan label dataset karena sudah ada judul card
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endsection