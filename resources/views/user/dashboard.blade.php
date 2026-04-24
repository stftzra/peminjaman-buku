@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Dashboard User</h2>
            <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}! </p>
        </div>
        <div class="text-end">
            <div class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->format('d F Y') }}
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden position-relative">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted fw-semibold mb-1">Sedang Dipinjam</h6>
                            <h2 class="fw-bold mb-0 text-primary">{{ $stats['active_borrowings'] }}</h2>
                            <small class="text-muted">Buku aktif</small>
                        </div>
                        <div class="bg-gradient-primary p-3 rounded-4">
                            <i class="bi bi-book-fill text-white fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="position-absolute top-0 end-0 p-2 opacity-25">
                    <i class="bi bi-book text-primary" style="font-size: 4rem;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden position-relative">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted fw-semibold mb-1">Belum Disetujui</h6>
                            <h2 class="fw-bold mb-0 text-warning">{{ $stats['pending_borrowings'] }}</h2>
                            <small class="text-muted">Menunggu admin</small>
                        </div>
                        <div class="bg-gradient-warning p-3 rounded-4">
                            <i class="bi bi-clock text-white fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="position-absolute top-0 end-0 p-2 opacity-25">
                    <i class="bi bi-hourglass-split text-warning" style="font-size: 4rem;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden position-relative">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted fw-semibold mb-1">Menunggu Pengembalian</h6>
                            <h2 class="fw-bold mb-0 text-info">{{ $stats['return_requested'] }}</h2>
                            <small class="text-muted">Ajukan pengembalian</small>
                        </div>
                        <div class="bg-gradient-info p-3 rounded-4">
                            <i class="bi bi-arrow-return-left text-white fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="position-absolute top-0 end-0 p-2 opacity-25">
                    <i class="bi bi-arrow-left-right text-info" style="font-size: 4rem;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden position-relative">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted fw-semibold mb-1">Total Denda</h6>
                            <h2 class="fw-bold mb-0 text-danger">Rp {{ number_format($stats['total_fines'],0,',','.') }}</h2>
                            <small class="text-muted">Belum dibayar</small>
                        </div>
                        <div class="bg-gradient-danger p-3 rounded-4">
                            <i class="bi bi-wallet2 text-white fs-3"></i>
                        </div>
                    </div>
                </div>
                <div class="position-absolute top-0 end-0 p-2 opacity-25">
                    <i class="bi bi-cash text-danger" style="font-size: 4rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-book me-2 text-primary"></i>
                        Buku Sedang Dipinjam
                    </h5>
                </div>
                <div class="card-body">
                    @if($activeBorrowings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="border-0 text-muted small fw-semibold">Judul Buku</th>
                                        <th class="border-0 text-muted small fw-semibold">Tanggal Pinjam</th>
                                        <th class="border-0 text-muted small fw-semibold">Tenggat</th>
                                        <th class="border-0 text-muted small fw-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeBorrowings as $borrowing)
                                        <tr class="border-0">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="bi bi-book text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $borrowing->buku->judul }}</div>
                                                        <div class="text-muted small">{{ $borrowing->buku->pengarang }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-dark">{{ $borrowing->borrow_date->format('d M Y') }}</div>
                                                <div class="text-muted small">{{ $borrowing->borrow_date->format('H:i') }}</div>
                                            </td>
                                            <td>
                                                <div class="{{ $borrowing->due_date < now() ? 'text-danger fw-bold' : 'text-dark' }}">
                                                    {{ $borrowing->due_date->format('d M Y') }}
                                                </div>
                                                @if($borrowing->due_date < now())
                                                    <div class="text-danger small">
                                                        <i class="bi bi-exclamation-triangle"></i> Terlambat
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($borrowing->isOverdue())
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">
                                                        <i class="bi bi-exclamation-circle me-1"></i>Terlambat
                                                    </span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
                                                        <i class="bi bi-check-circle me-1"></i>Aktif
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">Lihat halaman transaksi</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 80px; height: 80px;">
                                <i class="bi bi-book text-primary fs-1"></i>
                            </div>
                            <h5 class="text-muted mb-2">Belum Ada Buku Dipinjam</h5>
                            <p class="text-muted mb-4">Anda belum meminjam buku apapun saat ini</p>
                            <a href="{{ route('user.books') }}" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-search me-2"></i> Cari Buku
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history me-2 text-primary"></i>
                        Transaksi Terakhir
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentTransactions->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentTransactions as $transaction)
                                <div class="list-group-item px-0 border-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-semibold text-dark">{{ $transaction->buku->judul }}</h6>
                                            <p class="mb-1 text-muted small">
                                                <i class="bi bi-calendar3 me-1"></i>{{ $transaction->borrow_date->format('d M Y') }}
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
                                <i class="bi bi-list-ul me-1"></i> Lihat Semua
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 60px; height: 60px;">
                                <i class="bi bi-clock text-muted fs-3"></i>
                            </div>
                            <h6 class="text-muted mb-2">Belum Ada Transaksi</h6>
                            <p class="text-muted small mb-3">Mulai pinjam buku untuk melihat riwayat</p>
                            <a href="{{ route('user.books') }}" class="btn btn-primary rounded-pill btn-sm">
                                <i class="bi bi-search me-1"></i> Cari Buku
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>
                        Menu Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('user.books') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 rounded-4 text-decoration-none hover-lift">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-search text-primary fs-3"></i>
                                </div>
                                <span class="fw-semibold text-dark">Cari Buku</span>
                                <small class="text-muted">Temukan buku yang ingin dipinjam</small>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('user.transactions') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 rounded-4 text-decoration-none hover-lift">
                                <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-list-ul text-success fs-3"></i>
                                </div>
                                <span class="fw-semibold text-dark">Riwayat</span>
                                <small class="text-muted">Lihat semua peminjaman</small>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('user.profile') }}" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 rounded-4 text-decoration-none hover-lift">
                                <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-person text-warning fs-3"></i>
                                </div>
                                <span class="fw-semibold text-dark">Profile</span>
                                <small class="text-muted">Kelola informasi akun</small>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('logout') }}" class="btn btn-outline-danger w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 rounded-4 text-decoration-none hover-lift">
                                <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-box-arrow-right text-danger fs-3"></i>
                                </div>
                                <span class="fw-semibold text-dark">Logout</span>
                                <small class="text-muted">Keluar dari sistem</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
.hover-lift {
    transition: all 0.3s ease;
}
.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.hover-lift:hover span {
    color: inherit;
}
</style>
@endsection
