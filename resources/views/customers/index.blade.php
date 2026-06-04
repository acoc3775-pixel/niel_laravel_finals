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

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color:#0f172a;font-size:1.5rem;letter-spacing:-.02em">Customers</h2>
        <small style="color:#94a3b8">{{ $customers->count() }} {{ Str::plural('customer', $customers->count()) }} in your list</small>
    </div>
    <button class="btn fw-semibold d-flex align-items-center gap-2"
        style="background:#2563eb;color:#fff;border:none;border-radius:8px;padding:.5rem 1rem;font-size:13px"
        data-bs-toggle="modal" data-bs-target="#addCustomerModal">
        <i class="bi bi-plus-lg"></i> Add Customer
    </button>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2" style="width:36px;height:36px;background:#eff6ff">
                <i class="bi bi-people-fill" style="color:#2563eb;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Total</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a;letter-spacing:-.02em">{{ $customers->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2" style="width:36px;height:36px;background:#f0fdf4">
                <i class="bi bi-check-circle-fill" style="color:#16a34a;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Active</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a;letter-spacing:-.02em">{{ $customers->where('status','Active')->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2" style="width:36px;height:36px;background:#f8fafc">
                <i class="bi bi-dash-circle-fill" style="color:#64748b;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Inactive</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a;letter-spacing:-.02em">{{ $customers->where('status','Inactive')->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2" style="width:36px;height:36px;background:#fef2f2">
                <i class="bi bi-slash-circle-fill" style="color:#dc2626;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Blocked</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a;letter-spacing:-.02em">{{ $customers->where('status','Blocked')->count() }}</div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="rounded-3 overflow-hidden" style="background:#fff;border:1px solid #e2e8f0">
    <div class="d-flex align-items-center justify-content-between px-4 py-3" style="border-bottom:1px solid #e2e8f0">
        <span class="fw-semibold" style="font-size:14px;color:#0f172a">Customer List</span>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" style="--bs-table-bg:transparent;--bs-table-hover-bg:#f8fafc;--bs-table-color:#0f172a">
            <thead style="background:#f8fafc">
                <tr>
                    <th class="py-3 ps-4" style="width:48px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">#</th>
                    <th class="py-3" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Customer</th>
                    <th class="py-3" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Contact</th>
                    <th class="py-3" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Company</th>
                    <th class="py-3" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Status</th>
                    <th class="py-3 pe-4 text-end" style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;border-bottom:1px solid #e2e8f0;border-top:none">Actions</th>
                </tr>
            </thead>
            <tbody class="table-hover">
                @forelse($customers as $customer)
                @php
                    $avatarColors = [
                        ['bg'=>'#eff6ff','color'=>'#2563eb'],
                        ['bg'=>'#f0fdf4','color'=>'#16a34a'],
                        ['bg'=>'#fdf4ff','color'=>'#9333ea'],
                        ['bg'=>'#fff7ed','color'=>'#ea580c'],
                        ['bg'=>'#fef2f2','color'=>'#dc2626'],
                        ['bg'=>'#f0f9ff','color'=>'#0284c7'],
                    ];
                    $ac = $avatarColors[$loop->index % count($avatarColors)];
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9">
                    <td class="ps-4 align-middle" style="border:none;color:#cbd5e1;font-size:12px;font-weight:600">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="align-middle" style="border:none">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-2 d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                style="width:36px;height:36px;background:{{ $ac['bg'] }};color:{{ $ac['color'] }};font-size:13px">
                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="color:#0f172a;font-size:13px">{{ $customer->name }}</div>
                                @if($customer->address)
                                    <div style="font-size:11px;color:#94a3b8">{{ $customer->address }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="align-middle" style="border:none">
                        @if($customer->email)
                            <div style="font-size:13px;color:#2563eb">{{ $customer->email }}</div>
                        @endif
                        @if($customer->phone)
                            <div style="font-size:11px;color:#94a3b8">{{ $customer->phone }}</div>
                        @endif
                        @if(!$customer->email && !$customer->phone)
                            <span style="color:#cbd5e1;font-size:13px">—</span>
                        @endif
                    </td>
                    <td class="align-middle" style="border:none;color:#64748b;font-size:13px">
                        {{ $customer->company ?? '—' }}
                    </td>
                    <td class="align-middle" style="border:none">
                        @php
                            $statusStyle = match($customer->status) {
                                'Active'   => 'background:#f0fdf4;color:#15803d',
                                'Inactive' => 'background:#f8fafc;color:#64748b',
                                'Blocked'  => 'background:#fef2f2;color:#dc2626',
                                default    => 'background:#f8fafc;color:#64748b',
                            };
                        @endphp
                        <span class="rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                            style="font-size:11px;{{ $statusStyle }}">
                            <i class="bi bi-circle-fill" style="font-size:5px"></i>
                            {{ $customer->status }}
                        </span>
                    </td>
                    <td class="align-middle pe-4 text-end" style="border:none">
                        <div class="d-flex gap-1 justify-content-end">
                            <button class="btn btn-sm d-flex align-items-center justify-content-center"
                                style="width:30px;height:30px;background:none;border:1px solid #e2e8f0;border-radius:6px;color:#64748b;padding:0"
                                data-bs-toggle="modal" data-bs-target="#editCustomerModal{{ $customer->id }}">
                                <i class="bi bi-pencil-fill" style="font-size:12px"></i>
                            </button>
                            <form action="/customers/{{ $customer->id }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="btn btn-sm d-flex align-items-center justify-content-center"
                                    style="width:30px;height:30px;background:none;border:1px solid #fecaca;border-radius:6px;color:#dc2626;padding:0"
                                    onclick="return confirm('Delete {{ addslashes($customer->name) }}?')">
                                    <i class="bi bi-trash-fill" style="font-size:12px"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Edit Modal --}}
                <div class="modal fade" id="editCustomerModal{{ $customer->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0" style="border-radius:16px!important;box-shadow:0 20px 60px rgba(0,0,0,.12)">
                            <form action="/customers/{{ $customer->id }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header border-0 pb-0 px-4 pt-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                                            style="width:40px;height:40px;background:#eff6ff">
                                            <i class="bi bi-pencil-fill" style="color:#2563eb;font-size:15px"></i>
                                        </div>
                                        <div>
                                            <h5 class="modal-title fw-bold mb-0" style="color:#0f172a">Edit Customer</h5>
                                            <small style="color:#94a3b8">{{ $customer->name }}</small>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body px-4 py-3">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Name *</label>
                                            <input type="text" name="name" class="form-control" value="{{ $customer->name }}"
                                                style="border-radius:8px;font-size:14px;background:#f8fafc" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Email</label>
                                            <input type="email" name="email" class="form-control" value="{{ $customer->email }}"
                                                style="border-radius:8px;font-size:14px;background:#f8fafc">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Phone</label>
                                            <input type="text" name="phone" class="form-control" value="{{ $customer->phone }}"
                                                style="border-radius:8px;font-size:14px;background:#f8fafc">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Company</label>
                                            <input type="text" name="company" class="form-control" value="{{ $customer->company }}"
                                                style="border-radius:8px;font-size:14px;background:#f8fafc">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Address</label>
                                            <input type="text" name="address" class="form-control" value="{{ $customer->address }}"
                                                style="border-radius:8px;font-size:14px;background:#f8fafc">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Status</label>
                                            <select name="status" class="form-select" style="border-radius:8px;font-size:14px;background:#f8fafc">
                                                <option value="Active"   {{ $customer->status === 'Active'   ? 'selected' : '' }}>Active</option>
                                                <option value="Inactive" {{ $customer->status === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                                <option value="Blocked"  {{ $customer->status === 'Blocked'  ? 'selected' : '' }}>Blocked</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Notes</label>
                                            <textarea name="notes" class="form-control" rows="2"
                                                style="border-radius:8px;font-size:14px;background:#f8fafc">{{ $customer->notes }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 px-4 pb-4 pt-2" style="background:#f8fafc;border-radius:0 0 16px 16px">
                                    <button type="button" class="btn fw-semibold" data-bs-dismiss="modal"
                                        style="border-radius:8px;font-size:13px;color:#64748b;border-color:#e2e8f0">Cancel</button>
                                    <button type="submit" class="btn fw-semibold"
                                        style="background:#2563eb;color:#fff;border:none;border-radius:8px;font-size:13px">
                                        <i class="bi bi-check-lg me-1"></i> Save Changes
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
                        <p class="fw-semibold mt-3 mb-1" style="color:#64748b">No customers yet</p>
                        <p style="color:#94a3b8;font-size:13px">Click "Add Customer" to get started</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add Customer Modal --}}
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius:16px!important;box-shadow:0 20px 60px rgba(0,0,0,.12)">
            <form action="/customers" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                            style="width:40px;height:40px;background:#2563eb">
                            <i class="bi bi-person-plus-fill text-white" style="font-size:16px"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" style="color:#0f172a">Add Customer</h5>
                            <small style="color:#94a3b8">Fill in the customer details</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="Juan dela Cruz"
                                style="border-radius:8px;font-size:14px;background:#f8fafc" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="juan@email.com"
                                style="border-radius:8px;font-size:14px;background:#f8fafc">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Phone</label>
                            <input type="text" name="phone" class="form-control" placeholder="09xxxxxxxxx"
                                style="border-radius:8px;font-size:14px;background:#f8fafc">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Company</label>
                            <input type="text" name="company" class="form-control" placeholder="ABC Corp"
                                style="border-radius:8px;font-size:14px;background:#f8fafc">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Address</label>
                            <input type="text" name="address" class="form-control" placeholder="Manila, Philippines"
                                style="border-radius:8px;font-size:14px;background:#f8fafc">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Status</label>
                            <select name="status" class="form-select" style="border-radius:8px;font-size:14px;background:#f8fafc">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                                <option value="Blocked">Blocked</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:12px;color:#475569">Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes..."
                                style="border-radius:8px;font-size:14px;background:#f8fafc"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2" style="background:#f8fafc;border-radius:0 0 16px 16px">
                    <button type="button" class="btn fw-semibold" data-bs-dismiss="modal"
                        style="border-radius:8px;font-size:13px;color:#64748b;border-color:#e2e8f0">Cancel</button>
                    <button type="submit" class="btn fw-semibold"
                        style="background:#2563eb;color:#fff;border:none;border-radius:8px;font-size:13px">
                        <i class="bi bi-plus-lg me-1"></i> Add Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection