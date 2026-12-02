<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Services\TopsisService;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function __construct(private readonly TopsisService $topsisService)
    {
    }

    public function index()
    {
        return redirect()->route('topsis.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:kriterias,kode',
            'nama' => 'required|string|max:255',
            'sifat' => 'required|in:benefit,cost',
            'bobot_awal' => 'required|integer|min:1|max:10',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $validated['bobot'] = 0;
        Kriteria::create($validated);
        $this->topsisService->normalizeWeights();

        return back()->with('success', "Kriteria {$validated['kode']} berhasil ditambahkan dan seluruh bobot telah dinormalisasi.");
    }

    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, $id)
    {
        $kriteria = Kriteria::findOrFail($id);

        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:kriterias,kode,' . $kriteria->id,
            'nama' => 'required|string|max:255',
            'sifat' => 'required|in:benefit,cost',
            'bobot_awal' => 'required|integer|min:1|max:10',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $kriteria->update($validated);
        $this->topsisService->normalizeWeights();

        return redirect()->route('topsis.index')
            ->with('success', "Kriteria {$kriteria->kode} berhasil diperbarui dan bobot dinormalisasi ulang.");
    }

    /**
     * Batch-update 1-10 raw weights from the dashboard sliders/inputs and re-normalize.
     */
    public function updateWeights(Request $request)
    {
        $validated = $request->validate([
            'weights' => 'required|array|min:1',
            'weights.*' => 'required|integer|min:1|max:10',
        ]);

        foreach ($validated['weights'] as $kriteriaId => $rawWeight) {
            Kriteria::whereKey($kriteriaId)->update(['bobot_awal' => $rawWeight]);
        }

        $this->topsisService->normalizeWeights();

        return back()->with('success', 'Seluruh bobot kriteria (skala 1-10) berhasil disimpan dan dinormalisasi.');
    }

    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kode = $kriteria->kode;

        $kriteria->penilaians()->delete();
        $kriteria->delete();
        $this->topsisService->normalizeWeights();

        return redirect()->route('topsis.index')
            ->with('success', "Kriteria {$kode} berhasil dihapus dan sisa bobot dinormalisasi ulang.");
    }
}
