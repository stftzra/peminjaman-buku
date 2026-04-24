@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold text-gray-900 mb-0">Riwayat Peminjaman</h1>
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center px-4 py-2 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Search dan Filter -->
    <div class="bg-white rounded-2xl shadow-soft border border-gray-100 mb-6">
        <div class="p-6">
            <form method="GET" action="{{ route('user.transactions') }}">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div class="md:col-span-2">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-search text-gray-400"></i>
                            </div>
                            <input type="text" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all" 
                                   name="search" value="{{ request('search') }}" 
                                   placeholder="Cari berdasarkan judul atau pengarang buku...">
                        </div>
                    </div>
                    <div>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all appearance-none bg-white" name="status">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Terlambat</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                            <i class="bi bi-search mr-2"></i> Cari
                        </button>
                    </div>
                </div>
                <div>
                    <a href="{{ route('user.transactions') }}" class="inline-flex items-center px-4 py-2 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="bi bi-arrow-clockwise mr-2"></i> Reset Filter
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Transaksi List -->
    @if($transactions->count() > 0)
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left text-sm font-semibold text-gray-500 pb-3">Judul Buku</th>
                                <th class="text-left text-sm font-semibold text-gray-500 pb-3">Tanggal Pinjam</th>
                                <th class="text-left text-sm font-semibold text-gray-500 pb-3">Tenggat</th>
                                <th class="text-left text-sm font-semibold text-gray-500 pb-3">Tanggal Kembali</th>
                                <th class="text-left text-sm font-semibold text-gray-500 pb-3">Status</th>
                                <th class="text-left text-sm font-semibold text-gray-500 pb-3">Denda</th>
                                <th class="text-left text-sm font-semibold text-gray-500 pb-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr class="border-b border-gray-100 last:border-0">
                                    <td class="py-4">
                                        <div class="flex items-center">
                                            @if($transaction->buku->cover_url)
                                                <img src="{{ $transaction->buku->cover_url }}" 
                                                     class="rounded mr-3" width="40" height="50" 
                                                     style="object-fit: cover;" alt="{{ $transaction->buku->judul }}">
                                            @else
                                                <div class="bg-gray-100 rounded flex items-center justify-center mr-3" 
                                                     style="width: 40px; height: 50px;">
                                                    <i class="bi bi-book text-gray-400"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong class="text-gray-900">{{ $transaction->buku->judul }}</strong><br>
                                                <small class="text-gray-500">{{ $transaction->buku->pengarang ?? 'Tidak diketahui' }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-4 text-gray-900">{{ $transaction->borrow_date->format('d M Y') }}</td>

                                    <td class="py-4">
                                        <span class="{{ $transaction->due_date < now() && $transaction->status == 'borrowed' ? 'text-red-600 font-bold' : 'text-gray-900' }}">
                                            {{ $transaction->due_date->format('d M Y') }}
                                        </span>
                                    </td>

                                    <td class="py-4">
                                        @if($transaction->return_date)
                                            <span class="text-gray-900">{{ $transaction->return_date->format('d M Y') }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="py-4">
                                        @php
                                        $badgeClass = 'bg-gray-100 text-gray-700';
                                        $statusText = ucfirst($transaction->status);
                                        
                                        if($transaction->status == 'pending') {
                                            $badgeClass = 'bg-amber-100 text-amber-700';
                                            $statusText = 'Belum Disetujui';
                                        } elseif($transaction->status == 'borrowed') {
                                            if($transaction->isOverdue()) {
                                                $badgeClass = 'bg-red-100 text-red-700';
                                                $statusText = 'Terlambat';
                                            } else {
                                                $badgeClass = 'bg-blue-100 text-blue-700';
                                                $statusText = 'Sedang Dipinjam';
                                            }
                                        } elseif($transaction->status == 'return_requested') {
                                            $badgeClass = 'bg-cyan-100 text-cyan-700';
                                            $statusText = 'Menunggu Pengembalian';
                                        } elseif($transaction->status == 'returned') {
                                            $badgeClass = 'bg-green-100 text-green-700';
                                            $statusText = 'Dikembalikan';
                                        } elseif($transaction->status == 'rejected') {
                                            $badgeClass = 'bg-red-100 text-red-700';
                                            $statusText = 'Ditolak';
                                        }
                                        @endphp

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>

                                    <td class="py-4">
                                        @if($transaction->late_fee > 0)
                                            <span class="text-red-600 font-bold">
                                                Rp {{ number_format($transaction->late_fee,0,',','.') }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="py-4">
                                        @if($transaction->status == 'borrowed')

                                            @if($transaction->isOverdue())
                                                <div class="bg-red-50 border border-red-200 rounded-lg px-3 py-2 mb-2">
                                                    <small class="text-red-700">Terlambat {{ $transaction->getLateDays() }} hari</small><br>
                                                    <small class="text-red-700">Denda: Rp {{ number_format($transaction->calculateLateFee(),0,',','.') }}</small>
                                                </div>
                                            @endif

                                            <form action="{{ route('user.transactions.update', $transaction) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg text-sm font-medium shadow hover:shadow-lg transition-all"
                                                    @if($transaction->borrow_date->isAfter(now()->subDay()))
                                                        disabled title="Minimal dipinjam 1 hari"
                                                    @endif
                                                >
                                                    <i class="bi bi-arrow-return-left mr-1"></i> Kembalikan
                                                </button>

                                            </form>

                                        @elseif($transaction->status == 'return_requested')

                                            <div class="bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mb-2">
                                                <small class="text-amber-700">Menunggu persetujuan admin</small>
                                            </div>

                                            <button class="inline-flex items-center px-4 py-2 border-2 border-amber-200 rounded-lg text-sm font-medium text-amber-600 cursor-not-allowed" disabled>
                                                Menunggu
                                            </button>

                                        @else

                                            <button class="inline-flex items-center px-4 py-2 border-2 border-gray-200 rounded-lg text-sm font-medium text-gray-500 cursor-not-allowed" disabled>
                                                Selesai
                                            </button>

                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-center mt-6">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <div class="bg-gray-100 rounded-full inline-flex items-center justify-center mb-6" 
                 style="width: 120px; height: 120px;">
                <i class="bi bi-clock text-gray-400" style="font-size: 3rem;"></i>
            </div>
            <h4 class="text-gray-500 mt-3 text-xl">Belum ada transaksi</h4>
            <p class="text-gray-400 mb-6">Anda belum pernah meminjam buku</p>
            <a href="{{ route('user.books') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                Cari Buku
            </a>
        </div>
    @endif
</div>
@endsection