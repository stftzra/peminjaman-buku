<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PeminjamanTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'buku_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'late_fee',
        'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'late_fee' => 'integer',
    ];

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    // Helper methods
    public function isOverdue()
    {
        return $this->status === 'borrowed' && Carbon::now()->gt($this->due_date);
    }

    public function getLateDays()
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        
        return Carbon::now()->diffInDays($this->due_date);
    }

    public function calculateLateFee($feePerDay = 5000)
    {
        return $this->getLateDays() * $feePerDay;
    }

    public function calculateLostFee($fee = 50000)
    {
        return $fee;
    }

    public function calculateDamagedFee($fee = 50000)
    {
        return $fee;
    }

    public function markAsReturned()
    {
        $this->update([
            'return_date' => now(),
            'status' => 'returned',
            'late_fee' => $this->calculateLateFee()
        ]);

        // Kembalikan stok buku
        if ($this->buku) {
            $this->buku->increment('stock');
        }
    }

    // Approve peminjaman - kurangi stok
    public function approveBorrow()
    {
        $this->update([
            'status' => 'borrowed',
            'borrow_date' => now(),
            'due_date' => now()->addDays(7),
        ]);

        // Kurangi stok buku
        if ($this->buku) {
            $this->buku->decrement('stock');
            $this->buku->increment('borrowed_count');
        }
    }

    // Reject peminjaman
    public function rejectBorrow()
    {
        $this->update([
            'status' => 'rejected',
        ]);
    }

    // Approve pengembalian
    public function approveReturn()
    {
        $this->update([
            'return_date' => now(),
            'status' => 'returned',
            'late_fee' => $this->calculateLateFee(),
        ]);

        // Kembalikan stok buku
        if ($this->buku) {
            $this->buku->increment('stock');
        }
    }

    // Reject pengembalian
    public function rejectReturn()
    {
        $this->update([
            'status' => 'borrowed',
            'return_requested_at' => null,
        ]);
    }

    // Scopes
    public function scopeBorrowed($query)
    {
        return $query->where('status', 'borrowed');
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'borrowed')
                    ->where('due_date', '<', now());
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('borrow_date', now()->month)
                    ->whereYear('borrow_date', now()->year);
    }
}
