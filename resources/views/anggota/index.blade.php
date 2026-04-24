@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-primary mb-0">
                <i class="bi bi-people me-2"></i>Daftar Anggota 
            </h5>
            <a href="{{ route('anggota.create') }}" class="btn btn-primary btn-sm px-3 rounded-pill shadow-sm">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Anggota
            </a>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 text-secondary small text-uppercase" style="width: 15%">NIM</th>
                            <th class="text-secondary small text-uppercase" style="width: 20%">Nama Lengkap</th>
                            <th class="text-secondary small text-uppercase" style="width: 20%">TTL</th>
                            <th class="text-center text-secondary small text-uppercase">L/P</th>
                            <th class="text-secondary small text-uppercase">Program Studi</th>
                            <th class="text-center pe-4 text-secondary small text-uppercase" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggotas as $anggota)
                        <tr>
                            <td class="ps-4 fw-bold text-secondary">{{ $anggota->nim }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $anggota->nama }}</div>
                            </td>
                            <td>
                                <div class="small text-dark"><i class="bi bi-geo-alt me-1 text-primary"></i>{{ $anggota->tempat_lahir }}</div>
                                <div class="small text-muted"><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($anggota->tanggal_lahir)->format('d M Y') }}</div>
                            </td>
                            <td class="text-center">
                                @if($anggota->jenis_kelamin == 'L')
                                    <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle" style="width: 30px;" title="Laki-laki">L</span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle" style="width: 30px;" title="Perempuan">P</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-normal">
                                    {{ $anggota->program_studi }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('anggota.edit', $anggota->id) }}" class="btn btn-sm btn-outline-warning border-0 rounded-circle" title="Edit Data">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle btn-delete" title="Hapus Anggota">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-person-x fs-1 d-block mb-3 opacity-25"></i>
                                    <p class="mb-0">Belum ada data anggota perpustakaan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

<script>
    document.querySelectorAll('.btn-delete').forEach(function(button) {
        button.addEventListener('click', function() {
            let form = this.closest('form');
            Swal.fire({
                title: 'Hapus Anggota?',
                text: "Data anggota dan riwayatnya akan terhapus secara permanen!",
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