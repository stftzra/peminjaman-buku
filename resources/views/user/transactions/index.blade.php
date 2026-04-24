@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">Riwayat Peminjaman</h2>
        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Search dan Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('user.transactions') }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" class="form-control" name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Cari berdasarkan judul atau pengarang buku...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="status">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Terlambat</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <a href="{{ route('user.transactions') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i> Reset Filter
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Transaksi List -->
    @if($transactions->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tenggat</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Denda</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($transaction->buku->cover_url)
                                                <img src="{{ $transaction->buku->cover_url }}" 
                                                     class="rounded me-2" width="40" height="50" 
                                                     style="object-fit: cover;" alt="{{ $transaction->buku->judul }}">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 40px; height: 50px;">
                                                    <i class="bi bi-book text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $transaction->buku->judul }}</strong><br>
                                                <small class="text-muted">{{ $transaction->buku->pengarang ?? 'Tidak diketahui' }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $transaction->borrow_date->format('d M Y') }}</td>

                                    <td>
                                        <span class="{{ $transaction->due_date < now() && $transaction->status == 'borrowed' ? 'text-danger fw-bold' : '' }}">
                                            {{ $transaction->due_date->format('d M Y') }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($transaction->return_date)
                                            {{ $transaction->return_date->format('d M Y') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        @php
                                        $badgeClass = 'bg-secondary';
                                        $statusText = ucfirst($transaction->status);
                                        
                                        if($transaction->status == 'pending') {
                                            $badgeClass = 'bg-warning';
                                            $statusText = 'Belum Disetujui';
                                        } elseif($transaction->status == 'borrowed') {
                                            if($transaction->isOverdue()) {
                                                $badgeClass = 'bg-danger';
                                                $statusText = 'Terlambat';
                                            } else {
                                                $badgeClass = 'bg-primary';
                                                $statusText = 'Sedang Dipinjam';
                                            }
                                        } elseif($transaction->status == 'return_requested') {
                                            $badgeClass = 'bg-info';
                                            $statusText = 'Menunggu Pengembalian';
                                        } elseif($transaction->status == 'returned') {
                                            $badgeClass = 'bg-success';
                                            $statusText = 'Dikembalikan';
                                        } elseif($transaction->status == 'rejected') {
                                            $badgeClass = 'bg-danger';
                                            $statusText = 'Ditolak';
                                        }
                                        @endphp

                                        <span class="badge {{ $badgeClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($transaction->late_fee > 0)
                                            <span class="text-danger fw-bold">
                                                Rp {{ number_format($transaction->late_fee,0,',','.') }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($transaction->status == 'borrowed')

                                            @if($transaction->isOverdue())
                                                <div class="alert alert-danger py-2 mb-2">
                                                    <small>Terlambat {{ $transaction->getLateDays() }} hari</small><br>
                                                    <small>Denda: Rp {{ number_format($transaction->calculateLateFee(),0,',','.') }}</small>
                                                </div>
                                            @endif

                                            <form action="{{ route('user.transactions.update', $transaction) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit" class="btn btn-sm btn-primary"
                                                    @if($transaction->borrow_date->isAfter(now()->subDay()))
                                                        disabled title="Minimal dipinjam 1 hari"
                                                    @endif
                                                >
                                                    <i class="bi bi-arrow-return-left"></i> Kembalikan
                                                </button>

                                            </form>

                                        @elseif($transaction->status == 'return_requested')

                                            <div class="alert alert-warning py-2 mb-2">
                                                <small>Menunggu persetujuan admin</small>
                                            </div>

                                            <button class="btn btn-sm btn-outline-warning" disabled>
                                                Menunggu
                                            </button>

                                        @else

                                            <button class="btn btn-sm btn-outline-secondary" disabled>
                                                Selesai
                                            </button>

                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <h4 class="text-muted mt-3">Belum ada transaksi</h4>
            <p class="text-muted">Anda belum pernah meminjam buku</p>
            <a href="{{ route('user.books') }}" class="btn btn-primary">
                Cari Buku
            </a>
        </div>
    @endif
</div>
@endsection