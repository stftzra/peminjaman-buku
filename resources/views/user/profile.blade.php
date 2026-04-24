@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Profile Saya</h2>
            <p class="text-muted mb-0">Kelola informasi akun Anda</p>
        </div>
        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="row g-4">
        <!-- Profile Information -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <!-- Avatar -->
                    <div class="mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4361ee&color=fff&size=150" 
                             class="rounded-circle shadow-lg" width="150" height="150" alt="Avatar">
                    </div>
                    
                    <!-- User Info -->
                    <h4 class="fw-bold text-dark mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-3">{{ $user->email }}</p>
                    
                    <!-- Role Badge -->
                    <div class="mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-3 py-2">
                            <i class="bi bi-person-circle me-1"></i>{{ ucfirst($user->role) }}
                        </span>
                    </div>
                    
                    <!-- Member Since -->
                    <div class="text-muted small">
                        <i class="bi bi-calendar3 me-1"></i>
                        Bergabung sejak {{ $user->created_at->format('d F Y') }}
                    </div>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-bar-chart me-2 text-primary"></i>
                        Statistik Peminjaman
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total Dipinjam</span>
                        <span class="fw-bold text-primary">{{ $stats['total_borrowed'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Sedang Dipinjam</span>
                        <span class="fw-bold text-success">{{ $stats['active_borrowings'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Terlambat</span>
                        <span class="fw-bold text-danger">{{ $stats['overdue_books'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Denda</span>
                        <span class="fw-bold text-warning">Rp {{ number_format($stats['total_fines'],0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>
                        Edit Informasi Profile
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('user.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary border-0">
                                        <i class="bi bi-person text-white"></i>
                                    </span>
                                    <input type="text" class="form-control border-0 shadow-sm" id="name" name="name" 
                                           value="{{ $user->name }}" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary border-0">
                                        <i class="bi bi-envelope text-white"></i>
                                    </span>
                                    <input type="email" class="form-control border-0 shadow-sm" id="email" name="email" 
                                           value="{{ $user->email }}" required>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="alert alert-info border-0 rounded-4">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <strong>Informasi:</strong> Untuk mengubah password, silakan hubungi administrator.
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                                        <i class="bi bi-check-circle me-2"></i> Simpan Perubahan
                                    </button>
                                    <a href="{{ route('user.profile') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                        <i class="bi bi-x-circle me-2"></i> Batal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history me-2 text-primary"></i>
                        Aktivitas Terakhir
                    </h5>
                </div>
                <div class="card-body">
                    @if($user->peminjamanTransactions()->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($user->peminjamanTransactions()->latest()->take(5)->get() as $transaction)
                                <div class="list-group-item px-0 border-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-semibold text-dark">{{ $transaction->buku->judul }}</h6>
                                            <p class="mb-1 text-muted small">
                                                <i class="bi bi-calendar3 me-1"></i>{{ $transaction->borrow_date->format('d M Y H:i') }}
                                            </p>
                                        </div>
                                        <span class="badge 
                                            @if($transaction->status == 'borrowed') bg-primary-subtle text-primary border border-primary-subtle
                                            @elseif($transaction->status == 'returned') bg-success-subtle text-success border border-success-subtle
                                            @elseif($transaction->status == 'pending') bg-warning-subtle text-warning border border-warning-subtle
                                            @else bg-danger-subtle text-danger border border-danger-subtle @endif rounded-pill px-3">
                                            @if($transaction->status == 'borrowed') Dipinjam
                                            @elseif($transaction->status == 'returned') Dikembalikan
                                            @elseif($transaction->status == 'pending') Menunggu
                                            @else {{ ucfirst($transaction->status) }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('user.transactions') }}" class="btn btn-outline-primary rounded-pill btn-sm">
                                <i class="bi bi-list-ul me-1"></i> Lihat Semua Riwayat
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 60px; height: 60px;">
                                <i class="bi bi-clock text-muted fs-3"></i>
                            </div>
                            <h6 class="text-muted mb-2">Belum Ada Aktivitas</h6>
                            <p class="text-muted small mb-3">Mulai pinjam buku untuk melihat aktivitas</p>
                            <a href="{{ route('user.books') }}" class="btn btn-primary rounded-pill btn-sm">
                                <i class="bi bi-search me-1"></i> Cari Buku
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
