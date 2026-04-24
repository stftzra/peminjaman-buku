@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Kelola Transaksi</h1>
                <p class="text-gray-600">Kelola transaksi peminjaman buku</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" 
               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors mt-4 sm:mt-0">
                <i class="bi bi-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Search dan Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="p-6">
            <form method="GET" action="{{ route('admin.transactions') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="bi bi-search text-gray-400"></i>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Cari berdasarkan nama user atau judul buku..."
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                    </div>
                    <div>
                        <select name="status" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Belum Disetujui</option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            <option value="return_requested" {{ request('status') == 'return_requested' ? 'selected' : '' }}>Menunggu Pengembalian</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-medium hover:from-blue-700 hover:to-indigo-700 transition-all transform hover:scale-105 shadow-lg">
                        <i class="bi bi-search mr-2"></i>
                        Cari
                    </button>
                    <a href="{{ route('admin.transactions') }}" 
                       class="px-6 py-3 bg-white border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User & Buku</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transactions as $index => $transaction)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-4">
                                @if($transaction->buku->cover_url)
                                    <img src="{{ $transaction->buku->cover_url }}" 
                                         class="w-12 h-16 object-cover rounded-lg shadow-sm" 
                                         alt="{{ $transaction->buku->judul }}">
                                @else
                                    <div class="w-12 h-16 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-book text-blue-600"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $transaction->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $transaction->user->email }}</div>
                                    <div class="text-sm text-blue-600 mt-1 flex items-center">
                                        <i class="bi bi-book mr-1"></i> {{ $transaction->buku->judul }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">
                                @if($transaction->borrow_date)
                                    <div class="text-gray-900">Pinjam: {{ $transaction->borrow_date->format('d M Y') }}</div>
                                @endif
                                @if($transaction->due_date)
                                    <div class="text-amber-600">Tenggat: {{ $transaction->due_date->format('d M Y') }}</div>
                                @endif
                                @if($transaction->return_date)
                                    <div class="text-green-600">Kembali: {{ $transaction->return_date->format('d M Y') }}</div>
                                @endif
                            </div>
                        </td>
                            </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($transaction->status == 'pending')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                    <i class="bi bi-clock mr-1"></i>
                                    Belum Disetujui
                                </span>
                            @elseif($transaction->status == 'borrowed')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="bi bi-book mr-1"></i>
                                    Sedang Dipinjam
                                </span>
                            @elseif($transaction->status == 'return_requested')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-cyan-100 text-cyan-800">
                                    <i class="bi bi-arrow-return-left mr-1"></i>
                                    Menunggu Pengembalian
                                </span>
                            @elseif($transaction->status == 'returned')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="bi bi-check-circle mr-1"></i>
                                    Dikembalikan
                                </span>
                            @elseif($transaction->status == 'rejected')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="bi bi-x-circle mr-1"></i>
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            @endif
                            @if($transaction->late_fee > 0)
                                <div class="text-red-600 text-sm mt-1">
                                    Denda: Rp {{ number_format($transaction->late_fee, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex items-center justify-center space-x-2">
                                @if($transaction->status == 'pending')
                                    <form action="{{ route('admin.transactions.approve', $transaction) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 bg-green-50 text-green-600 rounded-lg text-sm font-medium hover:bg-green-100 transition-colors"
                                                title="Setujui Peminjaman">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.transactions.reject', $transaction) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-sm font-medium hover:bg-red-100 transition-colors"
                                                title="Tolak Peminjaman">
                                            <i class="bi bi-x-circle mr-1"></i>
                                            Tolak
                                        </button>
                                    </form>
                                @elseif($transaction->status == 'borrowed')
                                    <button type="button" 
                                            class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-sm font-medium hover:bg-blue-100 transition-colors"
                                            data-bs-toggle="modal" data-bs-target="#returnModal{{ $transaction->id }}" 
                                            title="Setujui Pengembalian">
                                        <i class="bi bi-arrow-return-left mr-1"></i>
                                        Kembalikan
                                    </button>
                                        <!-- Modal Pengembalian -->
                                        <div class="modal fade" id="returnModal{{ $transaction->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Setujui Pengembalian Buku</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('admin.transactions.approve-return', $transaction) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <p><strong>Buku:</strong> {{ $transaction->buku->judul }}</p>
                                                            <p><strong>User:</strong> {{ $transaction->user->name }}</p>
                                                            <p><strong>Tenggat:</strong> {{ $transaction->due_date->format('d M Y') }}</p>
                                                            <hr>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Kondisi Buku:</label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="fine_type" value="late" id="late{{ $transaction->id }}" checked>
                                                                    <label class="form-check-label" for="late{{ $transaction->id }}">
                                                                <span class="badge bg-success">Baik</span> - Denda telat: Rp 5.000/hari
                                                            </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="fine_type" value="damaged" id="damaged{{ $transaction->id }}">
                                                                    <label class="form-check-label" for="damaged{{ $transaction->id }}">
                                                                <span class="badge bg-warning">Rusak</span> - Denda: Rp 50.000
                                                            </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="fine_type" value="lost" id="lost{{ $transaction->id }}">
                                                                    <label class="form-check-label" for="lost{{ $transaction->id }}">
                                                                <span class="badge bg-danger">Hilang</span> - Denda: Rp 50.000 (stok tidak dikembalikan)
                                                            </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary">Setujui Pengembalian</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <button class="btn btn-sm btn-outline-secondary" disabled>
                                            <i class="bi bi-check-circle"></i> Selesai
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-arrow-left-right fs-1 d-block mb-3 opacity-25"></i>
                                    <p class="mb-0">Belum ada data transaksi.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="card-footer bg-white border-0">
            <div class="d-flex justify-content-center">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
