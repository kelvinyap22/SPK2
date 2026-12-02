<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_alternatif' => 'required|string|max:20|unique:alternatifs,kode_alternatif',
            'nama' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:20',
            'jurusan' => 'nullable|string|max:50',
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:0',
        ]);

        $alt = Alternatif::create([
            'kode_alternatif' => $validated['kode_alternatif'],
            'nama' => $validated['nama'],
            'kelas' => $validated['kelas'] ?? null,
            'jurusan' => $validated['jurusan'] ?? null,
        ]);

        foreach ($validated['nilai'] as $kriteriaId => $nilai) {
            Penilaian::create([
                'alternatif_id' => $alt->id,
                'kriteria_id' => $kriteriaId,
                'nilai' => $nilai,
            ]);
        }

        return back()->with('success', "Kandidat {$alt->nama} dan nilai evaluasinya berhasil ditambahkan.");
    }

    public function edit($id)
    {
        $alternatif = Alternatif::with('penilaians')->findOrFail($id);
        $kriterias = Kriteria::orderBy('kode')->get();

        return view('alternatif.edit', compact('alternatif', 'kriterias'));
    }

    public function update(Request $request, $id)
    {
        $alt = Alternatif::findOrFail($id);

        $validated = $request->validate([
            'kode_alternatif' => 'required|string|max:20|unique:alternatifs,kode_alternatif,' . $alt->id,
            'nama' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:20',
            'jurusan' => 'nullable|string|max:50',
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:0',
        ]);

        $alt->update([
            'kode_alternatif' => $validated['kode_alternatif'],
            'nama' => $validated['nama'],
            'kelas' => $validated['kelas'] ?? null,
            'jurusan' => $validated['jurusan'] ?? null,
        ]);

        foreach ($validated['nilai'] as $kriteriaId => $nilai) {
            Penilaian::updateOrCreate(
                [
                    'alternatif_id' => $alt->id,
                    'kriteria_id' => $kriteriaId,
                ],
                [
                    'nilai' => $nilai,
                ]
            );
        }

        return redirect()->route('topsis.index')
            ->with('success', "Data kandidat {$alt->nama} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $alt = Alternatif::findOrFail($id);
        $nama = $alt->nama;

        $alt->penilaians()->delete();
        $alt->delete();

        return redirect()->route('topsis.index')
            ->with('success', "Data kandidat {$nama} berhasil dihapus.");
    }
}
