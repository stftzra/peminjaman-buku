@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold text-gray-900 mb-0">Detail Buku</h1>
            <a href="{{ route('user.books') }}" class="inline-flex items-center px-4 py-2 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i> Kembali ke Daftar Buku
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                @if($buku->cover_url)
                    <img src="{{ $buku->cover_url }}" class="w-full" 
                         style="height: 400px; object-fit: cover;" alt="{{ $buku->judul }}">
                @else
                    <div class="w-full flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-600" 
                         style="height: 400px;">
                        <i class="bi bi-book text-white" style="font-size: 5rem;"></i>
                    </div>
                @endif
                <div class="p-6 text-center">
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
                        @if($buku->status == 'available') bg-green-100 text-green-700
                        @elseif($buku->status == 'borrowed') bg-amber-100 text-amber-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ ucfirst($buku->status) }}
                    </span>
                    <h4 class="mt-3 text-lg font-bold text-gray-900">Stok Tersedia: {{ $availableStock }}</h4>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">{{ $buku->judul }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <span class="text-gray-500 w-32 flex-shrink-0">Pengarang:</span>
                                <span class="text-gray-900 font-medium">{{ $buku->pengarang ?? 'Tidak diketahui' }}</span>
                            </div>
                            <div class="flex items-start">
                                <span class="text-gray-500 w-32 flex-shrink-0">Penerbit:</span>
                                <span class="text-gray-900 font-medium">{{ $buku->penerbit ?? 'Tidak diketahui' }}</span>
                            </div>
                            @if($buku->isbn)
                            <div class="flex items-start">
                                <span class="text-gray-500 w-32 flex-shrink-0">ISBN:</span>
                                <span class="text-gray-900 font-medium">{{ $buku->isbn }}</span>
                            </div>
                            @endif
                            <div class="flex items-start">
                                <span class="text-gray-500 w-32 flex-shrink-0">Lokasi:</span>
                                <span class="text-gray-900 font-medium">{{ $buku->lokasi ?? 'Tidak diketahui' }}</span>
                            </div>
                            <div class="flex items-start">
                                <span class="text-gray-500 w-32 flex-shrink-0">Stok Total:</span>
                                <span class="text-gray-900 font-medium">{{ $buku->stock ?? 0 }}</span>
                            </div>
                            <div class="flex items-start">
                                <span class="text-gray-500 w-32 flex-shrink-0">Sedang Dipinjam:</span>
                                <span class="text-gray-900 font-medium">{{ $borrowedCount }}</span>
                            </div>
                            <div class="flex items-start">
                                <span class="text-gray-500 w-32 flex-shrink-0">Dipinjam Total:</span>
                                <span class="text-gray-900 font-medium">{{ $buku->borrowed_count ?? 0 }} kali</span>
                            </div>
                        </div>
                        <div>
                            @if($buku->description)
                                <h5 class="font-bold text-gray-900 mb-3">Deskripsi:</h5>
                                <p class="text-gray-600 leading-relaxed">{{ $buku->description }}</p>
                            @endif
                        </div>
                    </div>

                    <hr class="border-gray-200">

                    <div>
                        <h5 class="font-bold text-gray-900 mb-4">Aksi:</h5>
                        
                        @if($buku->isAvailable())
                            <form action="{{ route('user.transactions.store') }}" method="POST" class="inline-block">
                                @csrf
                                <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                <button type="submit" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                                    <i class="bi bi-book mr-2"></i> Pinjam Buku Ini
                                </button>
                            </form>
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl px-4 py-3 mt-4 border border-blue-100">
                                <p class="text-sm text-gray-700">
                                    <i class="bi bi-info-circle text-blue-600 mr-2"></i>
                                    <strong class="text-gray-900">Informasi Peminjaman:</strong><br>
                                    - Masa peminjaman: 7 hari<br>
                                    - Denda: Rp 5.000/hari jika terlambat<br>
                                    - Maksimal 3 buku per user
                                </p>
                            </div>
                        @else
                            <button class="inline-flex items-center px-8 py-4 bg-gray-200 text-gray-500 rounded-xl font-semibold cursor-not-allowed" disabled>
                                <i class="bi bi-x-circle mr-2"></i> Buku Tidak Tersedia
                            </button>
                            <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl px-4 py-3 mt-4 border border-amber-100">
                                <p class="text-sm text-gray-700">
                                    <i class="bi bi-exclamation-triangle text-amber-600 mr-2"></i>
                                    <strong class="text-gray-900">Alasan:</strong><br>
                                    @if($buku->stock <= 0)
                                        Stok buku habis
                                    @elseif($buku->status == 'borrowed')
                                        Semua stok sedang dipinjam
                                    @else
                                        Buku sedang tidak tersedia untuk dipinjam
                                    @endif
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
