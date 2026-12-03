<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah User — SPK Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Ubah User: {{ $user->name }}</h5>
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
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
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Peran</label>
                            <select name="role" class="form-select" required>
                                <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
                                <option value="petugas" @selected(old('role', $user->role) === 'petugas')>Petugas Seleksi</option>
                            </select>
                        </div>
                        <hr>
                        <small class="text-muted d-block mb-2">Kosongkan kata sandi jika tidak ingin mengubahnya.</small>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kata Sandi Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control" minlength="6">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="6">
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
