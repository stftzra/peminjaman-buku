@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        {{-- Header Section --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Data Peminjaman</h3>
                <p class="text-muted small mb-0">Kelola riwayat transaksi buku perpustakaan secara real-time.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('peminjaman.laporan', ['type' => 'pdf']) }}" class="btn btn-outline-danger px-3 shadow-sm">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Cetak Laporan
                </a>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Data
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        {{-- Table Section --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle border-top">
                <thead class="bg-light">
                    <tr>
                        <th class="text-secondary small fw-bold text-uppercase py-3" width="50">No</th>
                        <th class="text-secondary small fw-bold text-uppercase py-3">Peminjam</th>
                        <th class="text-secondary small fw-bold text-uppercase py-3">Informasi Buku</th>
                        <th class="text-secondary small fw-bold text-uppercase py-3">Tgl Pinjam</th>
                        <th class="text-secondary small fw-bold text-uppercase py-3">Batas Kembali</th>
                        <th class="text-secondary small fw-bold text-uppercase py-3">Denda</th>
                        <th class="text-secondary small fw-bold text-uppercase py-3">Status</th>
                        <th class="text-secondary small fw-bold text-uppercase py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $i => $p)
                    <tr>
                        <td class="text-muted">{{ $i+1 }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $p->anggota->nama }}</div>
                            <code class="small text-primary">ID: {{ $p->anggota->id }}</code>
                        </td>
                        <td>
                            <div class="text-dark">{{ $p->buku->judul }}</div>
                            <small class="text-muted italic">Oleh: {{ $p->buku->penulis ?? 'Anonim' }}</small>
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                        <td class="small">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->translatedFormat('d M Y') }}</td>
                        <td>
                            @if($p->denda > 0)
                                <span class="badge bg-danger-subtle text-danger px-2 py-1 border border-danger-subtle">
                                    Rp {{ number_format($p->denda, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            @php 
                                $status = strtolower($p->status);
                                $badgeClass = match($status) {
                                    'terlambat' => 'bg-danger',
                                    'kembali', 'dikembalikan' => 'bg-success',
                                    default => 'bg-warning text-dark',
                                };
                            @endphp
                            <span class="badge rounded-pill {{ $badgeClass }} px-3">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if(!in_array($status, ['kembali', 'dikembalikan']))
                                <div class="btn-group">
                                    <a href="{{ route('peminjaman.perpanjang', $p->id) }}" 
                                       class="btn btn-outline-info btn-sm" 
                                       data-bs-toggle="tooltip" 
                                       title="Perpanjang 7 Hari">
                                        <i class="bi bi-calendar-plus"></i>
                                    </a>
                                    <a href="{{ route('peminjaman.kembali', $p->id) }}" 
                                       class="btn btn-outline-success btn-sm" 
                                       data-bs-toggle="tooltip" 
                                       title="Kembalikan Buku">
                                        <i class="bi bi-arrow-return-left"></i>
                                    </a>
                                </div>
                            @else
                                <button class="btn btn-light btn-sm disabled border">
                                    <i class="bi bi-check-all me-1"></i>Selesai
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                            <p class="text-muted fw-light">Belum ada riwayat peminjaman buku.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- SweetAlert2 & Tooltip Script --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Initialize Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })

    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
    @endif
</script>

<style>
    .table thead th { font-size: 0.75rem; letter-spacing: 0.05em; }
    .btn-group .btn { border-radius: 6px !important; margin: 0 2px; }
    .badge { font-weight: 500; }
    .bg-danger-subtle { background-color: #f8d7da !important; }
</style>
@endsection