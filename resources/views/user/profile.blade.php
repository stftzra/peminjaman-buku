@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Profile Saya</h1>
                <p class="text-gray-600">Kelola informasi akun Anda</p>
            </div>
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center px-4 py-2 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Information -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="p-6 text-center">
                    <!-- Avatar -->
                    <div class="mb-6">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4361ee&color=fff&size=150" 
                             class="rounded-full shadow-lg mx-auto" width="150" height="150" alt="Avatar">
                    </div>
                    
                    <!-- User Info -->
                    <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $user->name }}</h4>
                    <p class="text-gray-500 mb-4">{{ $user->email }}</p>
                    
                    <!-- Role Badge -->
                    <div class="mb-4">
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-blue-100 text-blue-700">
                            <i class="bi bi-person-circle mr-1"></i>{{ ucfirst($user->role) }}
                        </span>
                    </div>
                    
                    <!-- Member Since -->
                    <div class="text-gray-400 text-sm">
                        <i class="bi bi-calendar3 mr-1"></i>
                        Bergabung sejak {{ $user->created_at->format('d F Y') }}
                    </div>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="bg-white rounded-2xl shadow-soft border border-gray-100 mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-2 rounded-xl mr-3 shadow-lg">
                            <i class="bi bi-bar-chart text-white"></i>
                        </div>
                        Statistik Peminjaman
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Total Dipinjam</span>
                            <span class="font-bold text-blue-600">{{ $stats['total_borrowed'] }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Sedang Dipinjam</span>
                            <span class="font-bold text-green-600">{{ $stats['active_borrowings'] }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Terlambat</span>
                            <span class="font-bold text-red-600">{{ $stats['overdue_books'] }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Total Denda</span>
                            <span class="font-bold text-amber-600">Rp {{ number_format($stats['total_fines'],0,',','.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-2.5 rounded-xl mr-3 shadow-lg">
                            <i class="bi bi-pencil-square text-white"></i>
                        </div>
                        Edit Informasi Profile
                    </h3>
                    <form action="{{ route('user.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Nama Lengkap</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="bi bi-person text-gray-400"></i>
                                    </div>
                                    <input type="text" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all" 
                                           id="name" name="name" value="{{ $user->name }}" required>
                                </div>
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="bi bi-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all" 
                                           id="email" name="email" value="{{ $user->email }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl px-4 py-3 border border-blue-100">
                                <p class="text-sm text-gray-700">
                                    <i class="bi bi-info-circle text-blue-600 mr-2"></i>
                                    <strong class="text-gray-900">Informasi:</strong> Untuk mengubah password, silakan hubungi administrator.
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                                <i class="bi bi-check-circle mr-2"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('user.profile') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-200 rounded-xl font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                                <i class="bi bi-x-circle mr-2"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl shadow-soft border border-gray-100 mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-2 rounded-xl mr-3 shadow-lg">
                            <i class="bi bi-clock-history text-white"></i>
                        </div>
                        Aktivitas Terakhir
                    </h3>
                    @if($user->peminjamanTransactions()->count() > 0)
                        <div class="space-y-4">
                            @foreach($user->peminjamanTransactions()->latest()->take(5)->get() as $transaction)
                                <div class="flex justify-between items-start pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                                    <div class="flex-1">
                                        <h6 class="font-semibold text-gray-900 mb-1">{{ $transaction->buku->judul }}</h6>
                                        <p class="text-gray-500 text-sm">
                                            <i class="bi bi-calendar3 mr-1"></i>{{ $transaction->borrow_date->format('d M Y H:i') }}
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                        @if($transaction->status == 'borrowed') bg-blue-100 text-blue-700
                                        @elseif($transaction->status == 'returned') bg-green-100 text-green-700
                                        @elseif($transaction->status == 'pending') bg-amber-100 text-amber-700
                                        @else bg-red-100 text-red-700 @endif">
                                        @if($transaction->status == 'borrowed') Dipinjam
                                        @elseif($transaction->status == 'returned') Dikembalikan
                                        @elseif($transaction->status == 'pending') Menunggu
                                        @else {{ ucfirst($transaction->status) }}
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-4">
                            <a href="{{ route('user.transactions') }}" class="inline-flex items-center px-4 py-2 border-2 border-blue-200 rounded-xl text-sm font-medium text-blue-600 hover:bg-blue-50 transition-colors">
                                <i class="bi bi-list-ul mr-1"></i> Lihat Semua Riwayat
                            </a>
                        </div>
                    @else
                        <div class="text-center py-6">
                            <div class="bg-gray-100 rounded-full inline-flex items-center justify-center mb-3" 
                                 style="width: 60px; height: 60px;">
                                <i class="bi bi-clock text-gray-400 text-2xl"></i>
                            </div>
                            <h6 class="text-gray-500 mb-2">Belum Ada Aktivitas</h6>
                            <p class="text-gray-400 text-sm mb-3">Mulai pinjam buku untuk melihat aktivitas</p>
                            <a href="{{ route('user.books') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl text-sm font-medium shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                                <i class="bi bi-search mr-1"></i> Cari Buku
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
