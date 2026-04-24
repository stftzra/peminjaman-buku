@extends('layouts.app')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Kategori</h1>
                <p class="text-gray-600">Perbarui informasi kategori "{{ $kategori->nama_kategori }}"</p>
            </div>
            <div>
                <a href="{{ route('admin.kategori.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6">
                    <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Nama Kategori -->
                        <div class="mb-6">
                            <label for="nama_kategori" class="block text-sm font-semibold text-gray-900 mb-2">
                                Nama Kategori <span class="text-red-600">*</span>
                            </label>
                            <input type="text" 
                                   id="nama_kategori" 
                                   name="nama_kategori" 
                                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}" 
                                   placeholder="Contoh: Fiksi, Non-Fiksi, Sains, dll."
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('nama_kategori') border-red-500 @enderror">
                            @error('nama_kategori')
                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-6">
                            <label for="deskripsi" class="block text-sm font-semibold text-gray-900 mb-2">
                                Deskripsi
                            </label>
                            <textarea id="deskripsi" 
                                      name="deskripsi" 
                                      rows="4" 
                                      placeholder="Deskripsi singkat tentang kategori ini..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Warna dan Urutan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Warna -->
                            <div>
                                <label for="warna" class="block text-sm font-semibold text-gray-900 mb-2">
                                    Warna Badge <span class="text-red-600">*</span>
                                </label>
                                <div class="flex items-center gap-3">
                                    <div id="colorPreview" 
                                         class="rounded-lg border shadow-sm flex items-center justify-center"
                                         style="width: 48px; height: 48px; background-color: {{ $kategori->warna }};">
                                        <i class="bi bi-tag-fill text-white"></i>
                                    </div>
                                    <input type="color" 
                                           id="warna" 
                                           name="warna" 
                                           value="{{ $kategori->warna }}" 
                                           required
                                           class="h-12 w-20 border border-gray-300 rounded-lg cursor-pointer">
                                    <input type="text" 
                                           id="warnaText" 
                                           value="{{ $kategori->warna }}" 
                                           readonly
                                           class="flex-1 px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm font-mono">
                                </div>
                                @error('warna')
                                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                @enderror
                                <div class="text-gray-500 text-sm mt-1">Pilih warna untuk badge kategori</div>
                            </div>

                            <!-- Urutan -->
                            <div>
                                <label for="urutan" class="block text-sm font-semibold text-gray-900 mb-2">
                                    Urutan Tampil
                                </label>
                                <input type="number" 
                                       id="urutan" 
                                       name="urutan" 
                                       value="{{ old('urutan', $kategori->urutan) }}" 
                                       min="0" 
                                       placeholder="0"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('urutan') border-red-500 @enderror">
                                @error('urutan')
                                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                @enderror
                                <div class="text-gray-500 text-sm mt-1">Angka kecil akan tampil lebih dulu</div>
                            </div>
                        </div>

                        <!-- Status Aktif -->
                        <div class="mb-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label for="is_active" class="block text-sm font-semibold text-gray-900 mb-0">
                                        Status Aktif
                                    </label>
                                    <div class="text-gray-500 text-sm">Kategori aktif akan ditampilkan di form buku</div>
                                </div>
                                <div class="relative">
                                    <input type="checkbox" id="is_active" name="is_active" @if(old('is_active', $kategori->is_active)) checked @endif class="sr-only peer">
                                    <label for="is_active" class="relative inline-flex h-6 w-11 items-center rounded-full bg-gray-200 peer-checked:bg-blue-600 peer-focus:ring-2 peer-focus:ring-blue-500 cursor-pointer transition-colors">
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform peer-checked:translate-x-6"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end gap-2 pt-4 border-t border-gray-200">
                            <a href="{{ route('admin.kategori.index') }}" 
                               class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                <i class="bi bi-x-lg mr-2"></i>
                                Batal
                            </a>
                            <button type="submit" 
                                    class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg font-medium shadow-lg hover:shadow-xl transition-all">
                                <i class="bi bi-pencil mr-2"></i>
                                Update Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="lg:col-span-1">
            <!-- Kategori Info Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-info-circle text-blue-600 mr-2"></i>
                        Informasi Kategori
                    </h3>
                    <div class="flex justify-between py-2 border-b border-gray-200">
                        <span class="text-gray-500 text-sm font-medium">ID</span>
                        <span class="font-mono text-sm">{{ $kategori->id }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-200">
                        <span class="text-gray-500 text-sm font-medium">Dibuat</span>
                        <span class="text-sm">{{ $kategori->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-200">
                        <span class="text-gray-500 text-sm font-medium">Diperbarui</span>
                        <span class="text-sm">{{ $kategori->updated_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-200">
                        <span class="text-gray-500 text-sm font-medium">Jumlah Buku</span>
                        <span class="font-semibold text-sm">{{ $kategori->bukus()->count() }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-500 text-sm font-medium">Status</span>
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
                </div>
            </div>

            <!-- Stats Card -->
            <div class="rounded-xl shadow-sm border border-gray-100 mb-6" style="background: linear-gradient(135deg, #eff6ff, #e0e7ff);">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-bar-chart text-blue-600 mr-2"></i>
                        Statistik
                    </h3>
                    <div class="mb-3">
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-500 text-sm font-medium">Buku dalam Kategori</span>
                            <span class="font-bold text-sm">{{ $kategori->bukus()->count() }}</span>
                        </div>
                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full" style="width: {{ min(100, $kategori->bukus()->count() * 10) }}%;"></div>
                        </div>
                    </div>
                    <div class="pt-2 border-t" style="border-color: rgba(59, 130, 246, 0.2) !important;">
                        <p class="text-gray-500 text-sm">
                            @if($kategori->bukus()->count() > 0)
                                Kategori ini digunakan oleh {{ $kategori->bukus()->count() }} buku
                            @else
                                Belum ada buku dalam kategori ini
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="rounded-xl shadow-sm border border-gray-100" style="background: linear-gradient(135deg, #fef3c7, #fde68a);">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-lightbulb text-amber-600 mr-2"></i>
                        Tips
                    </h3>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="bi bi-check-circle text-amber-600 mr-2 mt-0.5 flex-shrink-0"></i>
                            <span class="text-sm">Gunakan nama yang deskriptif dan mudah dipahami</span>
                        </li>
                        <li class="flex items-start">
                            <i class="bi bi-check-circle text-amber-600 mr-2 mt-0.5 flex-shrink-0"></i>
                            <span class="text-sm">Pilih warna yang kontras untuk keterbacaan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="bi bi-check-circle text-amber-600 mr-2 mt-0.5 flex-shrink-0"></i>
                            <span class="text-sm">Atur urutan untuk kategori yang sering digunakan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="bi bi-check-circle text-amber-600 mr-2 mt-0.5 flex-shrink-0"></i>
                            <span class="text-sm">Non-aktifkan kategori yang tidak lagi digunakan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('warna').addEventListener('input', function(e) {
        const color = e.target.value;
        document.getElementById('colorPreview').style.backgroundColor = color;
        document.getElementById('warnaText').value = color;
    });
</script>
@endsection
