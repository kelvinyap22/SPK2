<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users — SPK Beasiswa</title>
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
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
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
        .avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #3730a3;
            font-weight: 700;
            font-size: 0.84rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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
            <a href="{{ route('topsis.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-speedometer2 me-1"></i> Beranda SPK
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-people-fill me-1"></i> Data Users
            </a>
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
        </div>
    </div>
</nav>

<div class="container pb-5">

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

    {{-- Ringkasan Users --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-clean p-3 d-flex align-items-center gap-3">
                <div class="avatar-circle"><i class="bi bi-people-fill"></i></div>
                <div>
                    <small class="text-muted d-block">Total Users</small>
                    <span class="fw-bold fs-5">{{ $totalUsers }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-clean p-3 d-flex align-items-center gap-3">
                <div class="avatar-circle" style="background: #dbeafe; color: #1d4ed8;"><i class="bi bi-shield-check"></i></div>
                <div>
                    <small class="text-muted d-block">Administrator</small>
                    <span class="fw-bold fs-5">{{ $totalAdmins }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-clean p-3 d-flex align-items-center gap-3">
                <div class="avatar-circle" style="background: #dcfce7; color: #15803d;"><i class="bi bi-person-badge"></i></div>
                <div>
                    <small class="text-muted d-block">Petugas Seleksi</small>
                    <span class="fw-bold fs-5">{{ $totalPetugas }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Data Users --}}
    <section class="card-clean">
        <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="fw-bold mb-0">Data Users Sistem</h5>
                <small class="text-muted">Kelola akun pengguna yang berhak masuk ke aplikasi SPK Beasiswa (pendaftaran mandiri dinonaktifkan).</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form action="{{ route('users.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm" style="width: 240px;">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="q" value="{{ $search }}" class="form-control border-start-0" placeholder="Cari nama atau email...">
                    </div>
                    @if($search !== '')
                        <a href="{{ route('users.index') }}" class="btn btn-sm btn-light border rounded-pill">Reset</a>
                    @endif
                </form>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah User
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Evaluasi TOPSIS</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        @php
                            $initials = collect(explode(' ', $user->name))->filter()->map(fn($p) => mb_strtoupper(mb_substr($p, 0, 1)))->take(2)->join('');
                            $isCurrent = auth()->id() === $user->id;
                        @endphp
                        <tr>
                            <td class="text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="avatar-circle">{{ $initials ?: 'U' }}</span>
                                    <div>
                                        <div class="fw-semibold text-dark">
                                            {{ $user->name }}
                                            @if($isCurrent)
                                                <span class="badge bg-primary-subtle text-primary rounded-pill ms-1" style="font-size: 0.7rem;">Akun Aktif</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5">Administrator</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5">Petugas</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border rounded-pill px-2.5">
                                    <i class="bi bi-calculator me-1 text-primary"></i>{{ $user->perhitungans_count }} proses
                                </span>
                            </td>
                            <td class="text-muted small">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-light border btn-icon text-primary" title="Ubah User" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    @if($isCurrent)
                                        <button type="button" class="btn btn-light border btn-icon text-muted" title="Tidak dapat menghapus akun yang sedang login" disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-light border btn-icon text-danger" title="Hapus User" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                Tidak ada data pengguna ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- ================= MODAL TAMBAH USER ================= --}}
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="budi@spk.test" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Peran</label>
                        <select name="role" class="form-select" required>
                            <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
                            <option value="petugas" @selected(old('role', 'petugas') === 'petugas')>Petugas Seleksi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control" minlength="6" placeholder="Ulangi kata sandi" required>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL UBAH & HAPUS USER ================= --}}
@foreach($users as $user)
<div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Ubah User: {{ $user->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Peran</label>
                        <select name="role" class="form-select" required>
                            <option value="admin" @selected($user->role === 'admin')>Administrator</option>
                            <option value="petugas" @selected($user->role === 'petugas')>Petugas Seleksi</option>
                        </select>
                    </div>
                    <hr>
                    <small class="text-muted d-block mb-2">Kosongkan kata sandi jika tidak ingin mengubahnya.</small>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi Baru (Opsional)</label>
                        <input type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter">
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" minlength="6" placeholder="Ulangi kata sandi baru">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Perbarui User</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(auth()->id() !== $user->id)
<div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-danger">Hapus User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                Hapus akun pengguna <strong>{{ $user->name }} ({{ $user->email }})</strong>? Pengguna ini tidak akan bisa masuk lagi ke sistem.
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger fw-semibold">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
