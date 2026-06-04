@extends('layouts.main')

@section('content')

{{-- Toast --}}
@if(session('success'))
@php
    $toastType = session('toast_type') ?? 'success';
    $bgClass   = $toastType === 'delete' ? 'bg-danger' : ($toastType === 'info' ? 'bg-info' : 'bg-success');
    $icon      = $toastType === 'delete' ? 'bi-trash-fill' : ($toastType === 'info' ? 'bi-info-circle-fill' : 'bi-check-circle-fill');
@endphp
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999">
    <div class="toast align-items-center text-white border-0 {{ $bgClass }}" role="alert">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="bi {{ $icon }}"></i> {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color:#0f172a;font-size:1.5rem;letter-spacing:-.02em">My Profile</h2>
        <small style="color:#94a3b8">Manage your account information</small>
    </div>
</div>

<div class="row g-4">
    {{-- Left --}}
    <div class="col-md-4">
        <div class="rounded-3 p-4 text-center" style="background:#fff;border:1px solid #e2e8f0">
            <div class="mb-3">
                @if($user->avatar)
                    <img src="{{ str_starts_with($user->avatar, 'data:image') ? $user->avatar : asset('storage/' . $user->avatar) }}"
                        alt="Avatar" class="rounded-circle"
                        style="width:88px;height:88px;object-fit:cover;border:3px solid #2563eb">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto"
                        style="width:88px;height:88px;background:#eff6ff;border:3px solid #2563eb;font-size:2rem;font-weight:700;color:#2563eb">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <div class="fw-bold mb-1" style="color:#0f172a;font-size:17px">{{ $user->name }}</div>
            <div style="color:#94a3b8;font-size:13px">{{ $user->email }}</div>
            <div class="mt-2">
                <span class="rounded-pill px-3 py-1 fw-semibold"
                    style="font-size:11px;
                    background:{{ $user->isAdmin() ? '#eff6ff' : '#f8fafc' }};
                    color:{{ $user->isAdmin() ? '#2563eb' : '#64748b' }};
                    border:1px solid {{ $user->isAdmin() ? '#bfdbfe' : '#e2e8f0' }}">
                    <i class="bi bi-{{ $user->isAdmin() ? 'shield-fill-check' : 'person-fill' }} me-1"></i>
                    {{ ucfirst($user->role) }}
                </span>
            </div>

            <hr style="border-color:#e2e8f0;margin:1.25rem 0">

            <form action="/profile/avatar" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="d-block mb-2" style="font-size:12px;font-weight:600;color:#475569;text-transform:uppercase;letter-spacing:.06em">Profile Picture</label>
                <input type="file" name="avatar" id="avatarInput" accept="image/*" class="d-none" onchange="this.form.submit()">
                <button type="button" class="btn fw-semibold w-100"
                    style="background:#f8fafc;color:#2563eb;border:1px solid #bfdbfe;border-radius:8px;font-size:13px"
                    onclick="document.getElementById('avatarInput').click()">
                    <i class="bi bi-camera-fill me-2"></i> Change Photo
                </button>
                @error('avatar')
                    <div style="color:#ef4444;font-size:12px;margin-top:6px">{{ $message }}</div>
                @enderror
            </form>

            <hr style="border-color:#e2e8f0;margin:1.25rem 0">

            <div class="d-flex justify-content-around">
                <div>
                    <div class="fw-bold" style="font-size:1.4rem;color:#2563eb">{{ $user->customers()->count() }}</div>
                    <div style="font-size:11px;color:#94a3b8">Customers</div>
                </div>
                <div style="width:1px;background:#e2e8f0"></div>
                <div>
                    <div class="fw-bold" style="font-size:1.4rem;color:#16a34a">{{ $user->customers()->where('status','Active')->count() }}</div>
                    <div style="font-size:11px;color:#94a3b8">Active</div>
                </div>
                <div style="width:1px;background:#e2e8f0"></div>
                <div>
                    <div class="fw-bold" style="font-size:1.4rem;color:#ea580c">{{ $user->created_at->format('Y') }}</div>
                    <div style="font-size:11px;color:#94a3b8">Joined</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right --}}
    <div class="col-md-8">
        <div class="rounded-3 p-4 mb-4" style="background:#fff;border:1px solid #e2e8f0">
            <div class="mb-4">
                <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:4px">
                    <i class="bi bi-person-fill me-1" style="color:#2563eb"></i> Personal Info
                </div>
                <div class="fw-bold" style="color:#0f172a;font-size:15px">Edit Profile</div>
            </div>
            <form action="/profile" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Full Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}"
                            style="border-radius:8px;font-size:14px;background:#f8fafc" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}"
                            style="border-radius:8px;font-size:14px;background:#f8fafc" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $user->phone) }}" placeholder="09xxxxxxxxx"
                            style="border-radius:8px;font-size:14px;background:#f8fafc">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Gender</label>
                        <select name="gender" class="form-select" style="border-radius:8px;font-size:14px;background:#f8fafc">
                            <option value="">-- Select --</option>
                            <option value="Male"   {{ old('gender', $user->gender) === 'Male'   ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $user->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other"  {{ old('gender', $user->gender) === 'Other'  ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Address</label>
                        <input type="text" name="address" class="form-control"
                            value="{{ old('address', $user->address) }}" placeholder="Manila, Philippines"
                            style="border-radius:8px;font-size:14px;background:#f8fafc">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn fw-semibold"
                        style="background:#2563eb;color:#fff;border:none;border-radius:8px;padding:.6rem 1.5rem;font-size:13px">
                        <i class="bi bi-check-lg me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-3 p-4" style="background:#fff;border:1px solid #e2e8f0">
            <div class="mb-4">
                <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:4px">
                    <i class="bi bi-lock-fill me-1" style="color:#ea580c"></i> Security
                </div>
                <div class="fw-bold" style="color:#0f172a;font-size:15px">Change Password</div>
            </div>
            <form action="/profile/password" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Current Password</label>
                        <input type="password" name="current_password"
                            class="form-control @error('current_password') is-invalid @enderror"
                            placeholder="••••••••" style="border-radius:8px;font-size:14px;background:#f8fafc">
                        @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">New Password</label>
                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="••••••••" style="border-radius:8px;font-size:14px;background:#f8fafc">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                            placeholder="••••••••" class="form-control"
                            style="border-radius:8px;font-size:14px;background:#f8fafc">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn fw-semibold"
                        style="background:#ea580c;color:#fff;border:none;border-radius:8px;padding:.6rem 1.5rem;font-size:13px">
                        <i class="bi bi-lock-fill me-1"></i> Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection