@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Detail Kategori</h1>
                <p class="text-gray-600">Informasi lengkap tentang kategori "{{ $kategori->nama_kategori }}"</p>
            </div>
            <div class="flex items-center space-x-3 mt-4 sm:mt-0">
                <a href="{{ route('admin.kategori.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Kembali
                </a>
                <a href="{{ route('admin.kategori.edit', $kategori) }}" 
                   class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg text-sm font-medium hover:from-blue-700 hover:to-indigo-700 transition-all transform hover:scale-105 shadow-lg">
                    <i class="bi bi-pencil mr-2"></i>
                    Edit
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Detail Info -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-4 rounded-full mr-4">
                            <i class="bi bi-tag-fill text-white text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $kategori->nama_kategori }}</h2>
                            <div class="flex items-center mt-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium" 
                                      style="background-color: {{ $kategori->warna }}20; color: {{ $kategori->warna }}; border: 1px solid {{ $kategori->warna }};">
                                    <i class="bi bi-palette mr-1"></i>
                                    {{ $kategori->warna }}
                                </span>
                                <span class="ml-3 text-sm text-gray-500">
                                    Urutan: {{ $kategori->urutan }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h3>
                            <p class="text-gray-600 leading-relaxed">
                                {{ $kategori->deskripsi ?: 'Tidak ada deskripsi' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div class="bg-blue-50 rounded-lg p-4">
                                <div class="text-2xl font-bold text-blue-600">{{ $kategori->bukus()->count() }}</div>
                                <div class="text-sm text-gray-600">Total Buku</div>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4">
                                <div class="text-2xl font-bold text-green-600">{{ $kategori->bukus()->where('status', 'available')->count() }}</div>
                                <div class="text-sm text-gray-600">Tersedia</div>
                            </div>
                            <div class="bg-amber-50 rounded-lg p-4">
                                <div class="text-2xl font-bold text-amber-600">{{ $kategori->bukus()->where('status', '!=', 'available')->count() }}</div>
                                <div class="text-sm text-gray-600">Dipinjam</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Books List -->
            @if($kategori->bukus()->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-8">
                    <div class="p-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="bi bi-book text-blue-500 mr-2"></i>
                            Buku dalam Kategori Ini
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengarang</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($kategori->bukus()->take(10)->get() as $buku)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $buku->judul }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">{{ $buku->pengarang ?: 'Anonim' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            @if($buku->status == 'available')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <i class="bi bi-check-circle mr-1"></i>
                                                    Tersedia
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ $buku->status }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($kategori->bukus()->count() > 10)
                            <div class="text-center mt-4">
                                <p class="text-sm text-gray-600">
                                    Menampilkan 10 dari {{ $kategori->bukus()->count() }} buku
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-gear text-blue-500 mr-2"></i>
                        Aksi Cepat
                    </h3>
                    <div class="space-y-3">
                        <a href="{{ route('admin.kategori.edit', $kategori) }}" 
                           class="block w-full text-center px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-medium hover:from-blue-700 hover:to-indigo-700 transition-all transform hover:scale-105 shadow-lg">
                            <i class="bi bi-pencil mr-2"></i>
                            Edit Kategori
                        </a>
                        <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-delete w-full px-4 py-3 bg-white border border-red-300 rounded-lg font-medium text-red-600 hover:bg-red-50 transition-colors">
                                <i class="bi bi-trash mr-2"></i>
                                Hapus Kategori
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-eye text-blue-500 mr-2"></i>
                        Preview Badge
                    </h3>
                    <div class="text-center">
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-lg font-medium" 
                              style="background-color: {{ $kategori->warna }}20; color: {{ $kategori->warna }}; border: 1px solid {{ $kategori->warna }};">
                            <i class="bi bi-tag-fill mr-2"></i>
                            {{ $kategori->nama_kategori }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
@endsection
