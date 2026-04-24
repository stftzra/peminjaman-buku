<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'isbn',
        'jumlah',
        'lokasi',
        'cover',
        'description',
        'stock',
        'borrowed_count',
        'status',
        'kategori_id'
    ];

    protected $casts = [
        'stock' => 'integer',
        'borrowed_count' => 'integer',
    ];

    // Relasi ke Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Relasi ke PeminjamanTransaction
    public function peminjamanTransactions()
    {
        return $this->hasMany(PeminjamanTransaction::class);
    }

    public function activeBorrowings()
    {
        return $this->hasMany(PeminjamanTransaction::class)
            ->where('status', 'borrowed');
    }

    // Cover URL accessor
    public function getCoverUrlAttribute()
    {
        if ($this->cover) {
            return asset('storage/' . $this->cover);
        }
        return null;
    }

    // Helper methods
    public function isAvailable()
    {
        return $this->status === 'available' && $this->stock > 0;
    }

    public function getAvailableStock()
    {
        return $this->stock - $this->activeBorrowings()->count();
    }

    public function incrementBorrowCount()
    {
        $this->increment('borrowed_count');
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $keyword)
    {
        return $query->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('pengarang', 'like', "%{$keyword}%")
                    ->orWhere('isbn', 'like', "%{$keyword}%");
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('stock', '>', 0);
    }
}
 