@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Admin</h1>
                <p class="text-gray-600">Selamat datang di panel administrasi perpustakaan</p>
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

    <!-- Activity Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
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
                        <p class="text-4xl font-bold text-cyan-600 mb-1">{{ $stats['returnRequested'] }}</p>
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
    </div>

    <!-- Chart Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-2.5 rounded-xl mr-3 shadow-lg">
                                <i class="bi bi-bar-chart-fill text-white"></i>
                            </div>
                            Grafik Peminjaman per Bulan
                        </h3>
                        <div class="bg-gradient-to-r from-blue-100 to-indigo-100 px-5 py-2 rounded-full border border-blue-200">
                            <span class="text-sm font-bold text-blue-700">2024</span>
                        </div>
                    </div>
                    
                    <!-- Chart Stats -->
                    <div class="grid grid-cols-3 gap-6 mb-6">
                        <div class="text-center bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                            <div class="text-3xl font-bold text-blue-600">{{ $chartData->sum('total') }}</div>
                            <div class="text-gray-600 text-sm font-medium">Total Peminjaman</div>
                        </div>
                        <div class="text-center bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-4 border border-green-100">
                            <div class="text-3xl font-bold text-green-600">{{ $chartData->max('total') }}</div>
                            <div class="text-gray-600 text-sm font-medium">Tertinggi</div>
                        </div>
                        <div class="text-center bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-4 border border-amber-100">
                            <div class="text-3xl font-bold text-amber-600">{{ round($chartData->avg('total'), 1) }}</div>
                            <div class="text-gray-600 text-sm font-medium">Rata-rata</div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-slate-50 to-blue-50 rounded-2xl p-6 shadow-inner" style="height: 400px;">
                        <canvas id="chartPeminjaman"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-soft border border-gray-100 h-full">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-2 rounded-xl mr-3 shadow-lg">
                            <i class="bi bi-lightning text-white"></i>
                        </div>
                        Aksi Cepat
                    </h3>
                    <div class="space-y-4">
                        <a href="{{ route('admin.buku.create') }}" 
                           class="block w-full text-center py-4 px-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                            <i class="bi bi-plus-lg mr-2"></i>
                            Tambah Buku Baru
                        </a>
                        <a href="{{ route('admin.users') }}" 
                           class="block w-full text-center py-4 px-4 border-2 border-gray-200 rounded-xl font-semibold hover:bg-gray-50 hover:border-gray-300 transition-all duration-300">
                            <i class="bi bi-people mr-2"></i>
                            Kelola User
                        </a>
                        <a href="{{ route('admin.transactions') }}" 
                           class="block w-full text-center py-4 px-4 border-2 border-gray-200 rounded-xl font-semibold hover:bg-gray-50 hover:border-gray-300 transition-all duration-300">
                            <i class="bi bi-arrow-left-right mr-2"></i>
                            Lihat Transaksi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Menu -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <div class="bg-gradient-to-br from-purple-500 to-pink-500 p-2.5 rounded-xl mr-3 shadow-lg">
                    <i class="bi bi-grid-3x3-gap text-white"></i>
                </div>
                Menu Cepat
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="{{ route('admin.buku.index') }}" 
                   class="block text-decoration-none group">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 text-center hover:shadow-xl hover:scale-105 transition-all duration-300 border border-blue-100 group-hover:border-blue-300">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full p-4 mb-4 mx-auto inline-flex shadow-lg" style="width: 70px; height: 70px;">
                            <i class="bi bi-book text-white text-2xl"></i>
                        </div>
                        <h5 class="font-bold text-gray-900 mb-1">Kelola Buku</h5>
                        <p class="text-gray-500 text-sm">Tambah dan edit buku</p>
                    </div>
                </a>
                
                <a href="{{ route('admin.kategori.index') }}" 
                   class="block text-decoration-none group">
                    <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-6 text-center hover:shadow-xl hover:scale-105 transition-all duration-300 border border-amber-100 group-hover:border-amber-300">
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-full p-4 mb-4 mx-auto inline-flex shadow-lg" style="width: 70px; height: 70px;">
                            <i class="bi bi-tags text-white text-2xl"></i>
                        </div>
                        <h5 class="font-bold text-gray-900 mb-1">Kategori</h5>
                        <p class="text-gray-500 text-sm">Organisir kategori buku</p>
                    </div>
                </a>
                
                <a href="{{ route('admin.users') }}" 
                   class="block text-decoration-none group">
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 text-center hover:shadow-xl hover:scale-105 transition-all duration-300 border border-green-100 group-hover:border-green-300">
                        <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-full p-4 mb-4 mx-auto inline-flex shadow-lg" style="width: 70px; height: 70px;">
                            <i class="bi bi-people text-white text-2xl"></i>
                        </div>
                        <h5 class="font-bold text-gray-900 mb-1">Kelola User</h5>
                        <p class="text-gray-500 text-sm">Manajemen anggota</p>
                    </div>
                </a>
                
                <a href="{{ route('admin.transactions') }}" 
                   class="block text-decoration-none group">
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 text-center hover:shadow-xl hover:scale-105 transition-all duration-300 border border-purple-100 group-hover:border-purple-300">
                        <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-full p-4 mb-4 mx-auto inline-flex shadow-lg" style="width: 70px; height: 70px;">
                            <i class="bi bi-arrow-left-right text-white text-2xl"></i>
                        </div>
                        <h5 class="font-bold text-gray-900 mb-1">Transaksi</h5>
                        <p class="text-gray-500 text-sm">Peminjaman buku</p>
                    </div>
                </a>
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
