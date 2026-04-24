@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Tambah Kategori</h1>
                <p class="text-gray-600">Buat kategori baru untuk mengorganisir buku Anda</p>
            </div>
            <a href="{{ route('admin.kategori.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- Form Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Nama Kategori -->
                        <div>
                            <label for="nama_kategori" class="block text-sm font-semibold text-gray-900 mb-2">
                                Nama Kategori <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="nama_kategori" 
                                   name="nama_kategori" 
                                   value="{{ old('nama_kategori') }}" 
                                   placeholder="Contoh: Fiksi, Non-Fiksi, Sains, dll."
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('nama_kategori') border-red-500 @enderror">
                            @error('nama_kategori')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="deskripsi" class="block text-sm font-semibold text-gray-900 mb-2">
                                Deskripsi
                            </label>
                            <textarea id="deskripsi" 
                                      name="deskripsi" 
                                      rows="4" 
                                      placeholder="Deskripsi singkat tentang kategori ini..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Warna dan Urutan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Warna -->
                            <div>
                                <label for="warna" class="block text-sm font-semibold text-gray-900 mb-2">
                                    Warna Badge <span class="text-red-500">*</span>
                                </label>
                                <div class="flex items-center space-x-3">
                                    <div id="colorPreview" 
                                         class="w-12 h-12 rounded-lg border-2 border-gray-300 shadow-sm flex items-center justify-center"
                                         style="background-color: #6c757d;">
                                        <i class="bi bi-tag-fill text-white"></i>
                                    </div>
                                    <input type="color" 
                                           id="warna" 
                                           name="warna" 
                                           value="#6c757d" 
                                           required
                                           class="h-12 w-20 border border-gray-300 rounded-lg cursor-pointer">
                                    <input type="text" 
                                           id="warnaText" 
                                           value="#6c757d" 
                                           readonly
                                           class="flex-1 px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm font-mono">
                                </div>
                                @error('warna')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-sm text-gray-500">Pilih warna untuk badge kategori</p>
                            </div>

                            <!-- Urutan -->
                            <div>
                                <label for="urutan" class="block text-sm font-semibold text-gray-900 mb-2">
                                    Urutan Tampil
                                </label>
                                <input type="number" 
                                       id="urutan" 
                                       name="urutan" 
                                       value="{{ old('urutan', 0) }}" 
                                       min="0" 
                                       placeholder="0"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('urutan') border-red-500 @enderror">
                                @error('urutan')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-sm text-gray-500">Angka kecil akan tampil lebih dulu</p>
                            </div>
                        </div>

                        <!-- Status Aktif -->
                        <div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <label for="is_active" class="text-sm font-semibold text-gray-900">
                                        Status Aktif
                                    </label>
                                    <p class="text-sm text-gray-500 mt-1">Kategori aktif akan ditampilkan di form buku</p>
                                </div>
                                <div class="relative">
                                    <input type="checkbox" 
                                           id="is_active" 
                                           name="is_active" 
                                           checked
                                           class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                            <a href="{{ route('admin.kategori.index') }}" 
                               class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                                <i class="bi bi-x-lg mr-2"></i>
                                Batal
                            </a>
                            <button type="submit" 
                                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg font-medium hover:from-blue-700 hover:to-indigo-700 transition-all transform hover:scale-105 shadow-lg">
                                <i class="bi bi-plus-lg mr-2"></i>
                                Tambah Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- Info Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-info-circle text-blue-500 mr-2"></i>
                        Informasi
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Nama Kategori</p>
                                <p class="text-sm text-gray-600">Nama unik untuk mengidentifikasi jenis buku</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Deskripsi</p>
                                <p class="text-sm text-gray-600">Penjelasan singkat tentang kategori (opsional)</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Warna Badge</p>
                                <p class="text-sm text-gray-600">Warna untuk menampilkan kategori di buku</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Urutan</p>
                                <p class="text-sm text-gray-600">Nomor urutan untuk tampilan teratur</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Status Aktif</p>
                                <p class="text-sm text-gray-600">Hanya kategori aktif yang dapat dipilih</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl shadow-sm border border-amber-200 overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-lightbulb text-amber-500 mr-2"></i>
                        Tips
                    </h3>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="bi bi-check-circle text-amber-500 mr-2 mt-0.5 flex-shrink-0"></i>
                            <span class="text-sm text-gray-700">Gunakan nama yang deskriptif dan mudah dipahami</span>
                        </li>
                        <li class="flex items-start">
                            <i class="bi bi-check-circle text-amber-500 mr-2 mt-0.5 flex-shrink-0"></i>
                            <span class="text-sm text-gray-700">Pilih warna yang kontras untuk keterbacaan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="bi bi-check-circle text-amber-500 mr-2 mt-0.5 flex-shrink-0"></i>
                            <span class="text-sm text-gray-700">Atur urutan untuk kategori yang sering digunakan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="bi bi-check-circle text-amber-500 mr-2 mt-0.5 flex-shrink-0"></i>
                            <span class="text-sm text-gray-700">Non-aktifkan kategori yang tidak lagi digunakan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Update color preview and text
    document.getElementById('warna').addEventListener('input', function(e) {
        const color = e.target.value;
        document.getElementById('colorPreview').style.backgroundColor = color;
        document.getElementById('warnaText').value = color;
    });
</script>
@endsection
