<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Buku;
use App\Models\PeminjamanTransaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil statistik dasar
        $totalAnggota = User::where('role', 'user')->count();
        $totalBuku = Buku::count();
        
        // 2. Statistik peminjaman menggunakan model baru
        $dipinjam = 0;
        $terlambat = 0;
        $dikembalikan = 0;
        
        try {
            $dipinjam = PeminjamanTransaction::where('status', 'borrowed')->count();
            $terlambat = PeminjamanTransaction::where('status', 'borrowed')
                ->where('due_date', '<', now())->count();
            $dikembalikan = PeminjamanTransaction::where('status', 'returned')->count();
        } catch (\Illuminate\Database\QueryException $e) {
            // If table doesn't exist, use default values of 0
            $dipinjam = 0;
            $terlambat = 0;
            $dikembalikan = 0;
        }
        
        $totalDenda = 0;
        
        try {
            $totalDenda = PeminjamanTransaction::where('status', 'returned')->sum('late_fee');
        } catch (\Illuminate\Database\QueryException $e) {
            // If table doesn't exist, use default value of 0
            $totalDenda = 0;
        }

        // 3. Ambil data chart (6 bulan terakhir)
        $chartData = collect();
        
        try {
            $chartData = PeminjamanTransaction::select(
                DB::raw("MONTHNAME(borrow_date) as bulan"),
                DB::raw("COUNT(*) as total")
            )
            ->whereYear('borrow_date', date('Y'))
            ->groupBy(DB::raw("MONTH(borrow_date)"), DB::raw("MONTHNAME(borrow_date)"))
            ->orderBy(DB::raw("MONTH(borrow_date)"))
            ->get();
        } catch (\Illuminate\Database\QueryException $e) {
            // If borrow_date column doesn't exist, provide empty chart data
            $chartData = collect();
        }

        return view('dashboard', compact(
            'totalAnggota',
            'totalBuku',
            'dipinjam',
            'terlambat',
            'dikembalikan',
            'totalDenda',
            'chartData'
        ));
    }
}