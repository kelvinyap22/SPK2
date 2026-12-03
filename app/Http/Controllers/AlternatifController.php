<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\KriteriaScoreConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlternatifController extends Controller
{
    public function __construct(private readonly KriteriaScoreConverter $scoreConverter)
    {
    }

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

        $kriterias = Kriteria::all()->keyBy('id');
        $autoNotes = [];

        $alt = DB::transaction(function () use ($validated, $kriterias, &$autoNotes) {
            $gaji = null;
            $jarak = null;
            $scores = [];

            foreach ($validated['nilai'] as $kriteriaId => $rawValue) {
                $kriteria = $kriterias->get((int) $kriteriaId);
                $numericRaw = (float) $rawValue;
                $score = $kriteria ? $this->scoreConverter->convert($kriteria, $numericRaw) : $numericRaw;

                if ($kriteria) {
                    $autoType = $this->scoreConverter->detectAutoType($kriteria);
                    if ($autoType === KriteriaScoreConverter::TYPE_GAJI) {
                        $gaji = (int) round($numericRaw);
                        $autoNotes[] = "{$kriteria->kode} = {$score}";
                    } elseif ($autoType === KriteriaScoreConverter::TYPE_JARAK) {
                        $jarak = round($numericRaw, 2);
                        $autoNotes[] = "{$kriteria->kode} = {$score}";
                    }
                }

                $scores[(int) $kriteriaId] = $score;
            }

            $alt = Alternatif::create([
                'kode_alternatif' => $validated['kode_alternatif'],
                'nama' => $validated['nama'],
                'kelas' => $validated['kelas'] ?? null,
                'jurusan' => $validated['jurusan'] ?? null,
                'gaji' => $gaji,
                'jarak' => $jarak,
            ]);

            foreach ($scores as $kriteriaId => $score) {
                Penilaian::create([
                    'alternatif_id' => $alt->id,
                    'kriteria_id' => $kriteriaId,
                    'nilai' => $score,
                ]);
            }

            return $alt;
        });

        $suffix = $autoNotes ? ' (Skor otomatis: ' . implode(', ', $autoNotes) . ')' : '';

        return back()->with('success', "Kandidat {$alt->nama} dan nilai evaluasinya berhasil ditambahkan{$suffix}.");
    }

    public function edit($id)
    {
        $alternatif = Alternatif::with('penilaians')->findOrFail($id);
        $kriterias = Kriteria::orderBy('kode')->get();

        return view('alternatif.edit', compact('alternatif', 'kriterias'));
    }

    public function update(Request $request, $id)
    {
        $alt = Alternatif::with('penilaians')->findOrFail($id);

        $validated = $request->validate([
            'kode_alternatif' => 'required|string|max:20|unique:alternatifs,kode_alternatif,' . $alt->id,
            'nama' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:20',
            'jurusan' => 'nullable|string|max:50',
            'nilai' => 'required|array',
            'nilai.*' => 'nullable|numeric|min:0',
        ]);

        $kriterias = Kriteria::all()->keyBy('id');

        foreach ($validated['nilai'] as $kriteriaId => $rawValue) {
            if (($rawValue === null || $rawValue === '') && !$alt->penilaians->firstWhere('kriteria_id', (int) $kriteriaId)) {
                $kriteria = $kriterias->get((int) $kriteriaId);
                $label = $kriteria ? "{$kriteria->kode} ({$kriteria->nama})" : "#{$kriteriaId}";

                return back()
                    ->withErrors(["nilai.{$kriteriaId}" => "Nilai untuk kriteria {$label} wajib diisi."])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($alt, $validated, $kriterias) {
            $gaji = $alt->gaji;
            $jarak = $alt->jarak;

            foreach ($validated['nilai'] as $kriteriaId => $rawValue) {
                if ($rawValue === null || $rawValue === '') {
                    continue;
                }

                $kriteria = $kriterias->get((int) $kriteriaId);
                $numericRaw = (float) $rawValue;
                $score = $kriteria ? $this->scoreConverter->convert($kriteria, $numericRaw) : $numericRaw;

                if ($kriteria) {
                    $autoType = $this->scoreConverter->detectAutoType($kriteria);
                    if ($autoType === KriteriaScoreConverter::TYPE_GAJI) {
                        $gaji = (int) round($numericRaw);
                    } elseif ($autoType === KriteriaScoreConverter::TYPE_JARAK) {
                        $jarak = round($numericRaw, 2);
                    }
                }

                Penilaian::updateOrCreate(
                    [
                        'alternatif_id' => $alt->id,
                        'kriteria_id' => $kriteriaId,
                    ],
                    [
                        'nilai' => $score,
                    ]
                );
            }

            $alt->update([
                'kode_alternatif' => $validated['kode_alternatif'],
                'nama' => $validated['nama'],
                'kelas' => $validated['kelas'] ?? null,
                'jurusan' => $validated['jurusan'] ?? null,
                'gaji' => $gaji,
                'jarak' => $jarak,
            ]);
        });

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
