@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">Detail Buku</h2>
        <div>
            <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
            <a href="{{ route('admin.buku.edit', $buku->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Edit Buku
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                @if($buku->cover_url)
                    <img src="{{ $buku->cover_url }}" class="card-img-top" 
                         style="height: 400px; object-fit: cover;" alt="{{ $buku->judul }}">
                @else
                    <div class="card-img-top d-flex align-items-center justify-content-center bg-gradient" 
                         style="height: 400px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="bi bi-book text-white" style="font-size: 5rem; opacity: 0.5;"></i>
                    </div>
                @endif
                <div class="card-body text-center">
                    <span class="badge 
                        @if($buku->status == 'available') bg-success
                        @elseif($buku->status == 'borrowed') bg-warning
                        @else bg-danger @endif fs-6">
                        {{ ucfirst($buku->status) }}
                    </span>
                    <h4 class="mt-2">Stok Tersedia: {{ $buku->stock ?? 0 }}</h4>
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
                                @if($buku->kategori)
                                <tr>
                                    <td><strong>Kategori:</strong></td>
                                    <td>
                                        <span class="badge" style="background-color: {{ $buku->kategori->warna }}20; color: {{ $buku->kategori->warna }}; border: 1px solid {{ $buku->kategori->warna }};">
                                            <i class="bi bi-tag-fill me-1"></i>{{ $buku->kategori->nama_kategori }}
                                        </span>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge 
                                            @if($buku->status == 'available') bg-success
                                            @elseif($buku->status == 'borrowed') bg-warning
                                            @else bg-danger @endif">
                                            {{ ucfirst($buku->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Stok Tersedia:</strong></td>
                                    <td>{{ $buku->stock ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Sedang Dipinjam:</strong></td>
                                    <td>{{ $buku->activeBorrowings->count() }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total Dipinjam:</strong></td>
                                    <td>{{ $buku->borrowed_count ?? 0 }} kali</td>
                                </tr>
                                @if($buku->created_at)
                                <tr>
                                    <td><strong>Ditambahkan:</strong></td>
                                    <td>{{ $buku->created_at->format('d M Y') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    @if($buku->description)
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <h5 class="fw-bold">Deskripsi:</h5>
                            <p>{{ $buku->description }}</p>
                        </div>
                    </div>
                    @endif

                    <hr>

                    <!-- Active Borrowings -->
                    <div class="row">
                        <div class="col-12">
                            <h5 class="fw-bold">Sedang Dipinjam:</h5>
                            @if($buku->activeBorrowings->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Tanggal Pinjam</th>
                                                <th>Tenggat</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($buku->activeBorrowings as $borrowing)
                                            <tr>
                                                <td>{{ $borrowing->user->name }}</td>
                                                <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                                                <td>
                                                    <span class="{{ $borrowing->due_date < now() ? 'text-danger fw-bold' : '' }}">
                                                        {{ $borrowing->due_date->format('d M Y') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($borrowing->isOverdue())
                                                        <span class="badge bg-danger">Terlambat</span>
                                                    @else
                                                        <span class="badge bg-success">Aktif</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">Tidak ada yang meminjam buku ini saat ini.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
