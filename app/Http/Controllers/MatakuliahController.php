<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        // Eager Loading relasi jurusan
        $matakuliahs = Matakuliah::with('jurusan')->get();
        return view('matakuliah.index', compact('matakuliahs'));
    }

    public function create()
    {
        // Ambil data jurusan untuk dropdown
        $jurusans = Jurusan::all();
        return view('matakuliah.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        Matakuliah::create($validated);

        return redirect()->route('matakuliahs.index')->with('success', 'Data Matakuliah berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $matakuliah = Matakuliah::with('jurusan')->findOrFail($id);
        return view('matakuliah.show', compact('matakuliah'));
    }

    public function edit(string $id)
    {
        $matakuliah = Matakuliah::findOrFail($id);
        // Ambil data jurusan untuk dropdown
        $jurusans = Jurusan::all();
        return view('matakuliah.edit', compact('matakuliah', 'jurusans'));
    }

    public function update(Request $request, string $id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        $validated = $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        $matakuliah->update($validated);

        return redirect()->route('matakuliahs.index')->with('success', 'Data Matakuliah berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $matakuliah = Matakuliah::findOrFail($id);
        $matakuliah->delete();

        return redirect()->route('matakuliahs.index')->with('success', 'Data Matakuliah berhasil dihapus.');
    }
}
