@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Kelola Anggota</h1>
                <p class="text-gray-600">Kelola data anggota perpustakaan</p>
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
            <form method="GET" action="{{ route('admin.users') }}">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-3">
                    <div class="md:col-span-8">
                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent">
                            <span class="bg-gray-100 px-4 py-3 border-r border-gray-300">
                                <i class="bi bi-search text-gray-500"></i>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Cari berdasarkan nama atau email..."
                                   class="flex-1 px-4 py-3 border-none outline-none">
                        </div>
                    </div>
                    <div class="md:col-span-4">
                        <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Non-aktif</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" 
                            class="px-6 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg font-medium shadow-lg hover:shadow-xl transition-all">
                        <i class="bi bi-search mr-2"></i>
                        Cari
                    </button>
                    <a href="{{ route('admin.users') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase">Informasi User</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase">Peminjaman</th>
                        <th class="px-4 py-3 text-xs font-medium text-gray-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                <div class="bg-blue-100 rounded-full flex items-center justify-center mr-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person-fill text-blue-600"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                    <div class="text-gray-500 text-sm">{{ $user->email }}</div>
                                    <div class="text-gray-500 text-xs">Terdaftar: {{ $user->created_at->format('d M Y') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($user->status == 'active')
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                    <i class="bi bi-check-circle-fill mr-1"></i>
                                    Aktif
                                </span>
                            @else
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                    <i class="bi bi-x-circle-fill mr-1"></i>
                                    Non-aktif
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm">
                                <div class="font-medium text-gray-900">Total: {{ $user->peminjamanTransactions()->count() }}</div>
                                <div class="text-green-600">Selesai: {{ $user->peminjamanTransactions()->where('status', 'returned')->count() }}</div>
                                <div class="text-amber-600">Aktif: {{ $user->peminjamanTransactions()->where('status', 'borrowed')->count() }}</div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                @if($user->status == 'inactive')
                                    <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="px-3 py-1.5 border border-green-300 text-green-600 rounded-lg text-sm hover:bg-green-50 transition-colors"
                                                title="Setujui">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.users.reject', $user) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="px-3 py-1.5 border border-amber-300 text-amber-600 rounded-lg text-sm hover:bg-amber-50 transition-colors"
                                                title="Tolak">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                @endif
                                <button class="px-3 py-1.5 border border-blue-300 text-blue-600 rounded-lg text-sm hover:bg-blue-50 transition-colors" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12">
                            <div class="text-center">
                                <div class="bg-gray-100 rounded-full inline-flex items-center justify-center mb-3" style="width: 80px; height: 80px;">
                                    <i class="bi bi-people text-gray-400 text-2xl"></i>
                                </div>
                                <h5 class="font-semibold text-gray-900 mb-2">Belum Ada Data Anggota</h5>
                                <p class="text-gray-500">Belum ada anggota yang terdaftar dalam sistem</p>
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
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
