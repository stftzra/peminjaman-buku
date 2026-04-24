<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::when(request('search'), function($query, $search) {
                $query->where('judul', 'like', "%{$search}%")
                      ->orWhere('pengarang', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%");
            })
            ->when(request('status'), function($query, $status) {
                if ($status === 'available') {
                    $query->where('status', 'available');
                } elseif ($status === 'borrowed') {
                    $query->where('status', 'borrowed');
                }
            })
            ->latest()
            ->paginate(10);

        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'nullable|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'lokasi' => 'nullable|string|max:255',
            'kategori_id' => 'nullable|integer|exists:kategoris,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'stock' => 'required|integer|min:0',
        ]);

        $data = $request->except('cover');
        $data['status'] = 'available';
        $data['borrowed_count'] = 0;

        if ($request->hasFile('cover')) {
            $cover = $request->file('cover');
            $coverPath = $cover->store('covers', 'public');
            $data['cover'] = $coverPath;
        }

        Buku::create($data);
        
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Buku $buku)
    {
        $buku->load(['activeBorrowings' => function($query) {
            $query->with('user');
        }]);

        return view('buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'nullable|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'lokasi' => 'nullable|string|max:255',
            'kategori_id' => 'nullable|integer|exists:kategoris,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:available,borrowed,unavailable',
        ]);

        $data = $request->except('cover');

        if ($request->hasFile('cover')) {
            // Delete old cover
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            
            $cover = $request->file('cover');
            $coverPath = $cover->store('covers', 'public');
            $data['cover'] = $coverPath;
        }

        $buku->update($data);
        
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diupdate.');
    }

    public function destroy(Buku $buku)
    {
        // Check if book has active borrowings
        if ($buku->activeBorrowings()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus buku yang sedang dipinjam');
        }

        // Delete cover if exists
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();
        
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}
