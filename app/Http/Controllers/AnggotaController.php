<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::all();
        return view('anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'=>'required|unique:anggotas',
            'nama'=>'required',
            'tempat_lahir'=>'required',
            'tanggal_lahir'=>'required|date',
            'jenis_kelamin'=>'required',
            'program_studi'=>'required'
        ]);

        Anggota::create($request->all());
        return redirect()->route('anggota.index')->with('success','Data anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'nim'=>'required|unique:anggotas,nim,'.$anggota->id,
            'nama'=>'required',
            'tempat_lahir'=>'required',
            'tanggal_lahir'=>'required|date',
            'jenis_kelamin'=>'required',
            'program_studi'=>'required'
        ]);

        $anggota->update($request->all());
        return redirect()->route('anggota.index')->with('success','Data anggota berhasil diupdate.');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success','Data anggota berhasil dihapus.');
    }
}
