<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontakto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif !important; box-sizing: border-box; }
        body { background: #f4f6f9; margin: 0; color: #0f172a; }

        .kt-topnav {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .kt-brand {
            display: flex; align-items: center; gap: 8px;
            text-decoration: none;
        }
        .kt-brand-icon {
            width: 32px; height: 32px; background: #2563eb;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .kt-brand-name { font-size: 16px; font-weight: 700; color: #0f172a; letter-spacing: -.02em; }

        .kt-nav { display: flex; align-items: center; gap: 2px; }
        .kt-nav-link {
            display: flex; align-items: center; gap: 6px;
            padding: .45rem .85rem; border-radius: 8px;
            font-size: 13px; font-weight: 500; color: #64748b;
            text-decoration: none; transition: all .12s;
        }
        .kt-nav-link:hover { background: #f1f5f9; color: #0f172a; }
        .kt-nav-link.active { background: #eff6ff; color: #2563eb; font-weight: 600; }
        .kt-nav-link i { font-size: 15px; }

        .kt-user-pill {
            display: flex; align-items: center; gap: 8px;
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 99px; padding: 4px 12px 4px 4px;
        }
        .kt-user-avatar {
            width: 26px; height: 26px; border-radius: 50%;
            background: #2563eb; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; overflow: hidden;
        }
        .kt-user-name { font-size: 12px; font-weight: 600; color: #0f172a; }

        .kt-page { max-width: 1100px; margin: 0 auto; padding: 1.75rem 1.5rem; }

        /* Mobile */
        @media (max-width: 768px) {
            .kt-nav { display: none; }
            .kt-nav.open { display: flex; flex-direction: column; position: absolute; top: 60px; left: 0; right: 0; background: #fff; border-bottom: 1px solid #e2e8f0; padding: .75rem 1rem; z-index: 99; }
            .kt-mobile-toggle { display: flex !important; }
            .kt-page { padding: 1rem; }
        }
        .kt-mobile-toggle {
            display: none; background: none; border: none;
            color: #64748b; font-size: 20px; cursor: pointer;
        }
    </style>
</head>
<body>

<nav class="kt-topnav">
    <a href="/dashboard" class="kt-brand">
        <div class="kt-brand-icon">
            <i class="bi bi-person-lines-fill text-white" style="font-size:15px"></i>
        </div>
        <span class="kt-brand-name">Kontakto</span>
    </a>

    <div class="kt-nav" id="ktNav">
        <a href="/dashboard" class="kt-nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="/customers" class="kt-nav-link {{ request()->is('customers*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Customers
        </a>
        <a href="/profile" class="kt-nav-link {{ request()->is('profile*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Profile
        </a>
        @auth
        @if(Auth::user()->isAdmin())
        <a href="/users" class="kt-nav-link {{ request()->is('users*') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i> Users
        </a>
        @endif
        @endauth
    </div>

    <div class="d-flex align-items-center gap-2">
        @auth
        <div class="kt-user-pill">
            <div class="kt-user-avatar">
                @if(Auth::user()->avatar)
                    <img src="{{ str_starts_with(Auth::user()->avatar, 'data:image') ? Auth::user()->avatar : asset('storage/' . Auth::user()->avatar) }}"
                         alt="Avatar"
                         style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                @else
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                @endif
            </div>
            <span class="kt-user-name">
                {{ Auth::user()->name }}
                @if(Auth::user()->isAdmin()) · <span style="color:#2563eb">Admin</span> @endif
            </span>
        </div>
        <form action="/logout" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm fw-semibold"
                style="background:none;border:1px solid #e2e8f0;color:#64748b;border-radius:8px;font-size:12px">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
        @endauth
        <button class="kt-mobile-toggle" onclick="document.getElementById('ktNav').classList.toggle('open')">
            <i class="bi bi-list"></i>
        </button>
    </div>
</nav>

<div class="kt-page">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toast').forEach(function (el) {
            new bootstrap.Toast(el, { delay: 4000 }).show();
        });
    });
</script>
</body>
</html>