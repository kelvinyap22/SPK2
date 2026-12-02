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
                            @php $val = $alternatif->penilaians->firstWhere('kriteria_id', $k->id)?->nilai; @endphp
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">{{ $k->kode }} — {{ $k->nama }}</label>
                                <input type="number" step="any" min="0" name="nilai[{{ $k->id }}]" class="form-control" value="{{ old('nilai.' . $k->id, $val) }}" required>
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
</body>
</html>
