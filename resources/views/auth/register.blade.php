<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Kontakto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif !important; }
        body { background: #f4f6f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }
        .kt-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 420px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .kt-logo { width: 48px; height: 48px; background: #2563eb; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; }
        .kt-title { font-size: 1.4rem; font-weight: 700; color: #0f172a; text-align: center; letter-spacing: -.02em; margin-bottom: 4px; }
        .kt-sub { font-size: 13px; color: #94a3b8; text-align: center; margin-bottom: 2rem; }
        .kt-label { font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 5px; display: block; }
        .kt-input { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; color: #0f172a; padding: .6rem 1rem; font-size: 14px; width: 100%; transition: border-color .15s; outline: none; }
        .kt-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.1); background: #fff; }
        .kt-input::placeholder { color: #cbd5e1; }
        .kt-input.is-invalid { border-color: #ef4444; }
        .kt-error { font-size: 12px; color: #ef4444; margin-top: 4px; }
        .kt-hint { font-size: 11px; color: #94a3b8; margin-top: 4px; }
        .kt-btn { background: #2563eb; color: #fff; border: none; border-radius: 8px; padding: .65rem; font-size: 14px; font-weight: 600; width: 100%; cursor: pointer; transition: background .15s; }
        .kt-btn:hover { background: #1d4ed8; }
        .kt-divider { border-color: #e2e8f0; margin: 1.5rem 0; }
        .kt-link { color: #2563eb; text-decoration: none; font-weight: 600; font-size: 13px; }
        .kt-link:hover { color: #1d4ed8; }
    </style>
</head>
<body>
<div class="kt-card">
    <div class="kt-logo">
        <i class="bi bi-person-lines-fill text-white" style="font-size:22px"></i>
    </div>
    <div class="kt-title">Create account</div>
    <div class="kt-sub">Join Kontakto and manage your customers</div>

    <form action="/register" method="POST">
        @csrf
        <div class="mb-3">
            <label class="kt-label">Full Name</label>
            <input type="text" name="name" class="kt-input @error('name') is-invalid @enderror"
                placeholder="Juan dela Cruz" value="{{ old('name') }}" required>
            @error('name') <div class="kt-error">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="kt-label">Email Address</label>
            <input type="email" name="email" class="kt-input @error('email') is-invalid @enderror"
                placeholder="you@email.com" value="{{ old('email') }}" required>
            @error('email') <div class="kt-error">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="kt-label">Password</label>
            <input type="password" name="password" class="kt-input @error('password') is-invalid @enderror"
                placeholder="••••••••" required>
            <div class="kt-hint">Minimum 6 characters</div>
            @error('password') <div class="kt-error">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="kt-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="kt-input"
                placeholder="••••••••" required>
        </div>
        <button type="submit" class="kt-btn">
            <i class="bi bi-person-plus-fill me-2"></i> Create Account
        </button>
    </form>

    <hr class="kt-divider">
    <div class="text-center">
        <span style="font-size:13px;color:#94a3b8">Already have an account? </span>
        <a href="/login" class="kt-link">Sign in</a>
    </div>
</div>
</body>
</html>