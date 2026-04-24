@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Detail Kategori</h1>
                <p class="text-gray-600">Informasi lengkap tentang kategori "{{ $kategori->nama_kategori }}"</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.kategori.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Kembali
                </a>
                <a href="{{ route('admin.kategori.edit', $kategori) }}" 
                   class="px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg font-medium shadow-lg hover:shadow-xl transition-all">
                    <i class="bi bi-pencil mr-2"></i>
                    Edit
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Detail Info -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="rounded-full flex items-center justify-center mr-4" style="background: linear-gradient(135deg, #3b82f6, #6366f1); width: 64px; height: 64px;">
                            <i class="bi bi-tag-fill text-white text-3xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $kategori->nama_kategori }}</h2>
                            <div class="flex items-center mt-2">
                                <span class="px-2 py-1 text-sm font-medium rounded" 
                                      style="background-color: {{ $kategori->warna }}20; color: {{ $kategori->warna }}; border: 1px solid {{ $kategori->warna }};">
                                    <i class="bi bi-palette mr-1"></i>
                                    {{ $kategori->warna }}
                                </span>
                                <span class="text-gray-500 text-sm ml-3">
                                    Urutan: {{ $kategori->urutan }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h3>
                        <p class="text-gray-600">
                            {{ $kategori->deskripsi ?: 'Tidak ada deskripsi' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-blue-50 rounded-lg p-4 text-center">
                            <div class="text-3xl font-bold text-blue-600">{{ $kategori->bukus()->count() }}</div>
                            <div class="text-gray-500 text-sm">Total Buku</div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 text-center">
                            <div class="text-3xl font-bold text-green-600">{{ $kategori->bukus()->where('status', 'available')->count() }}</div>
                            <div class="text-gray-500 text-sm">Tersedia</div>
                        </div>
                        <div class="bg-amber-50 rounded-lg p-4 text-center">
                            <div class="text-3xl font-bold text-amber-600">{{ $kategori->bukus()->where('status', '!=', 'available')->count() }}</div>
                            <div class="text-gray-500 text-sm">Dipinjam</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Books List -->
            @if($kategori->bukus()->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 mt-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-book text-blue-600 mr-2"></i>
                            Buku dalam Kategori Ini
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengarang</th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kategori->bukus()->take(10)->get() as $buku)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium">{{ $buku->judul }}</td>
                                        <td class="px-4 py-3 text-gray-500">{{ $buku->pengarang ?: 'Anonim' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if($buku->status == 'available')
                                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                                    <i class="bi bi-check-circle mr-1"></i>
                                                    Tersedia
                                                </span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-medium">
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
                                <p class="text-gray-500 text-sm">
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
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-gear text-blue-600 mr-2"></i>
                        Aksi Cepat
                    </h3>
                    <div class="space-y-2">
                        <a href="{{ route('admin.kategori.edit', $kategori) }}" 
                           class="block w-full text-center px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg font-medium shadow-lg hover:shadow-xl transition-all">
                            <i class="bi bi-pencil mr-2"></i>
                            Edit Kategori
                        </a>
                        <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-delete w-full px-4 py-3 border border-red-300 text-red-600 rounded-lg font-medium hover:bg-red-50 transition-colors">
                                <i class="bi bi-trash mr-2"></i>
                                Hapus Kategori
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-eye text-blue-600 mr-2"></i>
                        Preview Badge
                    </h3>
                    <div class="text-center">
                        <span class="px-4 py-2 font-medium rounded" 
                              style="background-color: {{ $kategori->warna }}20; color: {{ $kategori->warna }}; border: 1px solid {{ $kategori->warna }}; font-size: 1rem;">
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
