<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        // Eager Loading relasi jurusan & Fitur Search
        $query = Mahasiswa::with('jurusan');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
        }

        // Pagination
        $mahasiswas = $query->paginate(10);
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        // Ambil data jurusan untuk dropdown
        $jurusans = Jurusan::all();
        return view('mahasiswa.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|unique:mahasiswas,nim|max:255',
            'nama' => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswas.index')->with('success', 'Data Mahasiswa berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::with('jurusan')->findOrFail($id);
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        // Ambil data jurusan untuk dropdown
        $jurusans = Jurusan::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'jurusans'));
    }

    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            // unique mengabaikan nim mahasiswa yang sedang diedit
            'nim' => 'required|string|max:255|unique:mahasiswas,nim,' . $mahasiswa->id_mahasiswa . ',id_mahasiswa',
            'nama' => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswas.index')->with('success', 'Data Mahasiswa berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswas.index')->with('success', 'Data Mahasiswa berhasil dihapus.');
    }

    public function exportCsv()
    {
        $fileName = 'mahasiswa.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=" . $fileName,
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'NIM', 'Nama', 'Jurusan']);

            $mahasiswas = Mahasiswa::with('jurusan')->get();

            foreach ($mahasiswas as $item) {
                fputcsv($file, [
                    $item->id_mahasiswa,
                    $item->nim,
                    $item->nama,
                    $item->jurusan->nama_jurusan ?? '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportExcel()
    {
        $mahasiswa = Mahasiswa::with('jurusan')->get();

        return response()
            ->view('mahasiswa.excel', compact('mahasiswa'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=mahasiswa.xls');
    }

    public function print()
    {
        $mahasiswa = Mahasiswa::with('jurusan')->get();

        return view('mahasiswa.print', compact('mahasiswa'));
    }
}
