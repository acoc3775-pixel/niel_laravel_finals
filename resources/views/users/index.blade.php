@extends('layouts.main')

@section('content')

@if(!Auth::user()->isAdmin())
    <div class="rounded-3 p-4 text-center" style="background:#fff;border:1px solid #e2e8f0">
        <i class="bi bi-shield-x" style="font-size:2.5rem;color:#dc2626"></i>
        <p class="fw-bold mt-3 mb-1" style="color:#0f172a">Access Denied</p>
        <p style="color:#94a3b8;font-size:13px">You don't have permission to view this page.</p>
        <a href="/dashboard" class="btn mt-2 fw-semibold" style="background:#2563eb;color:#fff;border:none;border-radius:8px;font-size:13px">Back to Dashboard</a>
    </div>
@else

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
        <h2 class="fw-bold mb-0" style="color:#0f172a;font-size:1.5rem;letter-spacing:-.02em">Users</h2>
        <small style="color:#94a3b8">{{ $users->count() }} {{ Str::plural('user', $users->count()) }} registered</small>
    </div>
    <button class="btn fw-semibold d-flex align-items-center gap-2"
        style="background:#2563eb;color:#fff;border:none;border-radius:8px;padding:.5rem 1rem;font-size:13px"
        data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-plus-lg"></i> Add User
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2" style="width:36px;height:36px;background:#eff6ff">
                <i class="bi bi-people-fill" style="color:#2563eb;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Total</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a">{{ $users->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2" style="width:36px;height:36px;background:#f0fdf4">
                <i class="bi bi-shield-fill-check" style="color:#16a34a;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Admins</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a">{{ $users->where('role','admin')->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2" style="width:36px;height:36px;background:#f8fafc">
                <i class="bi bi-person-fill" style="color:#64748b;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Members</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a">{{ $users->where('role','user')->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2" style="width:36px;height:36px;background:#fff7ed">
                <i class="bi bi-calendar-check" style="color:#ea580c;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Latest</div>
            <div class="fw-bold" style="font-size:1.2rem;color:#0f172a">{{ $users->first() ? $users->first()->created_at->format('M d') : '—' }}</div>
        </div>
    </div>
</div>

<div class="rounded-3 overflow-hidden" style="background:#fff;border:1px solid #e2e8f0">
    <div class="px-4 py-3" style="border-bottom:1px solid #e2e8f0">
        <span class="fw-semibold" style="font-size:14px;color:#0f172a">User Accounts</span>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" style="--bs-table-bg:transparent;--bs-table-hover-bg:#f8fafc;--bs-table-color:#0f172a">
            <thead style="background:#f8fafc">
                <tr>
                    <th class="py-3 ps-4" style="width:48px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">#</th>
                    <th class="py-3" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Name</th>
                    <th class="py-3" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Email</th>
                    <th class="py-3" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Role</th>
                    <th class="py-3" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Joined</th>
                    <th class="py-3 pe-4 text-end" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Actions</th>
                </tr>
            </thead>
            <tbody class="table-hover">
                @forelse($users as $user)
                <tr style="border-bottom:1px solid #f1f5f9">
                    <td class="ps-4 align-middle" style="border:none;color:#cbd5e1;font-size:12px;font-weight:600">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="align-middle" style="border:none">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-2 d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                style="width:36px;height:36px;background:#eff6ff;color:#2563eb;font-size:13px">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="color:#0f172a;font-size:13px">{{ $user->name }}</div>
                                @if($user->id === Auth::id())
                                    <div style="font-size:10px;color:#2563eb;font-weight:600">● You</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="align-middle" style="border:none;color:#64748b;font-size:13px">{{ $user->email }}</td>
                    <td class="align-middle" style="border:none">
                        <span class="rounded-pill px-3 py-1 fw-semibold" style="font-size:11px;
                            background:{{ $user->role === 'admin' ? '#eff6ff' : '#f8fafc' }};
                            color:{{ $user->role === 'admin' ? '#2563eb' : '#64748b' }};
                            border:1px solid {{ $user->role === 'admin' ? '#bfdbfe' : '#e2e8f0' }}">
                            <i class="bi bi-{{ $user->role === 'admin' ? 'shield-fill-check' : 'person-fill' }} me-1"></i>
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="align-middle" style="border:none;color:#94a3b8;font-size:13px">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="align-middle pe-4 text-end" style="border:none">
                        <div class="d-flex gap-1 justify-content-end">
                            <button class="btn btn-sm d-flex align-items-center justify-content-center"
                                style="width:30px;height:30px;background:none;border:1px solid #e2e8f0;border-radius:6px;color:#64748b;padding:0"
                                data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                <i class="bi bi-pencil-fill" style="font-size:12px"></i>
                            </button>
                            @if($user->id !== Auth::id())
                            <form action="/users/{{ $user->id }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm d-flex align-items-center justify-content-center"
                                    style="width:30px;height:30px;background:none;border:1px solid #fecaca;border-radius:6px;color:#dc2626;padding:0"
                                    onclick="return confirm('Delete {{ addslashes($user->name) }}?')">
                                    <i class="bi bi-trash-fill" style="font-size:12px"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>

                {{-- Edit Modal --}}
                <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0" style="border-radius:16px!important;box-shadow:0 20px 60px rgba(0,0,0,.12)">
                            <form action="/users/{{ $user->id }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header border-0 pb-0 px-4 pt-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#eff6ff">
                                            <i class="bi bi-pencil-fill" style="color:#2563eb;font-size:15px"></i>
                                        </div>
                                        <div>
                                            <h5 class="modal-title fw-bold mb-0" style="color:#0f172a">Edit User</h5>
                                            <small style="color:#94a3b8">{{ $user->name }}</small>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body px-4 py-3">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Full Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $user->name }}"
                                            style="border-radius:8px;font-size:14px;background:#f8fafc" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ $user->email }}"
                                            style="border-radius:8px;font-size:14px;background:#f8fafc" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">New Password <small style="font-weight:400;color:#94a3b8">(leave blank)</small></label>
                                        <input type="password" name="password" class="form-control" placeholder="••••••••"
                                            style="border-radius:8px;font-size:14px;background:#f8fafc">
                                    </div>
                                    <div>
                                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Role</label>
                                        <select name="role" class="form-select" style="border-radius:8px;font-size:14px;background:#f8fafc">
                                            <option value="user"  {{ $user->role === 'user'  ? 'selected' : '' }}>User</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 px-4 pb-4 pt-2" style="background:#f8fafc;border-radius:0 0 16px 16px">
                                    <button type="button" class="btn fw-semibold" data-bs-dismiss="modal"
                                        style="border-radius:8px;font-size:13px;color:#64748b;border-color:#e2e8f0">Cancel</button>
                                    <button type="submit" class="btn fw-semibold"
                                        style="background:#2563eb;color:#fff;border:none;border-radius:8px;font-size:13px">
                                        <i class="bi bi-check-lg me-1"></i> Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5" style="border:none">
                        <i class="bi bi-people" style="font-size:2.5rem;color:#e2e8f0"></i>
                        <p class="fw-semibold mt-3 mb-1" style="color:#64748b">No users yet</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add User Modal --}}
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius:16px!important;box-shadow:0 20px 60px rgba(0,0,0,.12)">
            <form action="/users" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#2563eb">
                            <i class="bi bi-person-plus-fill text-white" style="font-size:16px"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" style="color:#0f172a">Add User</h5>
                            <small style="color:#94a3b8">Create a new user account</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Juan dela Cruz"
                            style="border-radius:8px;font-size:14px;background:#f8fafc" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="juan@email.com"
                            style="border-radius:8px;font-size:14px;background:#f8fafc" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••"
                            style="border-radius:8px;font-size:14px;background:#f8fafc" required>
                    </div>
                    <div>
                        <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Role</label>
                        <select name="role" class="form-select" style="border-radius:8px;font-size:14px;background:#f8fafc">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2" style="background:#f8fafc;border-radius:0 0 16px 16px">
                    <button type="button" class="btn fw-semibold" data-bs-dismiss="modal"
                        style="border-radius:8px;font-size:13px;color:#64748b;border-color:#e2e8f0">Cancel</button>
                    <button type="submit" class="btn fw-semibold"
                        style="background:#2563eb;color:#fff;border:none;border-radius:8px;font-size:13px">
                        <i class="bi bi-plus-lg me-1"></i> Add User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endif
@endsection