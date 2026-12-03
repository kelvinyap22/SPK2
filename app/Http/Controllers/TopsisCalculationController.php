<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Perhitungan;
use App\Services\TopsisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

class TopsisCalculationController extends Controller
{
    public function __construct(private readonly TopsisService $topsisService)
    {
    }

    public function index()
    {
        $kriterias = Kriteria::orderBy('kode')->get();
        $alternatifs = Alternatif::with('penilaians')->orderBy('kode_alternatif')->get();
        $riwayats = Perhitungan::with(['user', 'hasils.alternatif'])->latest()->get();

        $totalRawWeight = (int) $kriterias->sum('bobot_awal');
        $totalNormalizedWeight = round((float) $kriterias->sum('bobot'), 4);

        $missingScoresCount = 0;
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                if (!$alt->penilaians->firstWhere('kriteria_id', $krit->id)) {
                    $missingScoresCount++;
                }
            }
        }

        return view('topsis.index', compact(
            'kriterias',
            'alternatifs',
            'riwayats',
            'totalRawWeight',
            'totalNormalizedWeight',
            'missingScoresCount'
        ));
    }

    public function hitung(Request $request)
    {
        $validated = $request->validate([
            'nama_sesi' => 'nullable|string|max:255',
            'kuota_penerima' => 'nullable|integer|min:1|max:100',
        ]);

        $namaSesi = $validated['nama_sesi'] ?: 'Seleksi Beasiswa - ' . now()->format('d M Y H:i');
        $kuota = (int) ($validated['kuota_penerima'] ?? 1);

        try {
            $perhitungan = $this->topsisService->calculate($namaSesi, $kuota, Auth::id());
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('topsis.show', $perhitungan->id)
            ->with('success', 'Evaluasi TOPSIS selesai dan berhasil disimpan.');
    }

    public function show($id)
    {
        $perhitungan = Perhitungan::with(['user', 'hasils.alternatif'])->findOrFail($id);
        return view('topsis.show', compact('perhitungan'));
    }

    public function destroy($id)
    {
        $perhitungan = Perhitungan::findOrFail($id);
        $namaSesi = $perhitungan->nama_sesi;
        $perhitungan->delete();

        return redirect()->route('topsis.index')
            ->with('success', "Sesi evaluasi \"{$namaSesi}\" berhasil dihapus.");
    }
}
