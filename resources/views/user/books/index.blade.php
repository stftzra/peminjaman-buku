@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Cari Buku</h1>
                <p class="text-gray-600">Temukan buku yang ingin Anda pinjam</p>
            </div>
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center px-4 py-2 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Search dan Filter -->
    <div class="bg-white rounded-2xl shadow-soft border border-gray-100 mb-6">
        <div class="p-6">
            <form method="GET" action="{{ route('user.books') }}">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div class="md:col-span-2">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-search text-gray-400"></i>
                            </div>
                            <input type="text" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all" 
                                   name="search" value="{{ request('search') }}" 
                                   placeholder="Cari buku berdasarkan judul, pengarang, ISBN, penerbit, lokasi...">
                        </div>
                    </div>
                    <div>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all appearance-none bg-white" name="kategori">
                            <option value="">Semua Penerbit</option>
                            <option value="Gramedia" {{ request('kategori') == 'Gramedia' ? 'selected' : '' }}>Gramedia</option>
                            <option value="Erlangga" {{ request('kategori') == 'Erlangga' ? 'selected' : '' }}>Erlangga</option>
                            <option value="Andi" {{ request('kategori') == 'Andi' ? 'selected' : '' }}>Andi</option>
                        </select>
                    </div>
                    <div>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all appearance-none bg-white" name="status">
                            <option value="">Semua Status</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                        <i class="bi bi-search mr-2"></i> Cari
                    </button>
                    <a href="{{ route('user.books') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-200 rounded-xl font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="bi bi-arrow-clockwise mr-2"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Count -->
    @if(request('search') || request('kategori') || request('status'))
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl px-4 py-3 mb-6 border border-blue-100">
            <p class="text-sm text-gray-700">
                <i class="bi bi-info-circle text-blue-600 mr-2"></i>
                Ditemukan <strong class="text-gray-900">{{ $books->count() }}</strong> buku dari total <strong class="text-gray-900">{{ $books->total() }}</strong> buku
                @if(request('search'))
                    untuk kata kunci "<strong class="text-gray-900">{{ request('search') }}</strong>"
                @endif
            </p>
        </div>
    @endif

    <!-- Books Grid -->
    @if($books->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($books as $buku)
                <div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-xl hover:scale-105 transition-all duration-300">
                    <!-- Book Cover -->
                    <div class="relative" style="height: 250px;">
                        @if($buku->cover_url)
                            <img src="{{ $buku->cover_url }}" class="w-full h-full object-cover" alt="{{ $buku->judul }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-600">
                                <i class="bi bi-book text-white" style="font-size: 4rem;"></i>
                            </div>
                        @endif
                        
                        <!-- Stock Badge -->
                        <div class="absolute top-3 right-3">
                            @if($buku->stock > 0)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-green-500 text-white shadow-lg">
                                    <i class="bi bi-check-circle mr-1"></i>Tersedia ({{ $buku->stock }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-red-500 text-white shadow-lg">
                                    <i class="bi bi-x-circle mr-1"></i>Habis
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Book Info -->
                    <div class="p-5 flex flex-col">
                        <h5 class="font-bold text-gray-900 mb-3 text-lg">{{ $buku->judul }}</h5>
                        
                        <div class="mb-4 space-y-2">
                            <div class="flex items-center">
                                <i class="bi bi-person text-blue-600 mr-2"></i>
                                <span class="text-gray-600 text-sm">{{ $buku->pengarang ?? 'Tidak diketahui' }}</span>
                            </div>
                            @if($buku->penerbit)
                                <div class="flex items-center">
                                    <i class="bi bi-building text-blue-600 mr-2"></i>
                                    <span class="text-gray-600 text-sm">{{ $buku->penerbit }}</span>
                                </div>
                            @endif
                            @if($buku->lokasi)
                                <div class="flex items-center">
                                    <i class="bi bi-geo-alt text-blue-600 mr-2"></i>
                                    <span class="text-gray-600 text-sm">{{ $buku->lokasi }}</span>
                                </div>
                            @endif
                        </div>
                        
                        @if($buku->description)
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                                {{ \Illuminate\Support\Str::limit($buku->description, 80) }}
                            </p>
                        @endif
                        
                        <!-- Action Buttons -->
                        <div class="mt-auto space-y-3">
                            <a href="{{ route('user.books.show', $buku) }}" 
                               class="block w-full text-center py-3 border-2 border-blue-200 rounded-xl font-semibold text-blue-600 hover:bg-blue-50 transition-colors">
                                <i class="bi bi-eye mr-2"></i> Lihat Detail
                            </a>
                            @if($buku->stock > 0)
                                <form action="{{ route('user.transactions.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                                        <i class="bi bi-book mr-2"></i> Pinjam Sekarang
                                    </button>
                                </form>
                            @else
                                <button class="w-full py-3 bg-gray-200 text-gray-500 rounded-xl font-semibold cursor-not-allowed" disabled>
                                    <i class="bi bi-x-circle mr-2"></i> Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-8">
            {{ $books->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <div class="bg-gray-100 rounded-full inline-flex items-center justify-center mb-6" 
                 style="width: 120px; height: 120px;">
                <i class="bi bi-search text-gray-400" style="font-size: 3rem;"></i>
            </div>
            <h3 class="text-gray-500 mb-3 text-xl">Tidak ada buku ditemukan</h3>
            <p class="text-gray-400 mb-6">
                @if(request('search') || request('kategori') || request('status'))
                    Coba kata kunci pencarian yang berbeda atau reset filter
                @else
                    Belum ada buku yang tersedia di perpustakaan
                @endif
            </p>
            <a href="{{ route('user.books') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                <i class="bi bi-arrow-clockwise mr-2"></i> Reset Filter
            </a>
        </div>
    @endif
</div>
@endsection
