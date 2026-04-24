@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Kelola Transaksi</h1>
                <p class="text-gray-600">Kelola transaksi peminjaman buku</p>
            </div>
            <div>
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Search dan Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
        <div class="p-6">
            <form method="GET" action="{{ route('admin.transactions') }}">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-3">
                    <div class="md:col-span-8">
                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent">
                            <span class="bg-gray-100 px-4 py-3 border-r border-gray-300">
                                <i class="bi bi-search text-gray-500"></i>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Cari berdasarkan nama user atau judul buku..."
                                   class="flex-1 px-4 py-3 border-none outline-none">
                        </div>
                    </div>
                    <div class="md:col-span-4">
                        <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Belum Disetujui</option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            <option value="return_requested" {{ request('status') == 'return_requested' ? 'selected' : '' }}>Menunggu Pengembalian</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" 
                            class="px-6 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg font-medium shadow-lg hover:shadow-xl transition-all">
                        <i class="bi bi-search mr-2"></i>
                        Cari
                    </button>
                    <a href="{{ route('admin.transactions') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase">User & Buku</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $transaction)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                @if($transaction->buku->cover_url)
                                    <img src="{{ $transaction->buku->cover_url }}" 
                                         class="rounded-lg shadow-sm mr-3" 
                                         style="width: 48px; height: 64px; object-fit: cover;"
                                         alt="{{ $transaction->buku->judul }}">
                                @else
                                    <div class="bg-blue-100 rounded-lg flex items-center justify-center mr-3" style="width: 48px; height: 64px;">
                                        <i class="bi bi-book text-blue-600"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-medium text-gray-900">{{ $transaction->user->name }}</div>
                                    <div class="text-gray-500 text-sm">{{ $transaction->user->email }}</div>
                                    <div class="text-blue-600 text-sm mt-1">
                                        <i class="bi bi-book mr-1"></i> {{ $transaction->buku->judul }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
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
                        <td class="px-4 py-3">
                            @if($transaction->status == 'pending')
                                <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-medium">
                                    <i class="bi bi-clock mr-1"></i>
                                    Belum Disetujui
                                </span>
                            @elseif($transaction->status == 'borrowed')
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                    <i class="bi bi-book mr-1"></i>
                                    Sedang Dipinjam
                                </span>
                            @elseif($transaction->status == 'return_requested')
                                <span class="px-2 py-1 bg-cyan-100 text-cyan-700 rounded-full text-xs font-medium">
                                    <i class="bi bi-arrow-return-left mr-1"></i>
                                    Menunggu Pengembalian
                                </span>
                            @elseif($transaction->status == 'returned')
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                    <i class="bi bi-check-circle mr-1"></i>
                                    Dikembalikan
                                </span>
                            @elseif($transaction->status == 'rejected')
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                    <i class="bi bi-x-circle mr-1"></i>
                                    Ditolak
                                </span>
                            @else
                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-medium">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            @endif
                            @if($transaction->late_fee > 0)
                                <div class="text-red-600 text-sm mt-1">
                                    Denda: Rp {{ number_format($transaction->late_fee, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                @if($transaction->status == 'pending')
                                    <form action="{{ route('admin.transactions.approve', $transaction) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="px-3 py-1.5 border border-green-300 text-green-600 rounded-lg text-sm hover:bg-green-50 transition-colors"
                                                title="Setujui Peminjaman">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.transactions.reject', $transaction) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="px-3 py-1.5 border border-red-300 text-red-600 rounded-lg text-sm hover:bg-red-50 transition-colors"
                                                title="Tolak Peminjaman">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                @elseif($transaction->status == 'borrowed')
                                    <button type="button" 
                                            class="return-btn px-3 py-1.5 border border-blue-300 text-blue-600 rounded-lg text-sm hover:bg-blue-50 transition-colors"
                                            data-id="{{ $transaction->id }}"
                                            title="Setujui Pengembalian">
                                        <i class="bi bi-arrow-return-left"></i>
                                    </button>
                                    <!-- Modal Pengembalian (Hidden by default) -->
                                    <div id="returnModal{{ $transaction->id }}" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                                        <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
                                            <div class="p-6 border-b border-gray-200">
                                                <h3 class="text-lg font-semibold text-gray-900">Setujui Pengembalian Buku</h3>
                                                <button type="button" class="close-modal absolute top-4 right-4 text-gray-400 hover:text-gray-600" data-id="{{ $transaction->id }}">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </div>
                                            <form action="{{ route('admin.transactions.approve-return', $transaction) }}" method="POST">
                                                @csrf
                                                <div class="p-6">
                                                    <p><strong>Buku:</strong> {{ $transaction->buku->judul }}</p>
                                                    <p><strong>User:</strong> {{ $transaction->user->name }}</p>
                                                    <p><strong>Tenggat:</strong> {{ $transaction->due_date->format('d M Y') }}</p>
                                                    <hr class="my-4">
                                                    <div class="mb-4">
                                                        <label class="block text-sm font-bold text-gray-900 mb-3">Kondisi Buku:</label>
                                                        <div class="space-y-2">
                                                            <label class="flex items-center cursor-pointer">
                                                                <input type="radio" name="fine_type" value="late" id="late{{ $transaction->id }}" checked class="w-4 h-4 text-blue-600">
                                                                <span class="ml-2 px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Baik</span> - Denda telat: Rp 5.000/hari
                                                            </label>
                                                            <label class="flex items-center cursor-pointer">
                                                                <input type="radio" name="fine_type" value="damaged" id="damaged{{ $transaction->id }}" class="w-4 h-4 text-blue-600">
                                                                <span class="ml-2 px-2 py-1 bg-amber-100 text-amber-700 rounded text-xs">Rusak</span> - Denda: Rp 50.000
                                                            </label>
                                                            <label class="flex items-center cursor-pointer">
                                                                <input type="radio" name="fine_type" value="lost" id="lost{{ $transaction->id }}" class="w-4 h-4 text-blue-600">
                                                                <span class="ml-2 px-2 py-1 bg-red-100 text-red-700 rounded text-xs">Hilang</span> - Denda: Rp 50.000 (stok tidak dikembalikan)
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-6 border-t border-gray-200 flex justify-end gap-2">
                                                    <button type="button" class="close-modal px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors" data-id="{{ $transaction->id }}">Batal</button>
                                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Setujui Pengembalian</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <button class="px-3 py-1.5 border border-gray-300 text-gray-400 rounded-lg text-sm cursor-not-allowed" disabled>
                                        <i class="bi bi-check-circle"></i> Selesai
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12">
                            <div class="text-center">
                                <div class="text-gray-400">
                                    <i class="bi bi-arrow-left-right text-4xl block mb-3 opacity-25"></i>
                                    <p class="mb-0">Belum ada data transaksi.</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="bg-gray-50 border-t border-gray-100 px-6 py-4">
            <div class="flex justify-center">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>

<script>
    // Modal functionality for Tailwind
    document.querySelectorAll('.return-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('returnModal' + id).classList.remove('hidden');
        });
    });

    document.querySelectorAll('.close-modal').forEach(function(button) {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('returnModal' + id).classList.add('hidden');
        });
    });

    // Close modal when clicking outside
    document.querySelectorAll('[id^="returnModal"]').forEach(function(modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.add('hidden');
            }
        });
    });
</script>
@endsection
