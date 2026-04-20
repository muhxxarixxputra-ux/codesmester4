<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    // BUKA KURUNG KELAS DI SINI

    public function index()
    {
        $anggota = Anggota::orderBy('id', 'desc')->get();
        return view('v_anggota.index', [
            'judul' => 'Data Anggota',
            'index' => $anggota
        ]);
    }

    public function create()
    {
        return view('v_anggota.create', [
            'judul' => 'Tambah Data Anggota'
        ]);
    }

    public function store(Request $request)
    {
        Anggota::create([
            'nama' => $request->nama,
            'hp'   => $request->hp,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Data berhasil ditambah');
    }

    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Data berhasil dihapus');
    }

    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('v_anggota.edit', [
            'judul' => 'Edit Data Anggota',
            'anggota' => $anggota
        ]);
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->update([
            'nama' => $request->nama,
            'hp'   => $request->hp,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Data berhasil diupdate');
    }
} // <--- TUTUP KURUNG KELAS DI SINI (Paling bawah)