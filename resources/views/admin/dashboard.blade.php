@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Admin</h1>
                <p class="text-gray-600">Selamat datang di panel administrasi perpustakaan</p>
            </div>
            <div class="flex items-center space-x-2 text-sm text-gray-500 mt-4 sm:mt-0">
                <i class="bi bi-calendar3"></i>
                <span>{{ now()->format('d F Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Anggota -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Anggota</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['totalAnggota'] }}</p>
                        <p class="text-sm text-gray-500">Registered users</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-3 rounded-xl shadow-lg">
                        <i class="bi bi-people-fill text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-2 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        </div>

        <!-- Total Buku -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Buku</p>
                        <p class="text-3xl font-bold text-green-600">{{ $stats['totalBuku'] }}</p>
                        <p class="text-sm text-gray-500">Judul buku</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-500 to-green-600 p-3 rounded-xl shadow-lg">
                        <i class="bi bi-journal-bookmark-fill text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-2 bg-gradient-to-r from-green-500 to-green-600"></div>
        </div>

        <!-- Total Stok -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Stok</p>
                        <p class="text-3xl font-bold text-cyan-600">{{ $stats['totalStok'] }}</p>
                        <p class="text-sm text-gray-500">Semua stok</p>
                    </div>
                    <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 p-3 rounded-xl shadow-lg">
                        <i class="bi bi-stack text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-2 bg-gradient-to-r from-cyan-500 to-cyan-600"></div>
        </div>

        <!-- Total Denda -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Denda</p>
                        <p class="text-3xl font-bold text-amber-600">Rp {{ number_format($stats['totalDenda'],0,',','.') }}</p>
                        <p class="text-sm text-gray-500">Belum dibayar</p>
                    </div>
                    <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-3 rounded-xl shadow-lg">
                        <i class="bi bi-wallet2 text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-2 bg-gradient-to-r from-amber-500 to-amber-600"></div>
        </div>
    </div>

    <!-- Activity Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Belum Disetujui -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Belum Disetujui</p>
                        <p class="text-3xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
                        <p class="text-sm text-gray-500">Menunggu approval</p>
                    </div>
                    <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-3 rounded-xl shadow-lg">
                        <i class="bi bi-clock text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-2 bg-gradient-to-r from-amber-500 to-amber-600"></div>
        </div>

        <!-- Sedang Dipinjam -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Sedang Dipinjam</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['dipinjam'] }}</p>
                        <p class="text-sm text-gray-500">Buku aktif</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-3 rounded-xl shadow-lg">
                        <i class="bi bi-book-fill text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-2 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        </div>

        <!-- Menunggu Pengembalian -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Menunggu Pengembalian</p>
                        <p class="text-3xl font-bold text-cyan-600">{{ $stats['returnRequested'] }}</p>
                        <p class="text-sm text-gray-500">Ajukan kembali</p>
                    <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 p-3 rounded-xl shadow-lg">
                        <i class="bi bi-arrow-return-left text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-2 bg-gradient-to-r from-cyan-500 to-cyan-600"></div>
        </div>

        <!-- Terlambat -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Terlambat</p>
                        <p class="text-3xl font-bold text-red-600">{{ $stats['terlambat'] }}</p>
                        <p class="text-sm text-gray-500">Perlu dikembalikan</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-500 to-red-600 p-3 rounded-xl shadow-lg">
                        <i class="bi bi-clock-history text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-2 bg-gradient-to-r from-red-500 to-red-600"></div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="bg-gradient-to-br from-white to-blue-50 rounded-2xl shadow-lg border border-blue-100 overflow-hidden">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 flex items-center">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-2 rounded-lg mr-3">
                                <i class="bi bi-bar-chart-fill text-white text-lg"></i>
                            </div>
                            Grafik Peminjaman per Bulan
                        </h3>
                        <div class="flex items-center space-x-2">
                            <div class="bg-blue-100 px-3 py-1 rounded-full">
                                <span class="text-sm font-medium text-blue-800">2024</span>
                            </div>
                            <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                                <i class="bi bi-three-dots"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Chart Stats -->
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $chartData->sum('total') }}</div>
                            <div class="text-sm text-gray-600">Total Peminjaman</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $chartData->max('total') }}</div>
                            <div class="text-sm text-gray-600">Tertinggi</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-amber-600">{{ round($chartData->avg('total'), 1) }}</div>
                            <div class="text-sm text-gray-600">Rata-rata</div>
                        </div>
                    </div>
                    
                    <div class="h-96 bg-white rounded-xl p-4 shadow-inner">
                        <canvas id="chartPeminjaman"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="bi bi-lightning text-blue-500 mr-2"></i>
                        Aksi Cepat
                    </h3>
                    <div class="space-y-3">
                        <a href="{{ route('admin.buku.create') }}" 
                           class="block w-full text-center px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-medium hover:from-blue-700 hover:to-indigo-700 transition-all transform hover:scale-105 shadow-lg">
                            <i class="bi bi-plus-lg mr-2"></i>
                            Tambah Buku Baru
                        </a>
                        <a href="{{ route('admin.users') }}" 
                           class="block w-full text-center px-4 py-3 bg-white border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="bi bi-people mr-2"></i>
                            Kelola User
                        </a>
                        <a href="{{ route('admin.transactions') }}" 
                           class="block w-full text-center px-4 py-3 bg-white border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="bi bi-arrow-left-right mr-2"></i>
                            Lihat Transaksi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Menu -->
    <div class="mt-8">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 p-2 rounded-lg mr-3">
                        <i class="bi bi-grid-3x3-gap text-white text-lg"></i>
                    </div>
                    Menu Cepat
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <a href="{{ route('admin.buku.index') }}" 
                       class="group bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-4 rounded-full mb-4 group-hover:scale-110 transition-transform">
                                <i class="bi bi-book text-white text-2xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-1">Kelola Buku</h4>
                            <p class="text-sm text-gray-600">Tambah dan edit buku</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.kategori.index') }}" 
                       class="group bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <div class="bg-gradient-to-r from-amber-500 to-orange-600 p-4 rounded-full mb-4 group-hover:scale-110 transition-transform">
                                <i class="bi bi-tags text-white text-2xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-1">Kategori</h4>
                            <p class="text-sm text-gray-600">Organisir kategori buku</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.users') }}" 
                       class="group bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-4 rounded-full mb-4 group-hover:scale-110 transition-transform">
                                <i class="bi bi-people text-white text-2xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-1">Kelola User</h4>
                            <p class="text-sm text-gray-600">Manajemen anggota</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.transactions') }}" 
                       class="group bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-4 rounded-full mb-4 group-hover:scale-110 transition-transform">
                                <i class="bi bi-arrow-left-right text-white text-2xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-1">Transaksi</h4>
                            <p class="text-sm text-gray-600">Peminjaman buku</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@if($chartData->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartPeminjaman').getContext('2d');
    
    // Create gradient for area fill
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(59, 130, 246, 0.8)');   // blue-500
    gradient.addColorStop(0.3, 'rgba(99, 102, 241, 0.6)'); // indigo-500
    gradient.addColorStop(0.6, 'rgba(139, 92, 246, 0.4)'); // violet-500
    gradient.addColorStop(1, 'rgba(236, 72, 153, 0.1)'); // pink-500
    
    // Create gradient for line
    const lineGradient = ctx.createLinearGradient(0, 0, 400, 0);
    lineGradient.addColorStop(0, '#3b82f6');  // blue-500
    lineGradient.addColorStop(0.5, '#6366f1'); // indigo-500
    lineGradient.addColorStop(1, '#8b5cf6');     // violet-500
    
    // Create shadow gradient
    const shadowGradient = ctx.createLinearGradient(0, 0, 0, 400);
    shadowGradient.addColorStop(0, 'rgba(59, 130, 246, 0.3)');
    shadowGradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData->pluck('bulan')) !!},
            datasets: [{
                label: 'Total Peminjaman',
                data: {!! json_encode($chartData->pluck('total')) !!},
                backgroundColor: gradient,
                borderColor: lineGradient,
                borderWidth: 4,
                fill: true,
                tension: 0.4,
                pointRadius: 8,
                pointHoverRadius: 10,
                pointBackgroundColor: '#fff',
                pointBorderColor: lineGradient,
                pointBorderWidth: 3,
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: lineGradient,
                pointHoverBorderWidth: 4,
                shadowColor: shadowGradient,
                shadowBlur: 10,
                shadowOffsetX: 0,
                shadowOffsetY: 4,
            }, {
                label: 'Trend',
                data: {!! json_encode($chartData->pluck('total')) !!},
                backgroundColor: 'transparent',
                borderColor: 'rgba(236, 72, 153, 0.8)',
                borderWidth: 2,
                fill: false,
                tension: 0.4,
                borderDash: [10, 5],
                pointRadius: 0,
                pointHoverRadius: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 2000,
                easing: 'easeInOutQuart',
                delay: (context) => {
                    let delay = 0;
                    if (context.type === 'data' && context.mode === 'default') {
                        delay = context.dataIndex * 150 + context.datasetIndex * 100;
                    }
                    return delay;
                },
                onProgress: function(animation) {
                    const progress = animation.currentStep / animation.numSteps;
                    const easeProgress = Math.sin(progress * Math.PI * 2) * 0.5 + 0.5;
                }
            },
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(17, 24, 39, 0.95)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Peminjaman: ' + context.parsed.y + ' buku';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: 'rgba(229, 231, 235, 0.5)',
                        borderDash: [5, 5],
                    },
                    ticks: {
                        color: '#6b7280',
                        font: {
                            size: 12,
                            weight: '500'
                        },
                        padding: 10,
                    }
                },
                x: {
                    grid: {
                        display: false,
                    },
                    ticks: {
                        color: '#6b7280',
                        font: {
                            size: 12,
                            weight: '500'
                        },
                        padding: 10,
                    }
                }
            }
        }
    });
</script>
@endif

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.bg-gradient-success {
    background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
}
.bg-gradient-danger {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}
.bg-gradient-warning {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
}
.bg-gradient-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>
@endsection
