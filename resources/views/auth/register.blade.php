<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SPK Beasiswa TOPSIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f7fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .auth-card {
            width: 100%;
            max-width: 450px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
            padding: 2.25rem;
        }
        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="text-center mb-4">
            <span class="brand-icon mb-3"><i class="bi bi-mortarboard-fill"></i></span>
            <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
            <p class="text-muted small mb-0">Daftar untuk mulai menggunakan SPK Beasiswa TOPSIS</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger small rounded-3 border-0 mb-3">
                @foreach($errors->all() as $error)
                    <div><i class="bi bi-exclamation-circle-fill me-1"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="cth. Budi Santoso" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Kata Sandi</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2.5 rounded-3">
                <i class="bi bi-person-plus-fill me-1"></i> Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top small text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
        </div>
    </div>
</body>
</html>
