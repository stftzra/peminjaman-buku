@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard User</h1>
                <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}!</p>
            </div>
            <div class="flex items-center bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-200">
                <i class="bi bi-calendar3 text-blue-600 mr-2"></i>
                <span class="text-gray-700 font-medium">{{ now()->format('d F Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Sedang Dipinjam -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Sedang Dipinjam</p>
                        <p class="text-4xl font-bold text-blue-600 mb-1">{{ $stats['active_borrowings'] }}</p>
                        <p class="text-gray-400 text-xs">Buku aktif</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-book-fill text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-blue-500 to-blue-600"></div>
        </div>

        <!-- Belum Disetujui -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Belum Disetujui</p>
                        <p class="text-4xl font-bold text-amber-600 mb-1">{{ $stats['pending_borrowings'] }}</p>
                        <p class="text-gray-400 text-xs">Menunggu admin</p>
                    </div>
                    <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-clock text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-amber-500 to-amber-600"></div>
        </div>

        <!-- Menunggu Pengembalian -->
        <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-lg hover:scale-105 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-1">Menunggu Pengembalian</p>
                        <p class="text-4xl font-bold text-cyan-600 mb-1">{{ $stats['return_requested'] }}</p>
                        <p class="text-gray-400 text-xs">Ajukan pengembalian</p>
                    </div>
                    <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-arrow-return-left text-white text-2xl"></i>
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
                        <p class="text-4xl font-bold text-red-600 mb-1">Rp {{ number_format($stats['total_fines'],0,',','.') }}</p>
                        <p class="text-gray-400 text-xs">Belum dibayar</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-500 to-red-600 p-4 rounded-2xl shadow-lg">
                        <i class="bi bi-wallet2 text-white text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="h-1.5 bg-gradient-to-r from-red-500 to-red-600"></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-2.5 rounded-xl mr-3 shadow-lg">
                            <i class="bi bi-book text-white"></i>
                        </div>
                        Buku Sedang Dipinjam
                    </h3>
                    @if($activeBorrowings->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left text-sm font-semibold text-gray-500 pb-3">Judul Buku</th>
                                        <th class="text-left text-sm font-semibold text-gray-500 pb-3">Tanggal Pinjam</th>
                                        <th class="text-left text-sm font-semibold text-gray-500 pb-3">Tenggat</th>
                                        <th class="text-left text-sm font-semibold text-gray-500 pb-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeBorrowings as $borrowing)
                                        <tr class="border-b border-gray-100 last:border-0">
                                            <td class="py-4">
                                                <div class="flex items-center">
                                                    <div class="bg-blue-100 rounded-full flex items-center justify-center mr-3" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="bi bi-book text-blue-600"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-bold text-gray-900">{{ $borrowing->buku->judul }}</div>
                                                        <div class="text-gray-500 text-sm">{{ $borrowing->buku->pengarang }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4">
                                                <div class="text-gray-900">{{ $borrowing->borrow_date->format('d M Y') }}</div>
                                                <div class="text-gray-500 text-sm">{{ $borrowing->borrow_date->format('H:i') }}</div>
                                            </td>
                                            <td class="py-4">
                                                <div class="{{ $borrowing->due_date < now() ? 'text-red-600 font-bold' : 'text-gray-900' }}">
                                                    {{ $borrowing->due_date->format('d M Y') }}
                                                </div>
                                                @if($borrowing->due_date < now())
                                                    <div class="text-red-600 text-sm">
                                                        <i class="bi bi-exclamation-triangle"></i> Terlambat
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="py-4">
                                                @if($borrowing->isOverdue())
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                                                        <i class="bi bi-exclamation-circle mr-1"></i>Terlambat
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                                                        <i class="bi bi-check-circle mr-1"></i>Aktif
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="bg-blue-100 rounded-full inline-flex items-center justify-center mb-4" 
                                 style="width: 80px; height: 80px;">
                                <i class="bi bi-book text-blue-600 text-3xl"></i>
                            </div>
                            <h5 class="text-gray-500 mb-2">Belum Ada Buku Dipinjam</h5>
                            <p class="text-gray-400 mb-4">Anda belum meminjam buku apapun saat ini</p>
                            <a href="{{ route('user.books') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                                <i class="bi bi-search mr-2"></i> Cari Buku
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-soft border border-gray-100">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-2 rounded-xl mr-3 shadow-lg">
                            <i class="bi bi-clock-history text-white"></i>
                        </div>
                        Transaksi Terakhir
                    </h3>
                    @if($recentTransactions->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentTransactions as $transaction)
                                <div class="flex justify-between items-start pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                                    <div class="flex-1">
                                        <h6 class="font-semibold text-gray-900 mb-1">{{ $transaction->buku->judul }}</h6>
                                        <p class="text-gray-500 text-sm">
                                            <i class="bi bi-calendar3 mr-1"></i>{{ $transaction->borrow_date->format('d M Y') }}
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
                                <i class="bi bi-list-ul mr-1"></i> Lihat Semua
                            </a>
                        </div>
                    @else
                        <div class="text-center py-6">
                            <div class="bg-gray-100 rounded-full inline-flex items-center justify-center mb-3" 
                                 style="width: 60px; height: 60px;">
                                <i class="bi bi-clock text-gray-400 text-2xl"></i>
                            </div>
                            <h6 class="text-gray-500 mb-2">Belum Ada Transaksi</h6>
                            <p class="text-gray-400 text-sm mb-3">Mulai pinjam buku untuk melihat riwayat</p>
                            <a href="{{ route('user.books') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl text-sm font-medium shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                                <i class="bi bi-search mr-1"></i> Cari Buku
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <div class="bg-gradient-to-br from-purple-500 to-pink-500 p-2.5 rounded-xl mr-3 shadow-lg">
                    <i class="bi bi-grid-3x3-gap text-white"></i>
                </div>
                Menu Cepat
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="{{ route('user.books') }}" 
                   class="block text-decoration-none group">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 text-center hover:shadow-xl hover:scale-105 transition-all duration-300 border border-blue-100 group-hover:border-blue-300">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full p-4 mb-4 mx-auto inline-flex shadow-lg" style="width: 60px; height: 60px;">
                            <i class="bi bi-search text-white text-xl"></i>
                        </div>
                        <h5 class="font-bold text-gray-900 mb-1">Cari Buku</h5>
                        <p class="text-gray-500 text-sm">Temukan buku yang ingin dipinjam</p>
                    </div>
                </a>
                
                <a href="{{ route('user.transactions') }}" 
                   class="block text-decoration-none group">
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 text-center hover:shadow-xl hover:scale-105 transition-all duration-300 border border-green-100 group-hover:border-green-300">
                        <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-full p-4 mb-4 mx-auto inline-flex shadow-lg" style="width: 60px; height: 60px;">
                            <i class="bi bi-list-ul text-white text-xl"></i>
                        </div>
                        <h5 class="font-bold text-gray-900 mb-1">Riwayat</h5>
                        <p class="text-gray-500 text-sm">Lihat semua peminjaman</p>
                    </div>
                </a>
                
                <a href="{{ route('user.profile') }}" 
                   class="block text-decoration-none group">
                    <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-6 text-center hover:shadow-xl hover:scale-105 transition-all duration-300 border border-amber-100 group-hover:border-amber-300">
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-full p-4 mb-4 mx-auto inline-flex shadow-lg" style="width: 60px; height: 60px;">
                            <i class="bi bi-person text-white text-xl"></i>
                        </div>
                        <h5 class="font-bold text-gray-900 mb-1">Profile</h5>
                        <p class="text-gray-500 text-sm">Kelola informasi akun</p>
                    </div>
                </a>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-decoration-none group">
                        <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-2xl p-6 text-center hover:shadow-xl hover:scale-105 transition-all duration-300 border border-red-100 group-hover:border-red-300">
                            <div class="bg-gradient-to-br from-red-500 to-rose-600 rounded-full p-4 mb-4 mx-auto inline-flex shadow-lg" style="width: 60px; height: 60px;">
                                <i class="bi bi-box-arrow-right text-white text-xl"></i>
                            </div>
                            <h5 class="font-bold text-gray-900 mb-1">Logout</h5>
                            <p class="text-gray-500 text-sm">Keluar dari sistem</p>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
