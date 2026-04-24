@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card p-4 shadow-sm border-0">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="fw-bold text-primary">Tambah Peminjaman</h3>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <hr>

        {{-- Notifikasi Error Stok dari Controller --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            {{-- Pilihan Anggota --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Anggota</label>
                <select name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
                    <option value="" selected disabled>-- Pilih Anggota --</option>
                    @foreach($anggota as $a)
                        <option value="{{ $a->id }}" {{ old('anggota_id') == $a->id ? 'selected' : '' }}>
                            {{ $a->nama }} (ID: {{ $a->id }})
                        </option>
                    @endforeach
                </select>
                @error('anggota_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Pilihan Buku --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Judul Buku</label>
                <select name="buku_id" class="form-select @error('buku_id') is-invalid @enderror" required>
                    <option value="" selected disabled>-- Pilih Buku --</option>
                    @foreach($buku as $b)
                        @if($b->jumlah > 0)
                            <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->judul }} — [Stok: {{ $b->jumlah }}]
                            </option>
                        @else
                            <option value="{{ $b->id }}" disabled class="text-danger">
                                {{ $b->judul }} — [STOK KOSONG]
                            </option>
                        @endif
                    @endforeach
                </select>
                <small class="text-muted fst-italic">*Buku yang stoknya kosong tidak dapat dipilih.</small>
                @error('buku_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Tanggal Pinjam & Kembali --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" 
                               value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Estimasi Pengembalian</label>
                        <input type="date" name="tanggal_kembali" class="form-control" 
                               value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}" required>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold">
                    <i class="bi bi-check-circle"></i> Proses Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection