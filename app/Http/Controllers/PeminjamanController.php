<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])->latest()->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $buku = Buku::where('jumlah', '>', 0)->get();
        $anggota = Anggota::all();
        return view('peminjaman.create', compact('buku', 'anggota'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id'      => 'required|exists:anggotas,id',
            'buku_id'         => 'required|exists:bukus,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->jumlah <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok buku habis!');
        }

        DB::transaction(function () use ($request, $buku) {
            Peminjaman::create([
                'anggota_id'      => $request->anggota_id,
                'buku_id'         => $request->buku_id,
                'tanggal_pinjam'  => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status'          => 'dipinjam',
                'denda'           => 0
            ]);

            $buku->decrement('jumlah');
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function kembali($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status == 'kembali' || $peminjaman->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Buku ini sudah dikembalikan.');
        }
        
        $tglSekarang = Carbon::now();
        $tglHarusKembali = Carbon::parse($peminjaman->tanggal_kembali);
        
        $denda = 0;
        if ($tglSekarang->gt($tglHarusKembali)) {
            $selisihHari = $tglSekarang->diffInDays($tglHarusKembali);
            $denda = $selisihHari * 1000;
        }

        DB::transaction(function () use ($peminjaman, $tglSekarang, $denda) {
            $peminjaman->update([
                'status' => 'kembali',
                'tanggal_kembali_asli' => $tglSekarang->toDateString(),
                'denda' => $denda,
            ]);

            $buku = Buku::find($peminjaman->buku_id);
            if ($buku) {
                $buku->increment('jumlah');
            }
        });

        return redirect()->route('peminjaman.index')->with('success', 'Buku dikembalikan. Denda: Rp ' . number_format($denda));
    }

    public function perpanjang($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status == 'kembali') {
            return redirect()->back()->with('error', 'Tidak bisa memperpanjang buku yang sudah kembali.');
        }

        $tanggalBaru = Carbon::parse($peminjaman->tanggal_kembali)->addDays(7);
        $peminjaman->update(['tanggal_kembali' => $tanggalBaru->toDateString()]);

        return redirect()->route('peminjaman.index')->with('success', 'Diperpanjang hingga ' . $tanggalBaru->format('d M Y'));
    }

    /**
     * Fitur Laporan (Filter Tanggal & Export PDF)
     */
    public function laporan(Request $request)
    {
        $tglMulai = $request->tglMulai;
        $tglSelesai = $request->tglSelesai;

        $query = Peminjaman::with(['anggota', 'buku']);

        if ($tglMulai && $tglSelesai) {
            $query->whereBetween('tanggal_pinjam', [$tglMulai, $tglSelesai]);
        }

        $data = $query->latest()->get();
        $totalDenda = $data->sum('denda');

        if ($request->type == 'pdf') {
            // PERBAIKAN FATAL: Memanggil Full Namespace Barryvdh secara langsung
            // Hal ini untuk menghindari error "Class not found" meskipun aliasing bermasalah.
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('peminjaman.laporan_pdf', compact('data', 'tglMulai', 'tglSelesai', 'totalDenda'));
            
            $pdf->setPaper('a4', 'portrait');
            
            $filename = 'Laporan-Peminjaman-' . ($tglMulai ?? 'Semua') . '.pdf';
            return $pdf->download($filename);
        }

        return view('peminjaman.index', [
            'peminjaman' => $data,
            'tglMulai'   => $tglMulai,
            'tglSelesai' => $tglSelesai
        ]);
    }
}