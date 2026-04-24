<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\PeminjamanTransaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        
        $stats = [
            'active_borrowings' => $user->peminjamanTransactions()->where('status', 'borrowed')->count(),
            'pending_borrowings' => $user->peminjamanTransactions()->where('status', 'pending')->count(),
            'return_requested' => $user->peminjamanTransactions()->where('status', 'return_requested')->count(),
            'total_borrowed' => $user->peminjamanTransactions()->count(),
            'overdue_books' => $user->peminjamanTransactions()->where('status', 'borrowed')
                ->where('due_date', '<', now())->count(),
            'total_fines' => $user->peminjamanTransactions()->where('status', 'returned')
                ->where('late_fee', '>', 0)->sum('late_fee'),
        ];

        $activeBorrowings = $user->peminjamanTransactions()
            ->whereIn('status', ['borrowed', 'pending', 'return_requested'])
            ->with('buku')
            ->latest()
            ->get();

        $recentTransactions = $user->peminjamanTransactions()
            ->with('buku')
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact('stats', 'activeBorrowings', 'recentTransactions'));
    }

    public function books()
    {
        $query = Buku::query();

        // Pencarian untuk kondisi tertentu
        if (request('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('pengarang', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('penerbit', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if (request('kategori')) {
            $query->where('penerbit', request('kategori'));
        }

        if (request('status')) {
            if (request('status') == 'available') {
                $query->where('stock', '>', 0);
            } elseif (request('status') == 'borrowed') {
                $query->where('stock', 0);
            }
        }

        $books = $query->latest()->paginate(12);

        return view('user.books.index', compact('books'));
    }

    public function showBook(Buku $buku)
    {
        $borrowedCount = $buku->activeBorrowings()->count();
        $availableStock = $buku->getAvailableStock();
        
        return view('user.books.show', compact('buku', 'borrowedCount', 'availableStock'));
    }

    // CRUD Transaksi - CREATE (Pinjam Buku)
    public function borrowBook(Request $request)
    {
        $user = auth()->user();
        $bukuId = $request->input('buku_id');
        $buku = Buku::findOrFail($bukuId);

        // Validasi
        if (!$buku->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam');
        }

        if ($user->activeBorrowings()->where('buku_id', $buku->id)->exists()) {
            return back()->with('error', 'Anda sudah meminjam buku ini');
        }

        if ($user->peminjamanTransactions()->overdue()->exists()) {
            return back()->with('error', 'Anda memiliki buku yang terlambat dikembalikan');
        }

        // Kurangi stok buku saat pinjam
        $buku->decrement('stock');
        $buku->increment('borrowed_count');

        // Create transaction dengan status pending untuk admin approval
        PeminjamanTransaction::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays(7),
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        return redirect()->route('user.transactions')->with('success', 'Peminjaman berhasil! Tanggal pinjam: ' . now()->format('d M Y') . ', Tanggal kembali: ' . now()->addDays(7)->format('d M Y') . '. Status: Belum disetujui. Denda: Rp 5.000/hari jika terlambat, Rp 50.000 jika hilang/rusak.');
    }

    // CRUD Transaksi - READ (Lihat Riwayat)
    public function transactions()
    {
        $user = auth()->user();
        
        $query = $user->peminjamanTransactions()->with('buku');

        // Pencarian untuk kondisi tertentu
        if (request('search')) {
            $search = request('search');
            $query->whereHas('buku', function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('pengarang', 'like', "%{$search}%");
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $transactions = $query->latest()->paginate(10);

        return view('user.transactions.index', compact('transactions'));
    }

    // CRUD Transaksi - UPDATE (Kembalikan Buku)
    public function returnBook(PeminjamanTransaction $transaction)
    {
        $user = auth()->user();
        
        // Validasi kepemilikan
        if ($transaction->user_id !== $user->id) {
            return back()->with('error', 'Anda tidak memiliki akses ke transaksi ini');
        }

        // Validasi status transaksi
        if ($transaction->status !== 'borrowed') {
            $statusMessages = [
                'pending' => 'Transaksi ini masih menunggu persetujuan admin',
                'return_requested' => 'Anda sudah mengajukan pengembalian untuk buku ini',
                'returned' => 'Buku ini sudah dikembalikan',
                'rejected' => 'Transaksi ini telah ditolak admin',
            ];
            
            $message = $statusMessages[$transaction->status] ?? 'Status transaksi tidak valid untuk pengembalian';
            return back()->with('error', $message);
        }

        // Validasi buku masih ada
        if (!$transaction->buku) {
            return back()->with('error', 'Buku tidak ditemukan dalam database');
        }

        // Validasi tanggal peminjaman (minimal dipinjam 1 hari)
        if ($transaction->borrow_date->isAfter(now()->subDay())) {
            return back()->with('error', 'Buku harus dipinjam minimal 1 hari sebelum dapat dikembalikan');
        }

        // Cek apakah sudah ada pengajuan pengembalian
        if ($transaction->return_requested_at) {
            return back()->with('error', 'Anda sudah mengajukan pengembalian untuk buku ini. Silakan tunggu persetujuan admin.');
        }

        // Hitung denda jika terlambat
        $lateDays = $transaction->getLateDays();
        $lateFee = 0;
        if ($lateDays > 0) {
            $lateFee = $transaction->calculateLateFee();
        }

        // Update status untuk admin approval
        $transaction->update([
            'status' => 'return_requested',
            'return_requested_at' => now(),
        ]);

        // Buat pesan sukses dengan informasi denda
        $successMessage = 'Permintaan pengembalian berhasil diajukan, menunggu persetujuan admin';
        if ($lateFee > 0) {
            $successMessage .= '. Denda keterlambatan: Rp ' . number_format($lateFee, 0, ',', '.') . ' (' . $lateDays . ' hari)';
        }

        return back()->with('success', $successMessage);
    }

    public function profile()
    {
        $user = auth()->user();
        $stats = [
            'total_borrowed' => $user->peminjamanTransactions()->count(),
            'active_borrowings' => $user->activeBorrowings()->count(),
            'overdue_books' => $user->peminjamanTransactions()->overdue()->count(),
            'total_fines' => $user->peminjamanTransactions()->returned()->sum('late_fee'),
        ];
        
        return view('user.profile', compact('user', 'stats'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profile berhasil diperbarui');
    }
}
