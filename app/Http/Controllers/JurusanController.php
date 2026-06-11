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

    public function exportCsv()
    {
        $fileName = 'jurusan.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=" . $fileName,
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Nama Jurusan', 'Akreditasi']);

            $jurusans = Jurusan::all();

            foreach ($jurusans as $item) {
                fputcsv($file, [
                    $item->id_jurusan,
                    $item->nama_jurusan,
                    $item->akreditasi
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportExcel()
    {
        $jurusans = Jurusan::all();

        return response()
            ->view('jurusan.excel', compact('jurusans'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=jurusan.xls');
    }

    public function print()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.print', compact('jurusans'));
    }
}
