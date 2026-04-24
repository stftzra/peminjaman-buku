<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    // Menghubungkan ke tabel yang benar sesuai database kamu
    protected $table = 'peminjamans';

    protected $fillable = [
        'anggota_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'denda'
    ];

    /**
     * Casting kolom agar otomatis terbaca sebagai objek Carbon/Tanggal.
     * Ini penting supaya fungsi perpanjang (addDays) tidak error!
     */
    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    /**
     * Relasi ke Anggota (Satu peminjaman dimiliki oleh satu anggota)
     */
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    /**
     * Relasi ke Buku (Satu peminjaman mencatat satu buku)
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}