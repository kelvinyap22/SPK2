<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Beasiswa — Sistem Pendukung Keputusan Metode TOPSIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bg-page: #f4f7fb;
            --bg-card: #ffffff;
            --text-primary: #0f172a;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
            --accent: #2563eb;
            --accent-soft: #eff6ff;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            scroll-behavior: smooth;
        }
        .navbar-glass {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-soft);
        }
        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
        }
        .card-clean {
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }
        .stepper-bar {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }
        @media (max-width: 767px) {
            .stepper-bar {
                grid-template-columns: 1fr;
            }
        }
        .step-pill {
            background: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 0.9rem 1.1rem;
            text-decoration: none;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.85rem;
            transition: all 0.2s ease;
        }
        .step-pill:hover {
            border-color: #93c5fd;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.08);
        }
        .step-num {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--accent-soft);
            color: var(--accent);
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .table-clean thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            border-bottom: 1px solid var(--border-soft);
            padding: 0.85rem 1rem;
        }
        .table-clean tbody td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.92rem;
        }
        .badge-benefit {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            font-weight: 600;
        }
        .badge-cost {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
            font-weight: 600;
        }
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #3730a3;
            font-weight: 700;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .weight-slider {
            accent-color: #2563eb;
            cursor: pointer;
        }
        .run-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            border-radius: 18px;
            border: none;
        }
        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-glass sticky-top py-2.5 mb-4">
    <div class="container">
        <a href="{{ route('topsis.index') }}" class="d-flex align-items-center gap-3 text-decoration-none">
            <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
            <div>
                <span class="fw-bold fs-5 text-dark d-block lh-1">SPK Beasiswa</span>
                <small class="text-muted">Sistem Pendukung Keputusan Metode TOPSIS</small>
            </div>
        </a>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                <i class="bi bi-people-fill me-1"></i> Data Users
            </a>
            <button class="btn btn-outline-secondary btn-sm rounded-pill px-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#historyDrawer">
                <i class="bi bi-clock-history me-1"></i> Riwayat
                <span class="badge bg-secondary-subtle text-secondary ms-1">{{ $riwayats->count() }}</span>
            </button>
            @auth
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2 d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-person-circle text-primary"></i>
                    {{ auth()->user()->name }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<div class="container pb-5">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <strong>Mohon periksa kembali input Anda:</strong>
            <ul class="mb-0 mt-1 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Alur 3 Langkah --}}
    <div class="stepper-bar mb-4">
        <a href="#step-criteria" class="step-pill">
            <span class="step-num">1</span>
            <div class="flex-grow-1">
                <div class="fw-bold small">Kriteria &amp; Bobot 1–10</div>
                <div class="text-muted" style="font-size: 0.78rem;">{{ $kriterias->count() }} kriteria • Total = {{ number_format($totalNormalizedWeight, 4) }}</div>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="#step-applicants" class="step-pill">
            <span class="step-num">2</span>
            <div class="flex-grow-1">
                <div class="fw-bold small">Kandidat &amp; Nilai</div>
                <div class="text-muted" style="font-size: 0.78rem;">{{ $alternatifs->count() }} kandidat {{ $missingScoresCount > 0 ? "• {$missingScoresCount} belum diisi" : '• Lengkap' }}</div>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="#step-evaluate" class="step-pill">
            <span class="step-num">3</span>
            <div class="flex-grow-1">
                <div class="fw-bold small">Hitung &amp; Peringkat</div>
                <div class="text-muted" style="font-size: 0.78rem;">Tentukan penerima beasiswa terbaik</div>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
    </div>

    {{-- LANGKAH 1: KRITERIA & NORMALISASI BOBOT 1-10 --}}
    <section id="step-criteria" class="card-clean mb-4">
        <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary rounded-pill">Langkah 1</span>
                    <h5 class="fw-bold mb-0">Kriteria Penilaian &amp; Normalisasi Bobot</h5>
                </div>
                <small class="text-muted">Beri nilai setiap kriteria dari skala <strong>1 hingga 10</strong>. Bobot otomatis dibagi total nilai dan dibulatkan ke 4 angka desimal.</small>
            </div>
            <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addKriteriaModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kriteria
            </button>
        </div>

        <form action="{{ route('kriteria.weights') }}" method="POST" id="batchWeightsForm">
            @csrf
            <div class="table-responsive">
                <table class="table table-clean mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Kriteria</th>
                            <th>Sifat</th>
                            <th style="min-width: 240px;">Skala Kepentingan (1–10)</th>
                            <th class="text-end">Bobot Ternormalisasi</th>
                            <th class="text-center" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kriterias as $k)
                        <tr>
                            <td><span class="badge bg-light text-dark border fw-bold">{{ $k->kode }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $k->nama }}</div>
                                @if($k->keterangan)
                                    <small class="text-muted">{{ $k->keterangan }}</small>
                                @endif
                            </td>
                            <td>
                                @if($k->sifat === 'benefit')
                                    <span class="badge badge-benefit rounded-pill px-2.5 py-1">
                                        <i class="bi bi-arrow-up-short"></i>Benefit
                                    </span>
                                @else
                                    <span class="badge badge-cost rounded-pill px-2.5 py-1">
                                        <i class="bi bi-arrow-down-short"></i>Cost
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="range"
                                           class="form-range weight-slider flex-grow-1"
                                           min="1" max="10" step="1"
                                           name="weights[{{ $k->id }}]"
                                           value="{{ $k->bobot_awal }}"
                                           data-id="{{ $k->id }}">
                                    <span class="badge bg-primary text-white font-monospace fs-6 raw-badge" style="min-width: 34px;" id="raw-badge-{{ $k->id }}">
                                        {{ $k->bobot_awal }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-end font-monospace">
                                <div class="fw-bold text-dark" id="norm-val-{{ $k->id }}">{{ number_format($k->bobot, 4) }}</div>
                                <small class="text-muted" id="norm-pct-{{ $k->id }}">{{ number_format($k->bobot * 100, 1) }}%</small>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-icon btn-light border" data-bs-toggle="modal" data-bs-target="#editKriteriaModal{{ $k->id }}" title="Ubah Kriteria">
                                        <i class="bi bi-pencil text-secondary"></i>
                                    </button>
                                    <button type="button" class="btn btn-icon btn-light border" data-bs-toggle="modal" data-bs-target="#deleteKriteriaModal{{ $k->id }}" title="Hapus Kriteria">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada kriteria. Klik <strong>Tambah Kriteria</strong> untuk memulai.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($kriterias->isNotEmpty())
            <div class="p-3 bg-light border-top rounded-bottom-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="small text-muted">
                    Total Bobot Awal: <strong class="text-dark font-monospace" id="totalRawDisplay">{{ $totalRawWeight }}</strong>
                    <span class="mx-2">•</span>
                    Total Ternormalisasi: <strong class="text-success font-monospace" id="totalNormDisplay">{{ number_format($totalNormalizedWeight, 4) }}</strong>
                </div>
                <button type="submit" id="saveWeightsBtn" class="btn btn-dark btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Bobot
                </button>
            </div>
            @endif
        </form>
    </section>

    {{-- LANGKAH 2: KANDIDAT BEASISWA & MATRIKS KEPUTUSAN --}}
    <section id="step-applicants" class="card-clean mb-4">
        <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary rounded-pill">Langkah 2</span>
                    <h5 class="fw-bold mb-0">Kandidat Beasiswa &amp; Nilai</h5>
                </div>
                <small class="text-muted">Kelola daftar kandidat dan nilai masing-masing kriteria.</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: 220px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="searchApplicant" class="form-control bg-light border-start-0" placeholder="Cari nama atau NIS...">
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addApplicantModal" @disabled($kriterias->isEmpty())>
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Kandidat
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-clean text-center mb-0" id="applicantTable">
                <thead>
                    <tr>
                        <th class="text-start">Kandidat</th>
                        <th>NIS / ID</th>
                        @foreach($kriterias as $k)
                            <th title="{{ $k->nama }}">
                                <span class="badge bg-white text-dark border">{{ $k->kode }}</span>
                            </th>
                        @endforeach
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alternatifs as $alt)
                    @php
                        $parts = preg_split('/\s+/', trim($alt->nama));
                        $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? '', 0, 1));
                    @endphp
                    <tr class="applicant-row">
                        <td class="text-start">
                            <div class="d-flex align-items-center gap-2.5">
                                <span class="avatar-circle">{{ $initials }}</span>
                                <div>
                                    <div class="fw-semibold text-dark applicant-name">{{ $alt->nama }}</div>
                                    <small class="text-muted">{{ $alt->kelas ?: '—' }} {{ $alt->jurusan ? '• ' . $alt->jurusan : '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border font-monospace applicant-code">{{ $alt->kode_alternatif }}</span></td>
                        @foreach($kriterias as $k)
                            @php
                                $score = $alt->penilaians->firstWhere('kriteria_id', $k->id);
                                $autoType = $k->autoInputType();
                            @endphp
                            <td class="font-monospace">
                                @if($score !== null)
                                    <span class="fw-semibold">{{ $score->nilai }}</span>
                                    @if($autoType === 'gaji' && $alt->gaji !== null)
                                        <small class="d-block text-muted" style="font-size: 0.72rem;">Rp {{ number_format($alt->gaji, 0, ',', '.') }}</small>
                                    @elseif($autoType === 'jarak' && $alt->jarak !== null)
                                        <small class="d-block text-muted" style="font-size: 0.72rem;">{{ rtrim(rtrim(number_format($alt->jarak, 2, ',', '.'), '0'), ',') }} km</small>
                                    @endif
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle" title="Nilai belum diisi">Kosong</span>
                                @endif
                            </td>
                        @endforeach
                        <td>
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-icon btn-light border" data-bs-toggle="modal" data-bs-target="#editApplicantModal{{ $alt->id }}" title="Ubah Kandidat">
                                    <i class="bi bi-pencil text-secondary"></i>
                                </button>
                                <button type="button" class="btn btn-icon btn-light border" data-bs-toggle="modal" data-bs-target="#deleteApplicantModal{{ $alt->id }}" title="Hapus Kandidat">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $kriterias->count() + 3 }}" class="text-center py-5 text-muted">
                            Belum ada kandidat. Klik <strong>Tambah Kandidat</strong> untuk menambahkan calon penerima beasiswa.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- LANGKAH 3: EVALUASI & PERINGKAT --}}
    <section id="step-evaluate" class="run-card p-4 p-md-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="badge bg-primary text-white rounded-pill px-3 py-1 mb-2">Langkah 3 • Evaluasi Akhir</span>
                <h3 class="fw-bold mb-2">Siap Menentukan Penerima Beasiswa?</h3>
                <p class="text-white-50 mb-3">
                    Metode TOPSIS akan memeringkat seluruh kandidat berdasarkan kedekatan jarak terhadap solusi ideal positif dan negatif menggunakan bobot ternormalisasi.
                </p>
                <div class="d-flex flex-wrap gap-2 small">
                    <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill">
                        <i class="bi bi-check-circle-fill text-success me-1"></i> {{ $kriterias->count() }} Kriteria
                    </span>
                    <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill">
                        <i class="bi bi-check-circle-fill text-success me-1"></i> {{ $alternatifs->count() }} Kandidat
                    </span>
                    @if($missingScoresCount > 0)
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $missingScoresCount }} nilai belum diisi
                        </span>
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <form action="{{ route('topsis.hitung') }}" method="POST" class="bg-white bg-opacity-10 p-4 rounded-4 border border-white border-opacity-10">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small text-white-50 fw-semibold">Nama Sesi Evaluasi</label>
                            <input type="text" name="nama_sesi" class="form-control bg-white border-0"
                                   value="Seleksi Beasiswa - {{ now()->format('M Y') }}" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-3 shadow"
                                    @disabled($kriterias->isEmpty() || $alternatifs->count() < 2)>
                                <i class="bi bi-calculator-fill me-2"></i>Hitung Peringkat TOPSIS
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

</div>

{{-- ================= PANEL RIWAYAT ================= --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="historyDrawer">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Evaluasi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="list-group list-group-flush">
            @forelse($riwayats as $r)
                @php $winner = $r->hasils->first(); @endphp
                <div class="list-group-item p-3">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <strong class="text-dark">{{ $r->nama_sesi }}</strong>
                        <form action="{{ route('topsis.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat evaluasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                    <small class="text-muted d-block mb-2">
                        {{ $r->created_at->format('d M Y, H:i') }}
                        • <i class="bi bi-person-fill"></i> {{ $r->user?->name ?? 'Sistem' }}
                    </small>
                    @if($winner && $winner->alternatif)
                        <div class="bg-light rounded-3 p-2 small d-flex justify-content-between align-items-center mb-2">
                            <span><i class="bi bi-trophy-fill text-warning me-1"></i>{{ $winner->alternatif->nama }}</span>
                            <span class="badge bg-success-subtle text-success font-monospace">V = {{ number_format($winner->nilai_preferensi, 4) }}</span>
                        </div>
                    @endif
                    <a href="{{ route('topsis.show', $r->id) }}" class="btn btn-outline-primary btn-sm w-100 rounded-pill">
                        Lihat Hasil Lengkap
                    </a>
                </div>
            @empty
                <div class="p-4 text-center text-muted">Belum ada riwayat evaluasi tersimpan.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- ================= MODAL TAMBAH KRITERIA ================= --}}
<div class="modal fade" id="addKriteriaModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Tambah Kriteria Penilaian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('kriteria.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Kode</label>
                            <input type="text" name="kode" class="form-control" placeholder="C6" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label small fw-semibold">Nama Kriteria</label>
                            <input type="text" name="nama" class="form-control" placeholder="cth. Prestasi Non-Akademik" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sifat</label>
                        <select name="sifat" class="form-select" required>
                            <option value="benefit">Benefit (Semakin tinggi semakin baik)</option>
                            <option value="cost">Cost (Semakin rendah semakin baik)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Skala Kepentingan (1–10)</label>
                        <input type="number" name="bobot_awal" class="form-control" min="1" max="10" value="5" required>
                        <div class="form-text">Otomatis dinormalisasi terhadap jumlah seluruh bobot kriteria.</div>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Keterangan / Satuan (Opsional)</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="cth. Skala 0 - 100">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Tambah Kriteria</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL UBAH & HAPUS KRITERIA ================= --}}
@foreach($kriterias as $k)
<div class="modal fade" id="editKriteriaModal{{ $k->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Ubah Kriteria: {{ $k->kode }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('kriteria.update', $k->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Kode</label>
                            <input type="text" name="kode" class="form-control" value="{{ $k->kode }}" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label small fw-semibold">Nama</label>
                            <input type="text" name="nama" class="form-control" value="{{ $k->nama }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sifat</label>
                        <select name="sifat" class="form-select" required>
                            <option value="benefit" @selected($k->sifat === 'benefit')>Benefit (Semakin tinggi semakin baik)</option>
                            <option value="cost" @selected($k->sifat === 'cost')>Cost (Semakin rendah semakin baik)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Skala Kepentingan (1–10)</label>
                        <input type="number" name="bobot_awal" class="form-control" min="1" max="10" value="{{ $k->bobot_awal }}" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" class="form-control" value="{{ $k->keterangan }}">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteKriteriaModal{{ $k->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-danger">Hapus Kriteria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                Hapus kriteria <strong>{{ $k->kode }} — {{ $k->nama }}</strong>? Seluruh nilai kandidat untuk kriteria ini juga akan terhapus dan sisa bobot akan dinormalisasi ulang.
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('kriteria.destroy', $k->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger fw-semibold">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- ================= MODAL TAMBAH KANDIDAT ================= --}}
<div class="modal fade" id="addApplicantModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Tambah Kandidat Beasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('alternatif.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">NIS / ID Siswa</label>
                            <input type="text" name="kode_alternatif" class="form-control" placeholder="cth. 2026001" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="cth. Siti Rahmawati" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelas / Tingkat (Opsional)</label>
                            <input type="text" name="kelas" class="form-control" placeholder="cth. XI">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jurusan (Opsional)</label>
                            <input type="text" name="jurusan" class="form-control" placeholder="cth. RPL">
                        </div>
                    </div>
                    <hr>
                    <label class="form-label small fw-bold text-uppercase text-muted">Nilai Kriteria</label>
                    <div class="row g-3">
                        @foreach($kriterias as $k)
                        @php $autoType = $k->autoInputType(); @endphp
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">
                                <span class="badge bg-light text-dark border">{{ $k->kode }}</span> {{ $k->nama }}
                            </label>
                            @if($autoType === 'gaji')
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted small">Rp</span>
                                    <input type="number" step="any" min="0" name="nilai[{{ $k->id }}]" class="form-control auto-score-input" data-auto-type="gaji" placeholder="cth. 2500000" required>
                                </div>
                                <div class="form-text auto-score-preview text-primary fw-medium" style="font-size: 0.75rem;">Masukkan nominal gaji untuk skor otomatis (1–10)</div>
                            @elseif($autoType === 'jarak')
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="nilai[{{ $k->id }}]" class="form-control auto-score-input" data-auto-type="jarak" placeholder="cth. 2.5" required>
                                    <span class="input-group-text bg-light text-muted small">Km</span>
                                </div>
                                <div class="form-text auto-score-preview text-primary fw-medium" style="font-size: 0.75rem;">Masukkan jarak untuk skor otomatis (1–8)</div>
                            @else
                                <input type="number" step="any" min="0" name="nilai[{{ $k->id }}]" class="form-control" placeholder="{{ $k->keterangan ?: 'Nilai' }}" required>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Kandidat</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL UBAH & HAPUS KANDIDAT ================= --}}
@foreach($alternatifs as $alt)
<div class="modal fade" id="editApplicantModal{{ $alt->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Ubah Kandidat: {{ $alt->nama }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('alternatif.update', $alt->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">NIS / ID Siswa</label>
                            <input type="text" name="kode_alternatif" class="form-control" value="{{ $alt->kode_alternatif }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="{{ $alt->nama }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kelas / Tingkat</label>
                            <input type="text" name="kelas" class="form-control" value="{{ $alt->kelas }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" value="{{ $alt->jurusan }}">
                        </div>
                    </div>
                    <hr>
                    <label class="form-label small fw-bold text-uppercase text-muted">Nilai Kriteria</label>
                    <div class="row g-3">
                        @foreach($kriterias as $k)
                        @php
                            $val = $alt->penilaians->firstWhere('kriteria_id', $k->id)?->nilai;
                            $autoType = $k->autoInputType();
                        @endphp
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">
                                <span class="badge bg-light text-dark border">{{ $k->kode }}</span> {{ $k->nama }}
                            </label>
                            @if($autoType === 'gaji')
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted small">Rp</span>
                                    <input type="number" step="any" min="0" name="nilai[{{ $k->id }}]" class="form-control auto-score-input" data-auto-type="gaji" value="{{ $alt->gaji }}" placeholder="{{ $val !== null ? 'Skor saat ini: ' . $val : 'cth. 2500000' }}" @required($val === null)>
                                </div>
                                <div class="form-text auto-score-preview text-primary fw-medium" style="font-size: 0.75rem;">
                                    {{ $val !== null && $alt->gaji === null ? "Skor tersimpan: {$val} (isi gaji baru untuk ubah)" : 'Masukkan nominal gaji untuk skor otomatis (1–10)' }}
                                </div>
                            @elseif($autoType === 'jarak')
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="nilai[{{ $k->id }}]" class="form-control auto-score-input" data-auto-type="jarak" value="{{ $alt->jarak }}" placeholder="{{ $val !== null ? 'Skor saat ini: ' . $val : 'cth. 2.5' }}" @required($val === null)>
                                    <span class="input-group-text bg-light text-muted small">Km</span>
                                </div>
                                <div class="form-text auto-score-preview text-primary fw-medium" style="font-size: 0.75rem;">
                                    {{ $val !== null && $alt->jarak === null ? "Skor tersimpan: {$val} (isi jarak baru untuk ubah)" : 'Masukkan jarak untuk skor otomatis (1–8)' }}
                                </div>
                            @else
                                <input type="number" step="any" min="0" name="nilai[{{ $k->id }}]" class="form-control" value="{{ $val }}" required>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Perbarui Kandidat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteApplicantModal{{ $alt->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-danger">Hapus Kandidat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                Hapus <strong>{{ $alt->nama }} ({{ $alt->kode_alternatif }})</strong> dari daftar calon penerima beasiswa?
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('alternatif.destroy', $alt->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger fw-semibold">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const sliders = document.querySelectorAll('.weight-slider');
    const totalRawEl = document.getElementById('totalRawDisplay');
    const totalNormEl = document.getElementById('totalNormDisplay');
    const saveBtn = document.getElementById('saveWeightsBtn');

    function recalculateLiveWeights() {
        let totalRaw = 0;
        sliders.forEach(s => totalRaw += parseInt(s.value, 10) || 0);

        let totalNorm = 0;
        sliders.forEach(s => {
            const id = s.dataset.id;
            const raw = parseInt(s.value, 10) || 0;
            const norm = totalRaw > 0 ? Math.round((raw / totalRaw) * 10000) / 10000 : 0;
            totalNorm += norm;

            document.getElementById(`raw-badge-${id}`).textContent = raw;
            document.getElementById(`norm-val-${id}`).textContent = norm.toFixed(4);
            document.getElementById(`norm-pct-${id}`).textContent = (norm * 100).toFixed(1) + '%';
        });

        if (totalRawEl) totalRawEl.textContent = totalRaw;
        if (totalNormEl) totalNormEl.textContent = totalNorm.toFixed(4);
    }

    sliders.forEach(slider => {
        slider.addEventListener('input', () => {
            recalculateLiveWeights();
            if (saveBtn) {
                saveBtn.classList.remove('btn-dark');
                saveBtn.classList.add('btn-primary');
            }
        });
    });

    const searchInput = document.getElementById('searchApplicant');
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.toLowerCase();
            document.querySelectorAll('.applicant-row').forEach(row => {
                const name = row.querySelector('.applicant-name')?.textContent.toLowerCase() || '';
                const code = row.querySelector('.applicant-code')?.textContent.toLowerCase() || '';
                row.style.display = (name.includes(q) || code.includes(q)) ? '' : 'none';
            });
        });
    }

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
        if (!previewEl) return;

        if (input.value === '') {
            if (!previewEl.dataset.defaultText) {
                previewEl.dataset.defaultText = previewEl.textContent;
            }
            previewEl.textContent = previewEl.dataset.defaultText;
            return;
        }

        const num = parseFloat(input.value);
        if (Number.isNaN(num) || num < 0) return;

        const type = input.dataset.autoType;
        const result = type === 'gaji' ? previewGaji(num) : previewJarak(num);
        previewEl.textContent = `Skor otomatis: ${result.score} (${result.label})`;
    }

    document.querySelectorAll('.auto-score-input').forEach(input => {
        if (input.value !== '') {
            updateAutoPreview(input);
        }
        input.addEventListener('input', () => updateAutoPreview(input));
    });
});
</script>
</body>
</html>
