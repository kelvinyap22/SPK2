<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Kriteria — SPK Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Ubah Kriteria: {{ $kriteria->kode }}</h5>
                    <a href="{{ route('topsis.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kode</label>
                            <input type="text" name="kode" class="form-control" value="{{ old('kode', $kriteria->kode) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Kriteria</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $kriteria->nama) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Sifat</label>
                            <select name="sifat" class="form-select" required>
                                <option value="benefit" @selected(old('sifat', $kriteria->sifat) === 'benefit')>Benefit (Semakin tinggi semakin baik)</option>
                                <option value="cost" @selected(old('sifat', $kriteria->sifat) === 'cost')>Cost (Semakin rendah semakin baik)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Skala Kepentingan (1–10)</label>
                            <input type="number" name="bobot_awal" min="1" max="10" class="form-control" value="{{ old('bobot_awal', $kriteria->bobot_awal) }}" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Keterangan (Opsional)</label>
                            <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan', $kriteria->keterangan) }}">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
