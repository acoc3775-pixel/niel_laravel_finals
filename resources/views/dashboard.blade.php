@extends('layouts.main')

@section('content')

@php
    $statusLabels = ['Active', 'Inactive', 'Blocked'];
    $statusData = [
        (int) ($activeCount ?? 0),
        (int) ($inactiveCount ?? 0),
        (int) ($blockedCount ?? 0),
    ];
@endphp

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
        <h2 class="fw-bold mb-0" style="color:#0f172a;font-size:1.5rem;letter-spacing:-.02em">Dashboard</h2>
        <small style="color:#94a3b8">
            @if(Auth::user()->isAdmin()) Admin overview — all customers & users
            @else Your customer overview @endif
        </small>
    </div>
    @if(Auth::user()->isAdmin())
    <span class="rounded-pill px-3 py-1 fw-semibold" style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;font-size:12px">
        <i class="bi bi-shield-fill-check me-1"></i> Admin
    </span>
    @endif
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="{{ Auth::user()->isAdmin() ? 'col-6 col-md-3' : 'col-6 col-md-4' }}">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2"
                style="width:36px;height:36px;background:#eff6ff">
                <i class="bi bi-people-fill" style="color:#2563eb;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">
                {{ Auth::user()->isAdmin() ? 'Total Customers' : 'My Customers' }}
            </div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a;letter-spacing:-.02em">{{ $totalCustomers }}</div>
        </div>
    </div>

    @if(Auth::user()->isAdmin())
    <div class="col-6 col-md-3">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2"
                style="width:36px;height:36px;background:#f0fdf4">
                <i class="bi bi-person-badge-fill" style="color:#16a34a;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Total Users</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a;letter-spacing:-.02em">{{ $totalUsers }}</div>
        </div>
    </div>
    @endif

    <div class="{{ Auth::user()->isAdmin() ? 'col-6 col-md-3' : 'col-6 col-md-4' }}">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2"
                style="width:36px;height:36px;background:#f0fdf4">
                <i class="bi bi-check-circle-fill" style="color:#16a34a;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Active</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a;letter-spacing:-.02em">{{ $activeCount }}</div>
        </div>
    </div>

    <div class="{{ Auth::user()->isAdmin() ? 'col-6 col-md-3' : 'col-6 col-md-4' }}">
        <div class="rounded-3 p-3" style="background:#fff;border:1px solid #e2e8f0">
            <div class="rounded-2 d-flex align-items-center justify-content-center mb-2"
                style="width:36px;height:36px;background:#fef2f2">
                <i class="bi bi-slash-circle-fill" style="color:#dc2626;font-size:16px"></i>
            </div>
            <div style="font-size:12px;color:#94a3b8;font-weight:500;margin-bottom:4px">Blocked</div>
            <div class="fw-bold" style="font-size:1.5rem;color:#0f172a;letter-spacing:-.02em">{{ $blockedCount }}</div>
        </div>
    </div>
</div>

{{-- Chart --}}
<div class="rounded-3 p-4" style="background:#fff;border:1px solid #e2e8f0">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:4px">
                Overview
            </div>
            <div class="fw-bold" style="color:#0f172a;font-size:15px">Customers by Status</div>
        </div>
        <div class="d-flex gap-3">
            <div class="d-flex align-items-center gap-1" style="font-size:12px;color:#64748b">
                <span style="width:10px;height:10px;border-radius:50%;background:#2563eb;display:inline-block"></span> Active
            </div>
            <div class="d-flex align-items-center gap-1" style="font-size:12px;color:#64748b">
                <span style="width:10px;height:10px;border-radius:50%;background:#94a3b8;display:inline-block"></span> Inactive
            </div>
            <div class="d-flex align-items-center gap-1" style="font-size:12px;color:#64748b">
                <span style="width:10px;height:10px;border-radius:50%;background:#ef4444;display:inline-block"></span> Blocked
            </div>
        </div>
    </div>
    <div style="position:relative;height:280px">
        <canvas id="statusChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusLabels = @json($statusLabels);
    const statusData = @json($statusData);

    const canvas = document.getElementById('statusChart');

    if (!canvas) {
        return;
    }

    new Chart(canvas.getContext('2d'), {
        type: 'bar',
        data: {
            labels: statusLabels,
            datasets: [{
                label: 'Customers',
                data: statusData,
                backgroundColor: ['#2563eb', '#94a3b8', '#ef4444'],
                borderWidth: 0,
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 60,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#f1f5f9',
                    bodyColor: '#94a3b8',
                    borderColor: '#1e293b',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(ctx) {
                            return ' ' + ctx.parsed.y + ' customers';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    suggestedMax: 2,
                    ticks: {
                        color: '#94a3b8',
                        stepSize: 1,
                        precision: 0,
                        font: { size: 12 }
                    },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    ticks: {
                        color: '#475569',
                        font: { size: 13, weight: '600' }
                    },
                    grid: { display: false }
                }
            }
        }
    });
});
</script>

@endsection