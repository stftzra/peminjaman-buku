@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">Detail Buku</h2>
        <a href="{{ route('user.books') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Buku
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                @if($buku->cover_url)
                    <img src="{{ $buku->cover_url }}" class="card-img-top" 
                         style="height: 400px; object-fit: cover;" alt="{{ $buku->judul }}">
                @else
                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light" 
                         style="height: 400px;">
                        <i class="bi bi-book text-muted" style="font-size: 5rem;"></i>
                    </div>
                @endif
                <div class="card-body text-center">
                    <span class="badge 
                        @if($buku->status == 'available') bg-success
                        @elseif($buku->status == 'borrowed') bg-warning
                        @else bg-danger @endif fs-6">
                        {{ ucfirst($buku->status) }}
                    </span>
                    <h4 class="mt-2">Stok Tersedia: {{ $availableStock }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title fw-bold">{{ $buku->judul }}</h3>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Pengarang:</strong></td>
                                    <td>{{ $buku->pengarang ?? 'Tidak diketahui' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Penerbit:</strong></td>
                                    <td>{{ $buku->penerbit ?? 'Tidak diketahui' }}</td>
                                </tr>
                                @if($buku->isbn)
                                <tr>
                                    <td><strong>ISBN:</strong></td>
                                    <td>{{ $buku->isbn }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Lokasi:</strong></td>
                                    <td>{{ $buku->lokasi ?? 'Tidak diketahui' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Stok Total:</strong></td>
                                    <td>{{ $buku->stock ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Sedang Dipinjam:</strong></td>
                                    <td>{{ $borrowedCount }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Dipinjam Total:</strong></td>
                                    <td>{{ $buku->borrowed_count ?? 0 }} kali</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            @if($buku->description)
                                <h5 class="fw-bold">Deskripsi:</h5>
                                <p>{{ $buku->description }}</p>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-12">
                            <h5 class="fw-bold">Aksi:</h5>
                            
                            @if($buku->isAvailable())
                                <form action="{{ route('user.transactions.store') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-book"></i> Pinjam Buku Ini
                                    </button>
                                </form>
                                <div class="alert alert-info mt-3">
                                    <i class="bi bi-info-circle"></i>
                                    <strong>Informasi Peminjaman:</strong><br>
                                    - Masa peminjaman: 7 hari<br>
                                    - Denda: Rp 5.000/hari jika terlambat<br>
                                    - Maksimal 3 buku per user
                                </div>
                            @else
                                <button class="btn btn-secondary btn-lg" disabled>
                                    <i class="bi bi-x-circle"></i> Buku Tidak Tersedia
                                </button>
                                <div class="alert alert-warning mt-3">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    <strong>Alasan:</strong><br>
                                    @if($buku->stock <= 0)
                                        Stok buku habis
                                    @elseif($buku->status == 'borrowed')
                                        Semua stok sedang dipinjam
                                    @else
                                        Buku sedang tidak tersedia untuk dipinjam
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Books (Optional) -->
    @if(true) <!-- You can add related books logic here -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Buku Lainnya</h5>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" 
                                     style="height: 150px;">
                                    <i class="bi bi-book text-muted fs-1"></i>
                                </div>
                                <div class="card-body p-3">
                                    <h6 class="card-title small">Contoh Buku 1</h6>
                                    <p class="card-text small text-muted">Pengarang Contoh</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" 
                                     style="height: 150px;">
                                    <i class="bi bi-book text-muted fs-1"></i>
                                </div>
                                <div class="card-body p-3">
                                    <h6 class="card-title small">Contoh Buku 2</h6>
                                    <p class="card-text small text-muted">Pengarang Contoh</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" 
                                     style="height: 150px;">
                                    <i class="bi bi-book text-muted fs-1"></i>
                                </div>
                                <div class="card-body p-3">
                                    <h6 class="card-title small">Contoh Buku 3</h6>
                                    <p class="card-text small text-muted">Pengarang Contoh</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" 
                                     style="height: 150px;">
                                    <i class="bi bi-book text-muted fs-1"></i>
                                </div>
                                <div class="card-body p-3">
                                    <h6 class="card-title small">Contoh Buku 4</h6>
                                    <p class="card-text small text-muted">Pengarang Contoh</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
