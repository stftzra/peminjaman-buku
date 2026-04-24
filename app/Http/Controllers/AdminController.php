<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\PeminjamanTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'totalAnggota' => User::where('role', 'user')->count(),
            'totalBuku' => Buku::count(),
            'totalStok' => Buku::sum('stock'),
            'dipinjam' => PeminjamanTransaction::where('status', 'borrowed')->count(),
            'pending' => PeminjamanTransaction::where('status', 'pending')->count(),
            'return_requested' => PeminjamanTransaction::where('status', 'return_requested')->count(),
            'terlambat' => PeminjamanTransaction::where('status', 'borrowed')
                ->where('due_date', '<', now())->count(),
            'dikembalikan' => PeminjamanTransaction::where('status', 'returned')->count(),
            'totalDenda' => PeminjamanTransaction::where('status', 'returned')
                ->where('late_fee', '>', 0)->sum('late_fee'),
        ];

        // Chart data untuk grafik peminjaman per bulan
        $chartData = PeminjamanTransaction::select(
                DB::raw('DATE_FORMAT(borrow_date, "%M %Y") as bulan'),
                DB::raw('COUNT(*) as total'),
                DB::raw('MIN(borrow_date) as min_date')
            )
            ->where('borrow_date', '>=', Carbon::now()->subMonths(6))
            ->groupBy('bulan')
            ->orderBy('min_date', 'asc')
            ->get();

        return view('dashboard', compact('stats', 'chartData'));
    }

    public function users()
    {
        $users = User::where('role', 'user')
            ->when(request('search'), function($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => 'user',
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
        ]);

        $user->update($request->all());

        return redirect()->route('admin.users')->with('success', 'User berhasil diupdate');
    }

    public function deleteUser(User $user)
    {
        if ($user->peminjamanTransactions()->borrowed()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus user yang masih memiliki peminjaman aktif');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus');
    }

    // Transaksi
    public function transactions()
    {
        $query = PeminjamanTransaction::with(['user', 'buku']);

        if (request('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('buku', function($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $transactions = $query->latest()->paginate(10);

        return view('admin.transactions.index', compact('transactions'));
    }

    public function approveTransaction(PeminjamanTransaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Transaksi ini tidak dapat disetujui');
        }

        // Update status ke borrowed (tanggal sudah di-set saat create)
        $transaction->update([
            'status' => 'borrowed',
        ]);

        return back()->with('success', 'Peminjaman disetujui');
    }

    public function rejectTransaction(PeminjamanTransaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Transaksi ini tidak dapat ditolak');
        }

        // Update status ke rejected
        $transaction->update([
            'status' => 'rejected',
        ]);

        // Kembalikan stok buku karena ditolak
        $transaction->buku->increment('stock');
        $transaction->buku->decrement('borrowed_count');

        return back()->with('success', 'Peminjaman ditolak, stok dikembalikan');
    }

    public function approveReturn(PeminjamanTransaction $transaction, Request $request)
    {
        if ($transaction->status !== 'borrowed' && $transaction->status !== 'return_requested') {
            return back()->with('error', 'Transaksi ini tidak dapat dikembalikan');
        }

        // Tentukan jenis denda
        $fineType = $request->input('fine_type', 'late');
        $lateFee = 0;

        if ($fineType == 'late') {
            $lateFee = $transaction->calculateLateFee();
        } elseif ($fineType == 'lost') {
            $lateFee = $transaction->calculateLostFee();
        } elseif ($fineType == 'damaged') {
            $lateFee = $transaction->calculateDamagedFee();
        }

        // Update transaction
        $transaction->update([
            'return_date' => now(),
            'status' => 'returned',
            'late_fee' => $lateFee,
            'fine_type' => $fineType,
        ]);

        // Kembalikan stok buku hanya jika tidak hilang
        if ($fineType != 'lost') {
            $transaction->buku->increment('stock');
        }

        $message = 'Buku berhasil dikembalikan';
        if ($lateFee > 0) {
            $message .= '. Denda: Rp ' . number_format($lateFee, 0, ',', '.');
        }

        return back()->with('success', $message);
    }
}
