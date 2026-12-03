<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Kandidat — SPK Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Ubah Kandidat: {{ $alternatif->nama }}</h5>
                    <a href="{{ route('topsis.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger rounded-3 small">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('alternatif.update', $alternatif->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">NIS / ID Siswa</label>
                                <input type="text" name="kode_alternatif" class="form-control" value="{{ old('kode_alternatif', $alternatif->kode_alternatif) }}" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="{{ old('nama', $alternatif->nama) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kelas / Tingkat</label>
                                <input type="text" name="kelas" class="form-control" value="{{ old('kelas', $alternatif->kelas) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan', $alternatif->jurusan) }}">
                            </div>
                        </div>
                        <hr>
                        <div class="row g-3 mb-4">
                            @foreach($kriterias as $k)
                            @php
                                $val = $alternatif->penilaians->firstWhere('kriteria_id', $k->id)?->nilai;
                                $autoType = $k->autoInputType();
                            @endphp
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">{{ $k->kode }} — {{ $k->nama }}</label>
                                @if($autoType === 'gaji')
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted small">Rp</span>
                                        <input type="number" step="any" min="0" name="nilai[{{ $k->id }}]" class="form-control auto-score-input" data-auto-type="gaji" value="{{ old('nilai.' . $k->id, $alternatif->gaji) }}" placeholder="{{ $val !== null ? 'Skor saat ini: ' . $val : 'cth. 2500000' }}" @required($val === null)>
                                    </div>
                                    <div class="form-text auto-score-preview text-primary" style="font-size: 0.75rem;">
                                        {{ $val !== null && $alternatif->gaji === null ? "Skor tersimpan: {$val} (isi gaji baru untuk ubah)" : 'Konversi otomatis skor 1–10' }}
                                    </div>
                                @elseif($autoType === 'jarak')
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" name="nilai[{{ $k->id }}]" class="form-control auto-score-input" data-auto-type="jarak" value="{{ old('nilai.' . $k->id, $alternatif->jarak) }}" placeholder="{{ $val !== null ? 'Skor saat ini: ' . $val : 'cth. 2.5' }}" @required($val === null)>
                                        <span class="input-group-text bg-light text-muted small">Km</span>
                                    </div>
                                    <div class="form-text auto-score-preview text-primary" style="font-size: 0.75rem;">
                                        {{ $val !== null && $alternatif->jarak === null ? "Skor tersimpan: {$val} (isi jarak baru untuk ubah)" : 'Konversi otomatis skor 1–8' }}
                                    </div>
                                @else
                                    <input type="number" step="any" min="0" name="nilai[{{ $k->id }}]" class="form-control" value="{{ old('nilai.' . $k->id, $val) }}" required>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    function previewGaji(val) {
        if (val <= 0) return { score: 10, label: 'Tidak Berpenghasilan' };
        if (val < 500000) return { score: 9, label: 'Kurang dari Rp 500.000' };
        if (val <= 1000000) return { score: 8, label: 'Rp 500.000 – Rp 1.000.000' };
        if (val <= 1500000) return { score: 7, label: 'Rp 1.000.000 – Rp 1.500.000' };
        if (val <= 2000000) return { score: 6, label: 'Rp 1.500.000 – Rp 2.000.000' };
        if (val <= 2500000) return { score: 5, label: 'Rp 2.000.000 – Rp 2.500.000' };
        if (val <= 3000000) return { score: 4, label: 'Rp 2.500.000 – Rp 3.000.000' };
        if (val <= 3500000) return { score: 3, label: 'Rp 3.000.000 – Rp 3.500.000' };
        if (val <= 4000000) return { score: 2, label: 'Rp 3.500.000 – Rp 4.000.000' };
        return { score: 1, label: 'Diatas Rp 4.000.000' };
    }
    function previewJarak(val) {
        if (val < 1) return { score: 1, label: 'Kurang dari 1 Km' };
        if (val <= 1.5) return { score: 2, label: '1 Km – 1,5 Km' };
        if (val <= 2) return { score: 3, label: '1,5 Km – 2 Km' };
        if (val <= 2.5) return { score: 4, label: '2 Km – 2,5 Km' };
        if (val <= 3) return { score: 5, label: '2,5 Km – 3 Km' };
        if (val <= 3.5) return { score: 6, label: '3 Km – 3,5 Km' };
        if (val <= 4) return { score: 7, label: '3,5 Km – 4 Km' };
        return { score: 8, label: 'Diatas 4 Km' };
    }
    function updateAutoPreview(input) {
        const container = input.closest('.col-md-4');
        const previewEl = container?.querySelector('.auto-score-preview');
        if (!previewEl || input.value === '') return;
        const num = parseFloat(input.value);
        if (Number.isNaN(num) || num < 0) return;
        const result = input.dataset.autoType === 'gaji' ? previewGaji(num) : previewJarak(num);
        previewEl.textContent = `Skor otomatis: ${result.score} (${result.label})`;
    }
    document.querySelectorAll('.auto-score-input').forEach(input => {
        if (input.value !== '') updateAutoPreview(input);
        input.addEventListener('input', () => updateAutoPreview(input));
    });
});
</script>
</body>
</html>
