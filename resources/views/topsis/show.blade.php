<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil TOPSIS — {{ $perhitungan->nama_sesi }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f7fb;
            color: #0f172a;
        }
        .card-clean {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }
        .table-clean thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            padding: 0.85rem 1rem;
        }
        .table-clean tbody td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
        }
    </style>
</head>
<body>
@php
    $data = $perhitungan->detail_proses;
    $kriterias = $data['kriterias'] ?? [];
    $rankings = $data['ranking'] ?? [];
@endphp

<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Hasil Evaluasi TOPSIS</span>
                <small class="text-muted">{{ $perhitungan->created_at->format('d M Y, H:i') }}</small>
                <small class="text-muted">• Diproses oleh: <strong class="text-dark">{{ $perhitungan->user?->name ?? 'Sistem' }}</strong></small>
            </div>
            <h2 class="fw-bold mb-0">{{ $perhitungan->nama_sesi }}</h2>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
                <i class="bi bi-people-fill me-1"></i> Data Users
            </a>
            <a href="{{ route('topsis.index') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3 fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            @endauth
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Tabel Peringkat Akhir --}}
    <div class="card-clean mb-4 overflow-hidden">
        <div class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Peringkat Akhir Kandidat</h5>
            <span class="badge bg-light text-dark border">{{ count($rankings) }} Kandidat Dievaluasi</span>
        </div>
        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 80px;">No</th>
                        <th>NIS / ID</th>
                        <th>Nama Kandidat</th>
                        <th class="text-end">D+</th>
                        <th class="text-end">D-</th>
                        <th style="min-width: 200px;">Nilai Preferensi (V)</th>
                        <th class="text-center">Peringkat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rankings as $index => $row)
                    @php
                        $rank = $row['peringkat'] ?? ($index + 1);
                        $pct = min(100, max(0, $row['preferensi'] * 100));
                    @endphp
                    <tr class="{{ $rank === 1 ? 'table-success bg-opacity-25' : '' }}">
                        <td class="text-center fw-bold">#{{ $rank }}</td>
                        <td class="font-monospace text-muted">{{ $row['kode'] }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $row['nama'] }}</div>
                            @if(!empty($row['kelas']) || !empty($row['jurusan']))
                                <small class="text-muted">{{ $row['kelas'] ?? '' }} {{ !empty($row['jurusan']) ? '• ' . $row['jurusan'] : '' }}</small>
                            @endif
                        </td>
                        <td class="text-end font-monospace">{{ number_format($row['d_plus'], 4) }}</td>
                        <td class="text-end font-monospace">{{ number_format($row['d_minus'], 4) }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar {{ $rank === 1 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="font-monospace fw-bold">{{ number_format($row['preferensi'], 4) }}</span>
                            </div>
                        </td>
                        <td class="text-center">
                            @if($rank === 1)
                                <span class="badge bg-success rounded-pill px-3">Peringkat 1</span>
                            @elseif($rank <= 10)
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Peringkat {{ $rank }}</span>
                            @else
                                <span class="badge bg-light text-muted border rounded-pill px-3">Peringkat #{{ $rank }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Rincian Langkah Perhitungan TOPSIS --}}
    <div class="card-clean overflow-hidden">
        <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="fw-bold mb-0">Rincian Langkah Perhitungan TOPSIS</h5>
            <ul class="nav nav-pills nav-sm gap-1" role="tablist">
                <li class="nav-item"><button class="nav-link active btn-sm" data-bs-toggle="pill" data-bs-target="#tab-weights">Bobot</button></li>
                <li class="nav-item"><button class="nav-link btn-sm" data-bs-toggle="pill" data-bs-target="#tab-x">Matriks X</button></li>
                <li class="nav-item"><button class="nav-link btn-sm" data-bs-toggle="pill" data-bs-target="#tab-r">Matriks R</button></li>
                <li class="nav-item"><button class="nav-link btn-sm" data-bs-toggle="pill" data-bs-target="#tab-y">Matriks Y &amp; A+/A-</button></li>
            </ul>
        </div>
        <div class="tab-content p-0">
            {{-- Tab 1: Normalisasi Bobot --}}
            <div class="tab-pane fade show active" id="tab-weights">
                <div class="table-responsive">
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Kriteria</th>
                                <th>Sifat</th>
                                <th class="text-end">Skala Awal (1–10)</th>
                                <th class="text-end">Rumus</th>
                                <th class="text-end">Bobot Ternormalisasi (w)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalRaw = $data['total_bobot_awal'] ?? collect($kriterias)->sum('bobot_awal'); @endphp
                            @foreach($kriterias as $k)
                            <tr>
                                <td><span class="badge bg-light text-dark border">{{ $k['kode'] }}</span></td>
                                <td class="fw-semibold">{{ $k['nama'] }}</td>
                                <td class="text-capitalize">{{ $k['sifat'] }}</td>
                                <td class="text-end font-monospace">{{ $k['bobot_awal'] ?? '-' }}</td>
                                <td class="text-end font-monospace text-muted">{{ $k['bobot_awal'] ?? 0 }} / {{ $totalRaw }}</td>
                                <td class="text-end font-monospace fw-bold">{{ number_format($k['bobot'], 4) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab 2: Matriks X --}}
            <div class="tab-pane fade" id="tab-x">
                <div class="table-responsive">
                    <table class="table table-clean text-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-start">Kandidat</th>
                                @foreach($kriterias as $k)<th>{{ $k['kode'] }}</th>@endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rankings as $row)
                            <tr>
                                <td class="text-start fw-semibold">{{ $row['nama'] }}</td>
                                @foreach($kriterias as $k)
                                    <td class="font-monospace">{{ $data['X'][$row['alternatif_id']][$k['id']] ?? 0 }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab 3: Matriks R --}}
            <div class="tab-pane fade" id="tab-r">
                <div class="table-responsive">
                    <table class="table table-clean text-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-start">Kandidat</th>
                                @foreach($kriterias as $k)<th>{{ $k['kode'] }}</th>@endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rankings as $row)
                            <tr>
                                <td class="text-start fw-semibold">{{ $row['nama'] }}</td>
                                @foreach($kriterias as $k)
                                    <td class="font-monospace">{{ number_format($data['R'][$row['alternatif_id']][$k['id']] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab 4: Matriks Y & Solusi Ideal --}}
            <div class="tab-pane fade" id="tab-y">
                <div class="table-responsive">
                    <table class="table table-clean text-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-start">Kandidat / Solusi Ideal</th>
                                @foreach($kriterias as $k)<th>{{ $k['kode'] }}</th>@endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rankings as $row)
                            <tr>
                                <td class="text-start fw-semibold">{{ $row['nama'] }}</td>
                                @foreach($kriterias as $k)
                                    <td class="font-monospace">{{ number_format($data['Y'][$row['alternatif_id']][$k['id']] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                            <tr class="table-success">
                                <td class="text-start fw-bold">A+ (Solusi Ideal Positif)</td>
                                @foreach($kriterias as $k)
                                    <td class="font-monospace fw-bold">{{ number_format($data['A_plus'][$k['id']] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                            <tr class="table-danger">
                                <td class="text-start fw-bold">A- (Solusi Ideal Negatif)</td>
                                @foreach($kriterias as $k)
                                    <td class="font-monospace fw-bold">{{ number_format($data['A_minus'][$k['id']] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
