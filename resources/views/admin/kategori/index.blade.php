@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Kelola Kategori</h1>
                <p class="text-gray-600">Kelola kategori buku untuk organisasi yang lebih baik</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Kembali
                </a>
                <a href="{{ route('admin.kategori.create') }}" 
                   class="px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg font-medium shadow-lg hover:shadow-xl transition-all">
                    <i class="bi bi-plus-lg mr-2"></i>
                    Tambah Kategori
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="bg-blue-100 rounded-xl p-3">
                        <i class="bi bi-tags text-blue-600 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-gray-500 text-sm">Total Kategori</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $kategoris->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 rounded-xl p-3">
                        <i class="bi bi-check-circle text-green-600 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-gray-500 text-sm">Aktif</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $kategoris->where('is_active', true)->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="bg-red-100 rounded-xl p-3">
                        <i class="bi bi-x-circle text-red-600 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-gray-500 text-sm">Non-aktif</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $kategoris->where('is_active', false)->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="bg-purple-100 rounded-xl p-3">
                        <i class="bi bi-book text-purple-600 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-gray-500 text-sm">Total Buku</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $kategoris->sum(function($k) { return $k->bukus()->count(); }) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Grid -->
    @forelse($kategoris as $kategori)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-4 hover:shadow-lg transition-all">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="rounded-full flex items-center justify-center shadow-sm" 
                                 style="width: 64px; height: 64px; background-color: {{ $kategori->warna }}20;">
                                <i class="bi bi-tag-fill text-3xl" style="color: {{ $kategori->warna }};"></i>
                            </div>
                        </div>
                        <div class="ml-4 flex-grow-1">
                            <div class="flex items-center gap-2 mb-2">
                                <h3 class="font-bold text-gray-900">{{ $kategori->nama_kategori }}</h3>
                                @if($kategori->is_active)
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
                            </div>
                            <div class="text-gray-500 text-sm mb-2">
                                <i class="bi bi-sort-numeric-down mr-1"></i>
                                Urutan: {{ $kategori->urutan }}
                            </div>
                            @if($kategori->deskripsi)
                                <p class="text-gray-600 mb-3">{{ $kategori->deskripsi }}</p>
                            @else
                                <p class="text-gray-400 italic mb-3">Tidak ada deskripsi</p>
                            @endif
                            <div class="flex items-center justify-between">
                                <div class="text-gray-500 text-sm">
                                    <i class="bi bi-book mr-2"></i>
                                    <span class="font-medium">{{ $kategori->bukus()->count() }}</span>
                                    <span class="ml-1">buku</span>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.kategori.show', $kategori) }}" 
                                       class="px-3 py-1.5 border border-blue-300 text-blue-600 rounded-lg text-sm hover:bg-blue-50 transition-colors">
                                        <i class="bi bi-eye mr-1"></i>
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.kategori.edit', $kategori) }}" 
                                       class="px-3 py-1.5 border border-amber-300 text-amber-600 rounded-lg text-sm hover:bg-amber-50 transition-colors">
                                        <i class="bi bi-pencil mr-1"></i>
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-delete px-3 py-1.5 border border-red-300 text-red-600 rounded-lg text-sm hover:bg-red-50 transition-colors">
                                            <i class="bi bi-trash mr-1"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-12">
            <div class="bg-gray-100 rounded-full inline-flex items-center justify-center mb-4" style="width: 96px; height: 96px;">
                <i class="bi bi-tags text-gray-400 text-4xl"></i>
            </div>
            <h3 class="font-bold text-gray-900 mb-3 text-xl">Belum Ada Kategori</h3>
            <p class="text-gray-600 mb-4 mx-auto max-w-md">
                Mulai organisasi buku Anda dengan menambahkan kategori pertama. Kategori akan membantu mengelompokkan buku berdasarkan topik atau jenis.
            </p>
            <a href="{{ route('admin.kategori.create') }}" 
               class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg font-medium shadow-lg hover:shadow-xl transition-all">
                <i class="bi bi-plus-lg mr-2"></i>
                Tambah Kategori Pertama
            </a>
        </div>
    @endforelse
</div>

{{-- SweetAlert2 untuk konfirmasi hapus --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.btn-delete').forEach(function(button) {
        button.addEventListener('click', function() {
            let form = this.closest('form');
            Swal.fire({
                title: 'Hapus Kategori?',
                text: "Tindakan ini tidak dapat dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session("success") }}',
        timer: 2000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session("error") }}',
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
</script>
@endif
@endsection
