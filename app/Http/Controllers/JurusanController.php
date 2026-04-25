<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::all();
        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:255',
        ]);

        Jurusan::create($validated);

        return redirect()->route('jurusans.index')->with('success', 'Data Jurusan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.show', compact('jurusan'));
    }

    public function edit(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, string $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $validated = $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:255',
        ]);

        $jurusan->update($validated);

        return redirect()->route('jurusans.index')->with('success', 'Data Jurusan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->delete();

        return redirect()->route('jurusans.index')->with('success', 'Data Jurusan berhasil dihapus.');
    }
}
