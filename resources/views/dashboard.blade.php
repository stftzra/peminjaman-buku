@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">📚 Dashboard Perpustakaan</h1>
                <p class="text-gray-600">Selamat datang di sistem perpustakaan</p>
            </div>
            <div class="flex items-center bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-200">
                <i class="bi bi-calendar3 text-blue-600 mr-2"></i>
                <span class="text-gray-700 font-medium">{{ now()->format('d F Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Anggota -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Total Anggota</p>
                        <p class="text-4xl font-bold text-blue-600 mb-1">{{ $stats['totalAnggota'] }}</p>
                        <p class="text-gray-400 text-xs">Registered users</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-people-fill text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        </div>

        <!-- Total Buku -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Total Buku</p>
                        <p class="text-4xl font-bold text-green-600 mb-1">{{ $stats['totalBuku'] }}</p>
                        <p class="text-gray-400 text-xs">Judul buku</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-500 to-green-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-journal-bookmark-fill text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-green-500 to-green-600"></div>
        </div>

        <!-- Total Stok -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Total Stok</p>
                        <p class="text-4xl font-bold text-cyan-600 mb-1">{{ $stats['totalStok'] }}</p>
                        <p class="text-gray-400 text-xs">Semua stok</p>
                    </div>
                    <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-stack text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-cyan-500 to-cyan-600"></div>
        </div>

        <!-- Belum Disetujui -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Belum Disetujui</p>
                        <p class="text-4xl font-bold text-amber-600 mb-1">{{ $stats['pending'] }}</p>
                        <p class="text-gray-400 text-xs">Menunggu approval</p>
                    </div>
                    <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-clock text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-amber-500 to-amber-600"></div>
        </div>

        <!-- Sedang Dipinjam -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Sedang Dipinjam</p>
                        <p class="text-4xl font-bold text-blue-600 mb-1">{{ $stats['dipinjam'] }}</p>
                        <p class="text-gray-400 text-xs">Buku aktif</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-book-fill text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        </div>

        <!-- Menunggu Pengembalian -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Menunggu Pengembalian</p>
                        <p class="text-4xl font-bold text-cyan-600 mb-1">{{ $stats['return_requested'] }}</p>
                        <p class="text-gray-400 text-xs">Ajukan kembali</p>
                    </div>
                    <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-arrow-return-left text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-cyan-500 to-cyan-600"></div>
        </div>

        <!-- Terlambat -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Terlambat</p>
                        <p class="text-4xl font-bold text-red-600 mb-1">{{ $stats['terlambat'] }}</p>
                        <p class="text-gray-400 text-xs">Perlu dikembalikan</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-500 to-red-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-clock-history text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-red-500 to-red-600"></div>
        </div>

        <!-- Total Denda -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Total Denda</p>
                        <p class="text-4xl font-bold text-amber-600 mb-1">Rp {{ number_format($stats['totalDenda'],0,',','.') }}</p>
                        <p class="text-gray-400 text-xs">Belum dibayar</p>
                    </div>
                    <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-wallet2 text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-amber-500 to-amber-600"></div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-2.5 rounded-xl mr-3 shadow-lg">
                        <i class="bi bi-bar-chart-fill text-white"></i>
                    </div>
                    Grafik Peminjaman per Bulan
                </h3>
            </div>
            
            <div class="bg-gradient-to-br from-slate-50 to-blue-50 rounded-2xl p-6 shadow-inner" style="height: 400px;">
                <canvas id="chartPeminjaman"></canvas>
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
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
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