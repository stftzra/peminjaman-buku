@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Cari Buku</h2>
            <p class="text-muted mb-0">Temukan buku yang ingin Anda pinjam</p>
        </div>
        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Search dan Filter (Pencarian untuk Kondisi Tertentu) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('user.books') }}">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-primary border-0">
                                <i class="bi bi-search text-white"></i>
                            </span>
                            <input type="text" class="form-control border-0 shadow-sm" name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Cari buku berdasarkan judul, pengarang, ISBN, penerbit, lokasi...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select form-select-lg shadow-sm" name="kategori">
                            <option value="">Semua Penerbit</option>
                            <option value="Gramedia" {{ request('kategori') == 'Gramedia' ? 'selected' : '' }}>Gramedia</option>
                            <option value="Erlangga" {{ request('kategori') == 'Erlangga' ? 'selected' : '' }}>Erlangga</option>
                            <option value="Andi" {{ request('kategori') == 'Andi' ? 'selected' : '' }}>Andi</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <select class="form-select form-select-lg shadow-sm" name="status">
                            <option value="">Semua Status</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill me-2">
                            <i class="bi bi-search me-2"></i> Cari
                        </button>
                        <a href="{{ route('user.books') }}" class="btn btn-outline-secondary btn-lg rounded-pill">
                            <i class="bi bi-arrow-clockwise me-2"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Count -->
    @if(request('search') || request('kategori') || request('status'))
        <div class="alert alert-info border-0 rounded-4 mb-4">
            <i class="bi bi-info-circle me-2"></i>
            Ditemukan <strong>{{ $books->count() }}</strong> buku dari total <strong>{{ $books->total() }}</strong> buku
            @if(request('search'))
                untuk kata kunci "<strong>{{ request('search') }}</strong>"
            @endif
        </div>
    @endif

    <!-- Books Grid -->
    @if($books->count() > 0)
        <div class="row g-4">
            @foreach($books as $buku)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden hover-lift">
                        <!-- Book Cover -->
                        <div class="position-relative" style="height: 250px;">
                            @if($buku->cover_url)
                                <img src="{{ $buku->cover_url }}" class="card-img-top w-100 h-100" 
                                     style="object-fit: cover;" alt="{{ $buku->judul }}">
                            @else
                                <div class="card-img-top w-100 h-100 d-flex align-items-center justify-content-center bg-gradient-primary">
                                    <i class="bi bi-book text-white" style="font-size: 4rem;"></i>
                                </div>
                            @endif
                            
                            <!-- Stock Badge -->
                            <div class="position-absolute top-2 end-2">
                                @if($buku->stock > 0)
                                    <span class="badge bg-success bg-opacity-90 text-white rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle me-1"></i>Tersedia ({{ $buku->stock }})
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-90 text-white rounded-pill px-3 py-2">
                                        <i class="bi bi-x-circle me-1"></i>Habis
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Book Info -->
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="card-title fw-bold text-dark mb-3">{{ $buku->judul }}</h5>
                            
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-person text-primary me-2"></i>
                                    <span class="text-muted">{{ $buku->pengarang ?? 'Tidak diketahui' }}</span>
                                </div>
                                @if($buku->penerbit)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-building text-primary me-2"></i>
                                        <span class="text-muted">{{ $buku->penerbit }}</span>
                                    </div>
                                @endif
                                @if($buku->lokasi)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-geo-alt text-primary me-2"></i>
                                        <span class="text-muted">{{ $buku->lokasi }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            @if($buku->description)
                                <p class="card-text text-muted small mb-3">
                                    {{ \Illuminate\Support\Str::limit($buku->description, 80) }}
                                </p>
                            @endif
                            
                            <!-- Action Buttons -->
                            <div class="mt-auto">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('user.books.show', $buku) }}" 
                                       class="btn btn-outline-primary rounded-pill">
                                        <i class="bi bi-eye me-2"></i> Lihat Detail
                                    </a>
                                    @if($buku->stock > 0)
                                        <form action="{{ route('user.transactions.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                            <button type="submit" class="btn btn-primary rounded-pill w-100">
                                                <i class="bi bi-book me-2"></i> Pinjam Sekarang
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary rounded-pill w-100" disabled>
                                            <i class="bi bi-x-circle me-2"></i> Tidak Tersedia
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $books->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                 style="width: 120px; height: 120px;">
                <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
            </div>
            <h3 class="text-muted mb-3">Tidak ada buku ditemukan</h3>
            <p class="text-muted mb-4">
                @if(request('search') || request('kategori') || request('status'))
                    Coba kata kunci pencarian yang berbeda atau reset filter
                @else
                    Belum ada buku yang tersedia di perpustakaan
                @endif
            </p>
            <a href="{{ route('user.books') }}" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-arrow-clockwise me-2"></i> Reset Filter
            </a>
        </div>
    @endif
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.hover-lift {
    transition: all 0.3s ease;
}
.hover-lift:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
</style>
@endsection
