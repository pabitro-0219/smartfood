{{-- ============================================================ --}}
{{-- FILE: resources/views/layouts/admin.blade.php              --}}
{{-- Admin panel master layout                                  --}}
{{-- ============================================================ --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') – SmartFood Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    :root {
        --primary: #FF6B35; --primary-dark: #E84F1C; --secondary: #C0392B;
        --dark: #1A1A2E;    --dark-soft: #2D2D44;    --sidebar-w: 260px;
        --grey: #6B7280;    --grey-light: #F3F4F6;    --white: #FFFFFF;
        --success: #10B981; --warning: #F59E0B;       --danger: #EF4444;
        --info: #3B82F6;    --radius: 14px;           --transition: all .3s ease;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Poppins', sans-serif; background: #F0F2F5; color: var(--dark); }

    /* ── Sidebar ──────────────────────────────────── */
    .sidebar {
        position: fixed; left: 0; top: 0; bottom: 0;
        width: var(--sidebar-w);
        background: var(--dark);
        color: rgba(255,255,255,.8);
        display: flex; flex-direction: column;
        z-index: 200;
        transition: var(--transition);
    }
    .sidebar-brand {
        padding: 24px 20px;
        border-bottom: 1px solid rgba(255,255,255,.08);
        display: flex; align-items: center; gap: 12px;
    }
    .sidebar-brand .logo-icon {
        width: 40px; height: 40px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0;
    }
    .sidebar-brand .brand-text { font-size: 1.1rem; font-weight: 800; color: var(--white); }
    .sidebar-brand .brand-sub  { font-size: .7rem; color: rgba(255,255,255,.5); margin-top: 1px; }

    .sidebar-nav { flex: 1; padding: 16px 0; overflow-y: auto; }
    .nav-section-label {
        font-size: .65rem; font-weight: 700; letter-spacing: .12em;
        text-transform: uppercase; color: rgba(255,255,255,.3);
        padding: 8px 20px 4px; margin-top: 8px;
    }
    .sidebar-link {
        display: flex; align-items: center; gap: 12px;
        padding: 11px 20px; font-size: .88rem; font-weight: 500;
        color: rgba(255,255,255,.65); text-decoration: none;
        border-radius: 0; transition: var(--transition);
        position: relative; margin: 2px 10px; border-radius: 10px;
    }
    .sidebar-link i { width: 18px; text-align: center; font-size: .95rem; }
    .sidebar-link:hover  { background: rgba(255,255,255,.08); color: var(--white); }
    .sidebar-link.active { background: var(--primary); color: var(--white); box-shadow: 0 4px 15px rgba(255,107,53,.4); }
    .sidebar-link .badge-count {
        margin-left: auto; background: var(--primary); color: var(--white);
        font-size: .65rem; font-weight: 700; padding: 2px 7px; border-radius: 50px;
    }
    .sidebar-link.active .badge-count { background: rgba(255,255,255,.25); }

    .sidebar-footer { padding: 16px; border-top: 1px solid rgba(255,255,255,.08); }
    .admin-profile {
        display: flex; align-items: center; gap: 10px;
        padding: 10px; border-radius: 10px;
        transition: var(--transition); cursor: pointer;
    }
    .admin-profile:hover { background: rgba(255,255,255,.08); }
    .admin-avatar {
        width: 36px; height: 36px; border-radius: 50%;
        background: var(--primary); display: flex; align-items: center;
        justify-content: center; font-weight: 700; font-size: .9rem; color: var(--white);
        flex-shrink: 0;
    }
    .admin-name  { font-size: .85rem; font-weight: 600; color: var(--white); }
    .admin-role  { font-size: .72rem; color: rgba(255,255,255,.4); }

    /* ── Main content ─────────────────────────────── */
    .main-wrap { margin-left: var(--sidebar-w); min-height: 100vh; }

    /* Top bar */
    .topbar {
        background: var(--white); padding: 0 28px;
        height: 70px; display: flex; align-items: center; justify-content: space-between;
        box-shadow: 0 1px 0 var(--grey-light);
        position: sticky; top: 0; z-index: 100;
    }
    .topbar-title { font-size: 1.1rem; font-weight: 700; }
    .topbar-right { display: flex; align-items: center; gap: 14px; }
    .topbar-btn {
        width: 38px; height: 38px; border-radius: 10px; background: var(--grey-light);
        border: none; cursor: pointer; display: flex; align-items: center;
        justify-content: center; color: var(--grey); font-size: .9rem;
        transition: var(--transition);
    }
    .topbar-btn:hover { background: var(--primary); color: var(--white); }

    /* Content area */
    .content { padding: 28px; }

    /* Stat cards */
    .stat-cards { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; margin-bottom: 28px; }
    .stat-card {
        background: var(--white); border-radius: var(--radius);
        padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,.05);
        position: relative; overflow: hidden;
        transition: var(--transition);
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,0,0,.1); }
    .stat-card::after {
        content: ''; position: absolute;
        width: 80px; height: 80px; border-radius: 50%;
        right: -20px; top: -20px;
        background: rgba(255,107,53,.08);
    }
    .stat-icon {
        width: 48px; height: 48px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem; margin-bottom: 14px;
    }
    .stat-label { font-size: .8rem; color: var(--grey); font-weight: 500; margin-bottom: 4px; }
    .stat-value { font-size: 1.8rem; font-weight: 800; line-height: 1; }
    .stat-change { font-size: .78rem; margin-top: 6px; }
    .stat-change.up   { color: var(--success); }
    .stat-change.down { color: var(--danger); }

    /* Tables */
    .admin-card {
        background: var(--white); border-radius: var(--radius);
        box-shadow: 0 2px 12px rgba(0,0,0,.05); overflow: hidden;
        margin-bottom: 24px;
    }
    .admin-card-header {
        padding: 20px 24px; border-bottom: 1px solid var(--grey-light);
        display: flex; align-items: center; justify-content: space-between;
    }
    .admin-card-title { font-size: 1rem; font-weight: 700; }
    .admin-table { width: 100%; border-collapse: collapse; }
    .admin-table th {
        text-align: left; padding: 12px 16px;
        font-size: .75rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .06em; color: var(--grey);
        background: var(--grey-light); white-space: nowrap;
    }
    .admin-table td {
        padding: 14px 16px; border-bottom: 1px solid var(--grey-light);
        font-size: .88rem; vertical-align: middle;
    }
    .admin-table tr:last-child td { border-bottom: none; }
    .admin-table tr:hover td { background: rgba(255,107,53,.02); }

    /* Badges */
    .badge { display:inline-block; padding:4px 10px; border-radius:50px; font-size:.72rem; font-weight:700; }
    .badge-success  { background:rgba(16,185,129,.12); color:var(--success); }
    .badge-warning  { background:rgba(245,158,11,.12); color:var(--warning); }
    .badge-danger   { background:rgba(239,68,68,.12);  color:var(--danger);  }
    .badge-info     { background:rgba(59,130,246,.12); color:var(--info);    }
    .badge-primary  { background:rgba(255,107,53,.12); color:var(--primary); }
    .badge-secondary{ background:rgba(107,114,128,.12);color:var(--grey);    }

    /* Form elements */
    .form-group { margin-bottom: 20px; }
    .form-label { display:block; font-size:.85rem; font-weight:600; margin-bottom:6px; }
    .form-label .req { color:var(--danger); margin-left:2px; }
    .form-control {
        width:100%; padding:11px 16px;
        border:2px solid var(--grey-light); border-radius:var(--radius-sm,8px);
        font-family:Poppins,sans-serif; font-size:.9rem; outline:none; transition:var(--transition);
    }
    .form-control:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(255,107,53,.1); }
    .form-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    textarea.form-control { resize:vertical; min-height:100px; }

    /* Action buttons */
    .btn-action {
        padding:6px 14px; border-radius:8px; font-size:.78rem; font-weight:600;
        cursor:pointer; border:none; font-family:Poppins,sans-serif;
        text-decoration:none; display:inline-flex; align-items:center; gap:6px;
        transition:var(--transition);
    }
    .btn-edit   { background:rgba(59,130,246,.1);  color:var(--info);    }
    .btn-edit:hover  { background:var(--info);    color:var(--white); }
    .btn-delete { background:rgba(239,68,68,.1);  color:var(--danger);  }
    .btn-delete:hover{ background:var(--danger);  color:var(--white); }
    .btn-view   { background:rgba(107,114,128,.1);color:var(--grey);    }
    .btn-view:hover  { background:var(--grey);    color:var(--white); }

    .btn { display:inline-flex;align-items:center;gap:8px;padding:11px 24px;border-radius:50px;font-family:Poppins,sans-serif;font-size:.88rem;font-weight:600;cursor:pointer;border:2px solid transparent;transition:var(--transition); text-decoration:none; }
    .btn-primary { background:var(--primary); color:var(--white); }
    .btn-primary:hover { background:var(--primary-dark); }
    .btn-outline { background:transparent; color:var(--primary); border-color:var(--primary); }
    .btn-outline:hover { background:var(--primary); color:var(--white); }
    .btn-danger  { background:var(--danger); color:var(--white); border-color:var(--danger); }
    .btn-sm { padding:8px 16px; font-size:.8rem; }

    /* Alerts */
    .alert { padding:14px 18px; border-radius:8px; margin-bottom:20px; display:flex; align-items:center; gap:10px; font-size:.88rem; }
    .alert-success { background:rgba(16,185,129,.1); color:#065F46; border-left:4px solid var(--success); }
    .alert-danger  { background:rgba(239,68,68,.1);  color:#7F1D1D; border-left:4px solid var(--danger);  }

    /* Image preview */
    .img-preview { width:100px; height:100px; border-radius:10px; object-fit:cover; margin-top:8px; display:none; border:2px solid var(--grey-light); }
    .food-thumb  { width:48px;  height:48px;  border-radius:8px; object-fit:cover; }

    /* Status select */
    .status-select {
        padding:6px 12px; border-radius:50px; border:none; font-family:Poppins,sans-serif;
        font-size:.78rem; font-weight:700; cursor:pointer; outline:none;
    }

    @media (max-width:1024px) { .stat-cards { grid-template-columns:repeat(2,1fr); } }
    @media (max-width:768px)  {
        .sidebar { transform:translateX(-100%); }
        .sidebar.open { transform:translateX(0); }
        .main-wrap { margin-left:0; }
        .stat-cards { grid-template-columns:1fr; }
    }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-icon">🍔</div>
        <div>
            <div class="brand-text">SmartFood</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge"></i> Dashboard
        </a>

        <div class="nav-section-label">Food Management</div>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <i class="fa-solid fa-tags"></i> Categories
        </a>
        <a href="{{ route('admin.foods.index') }}" class="sidebar-link {{ request()->routeIs('admin.foods*') ? 'active' : '' }}">
            <i class="fa-solid fa-burger"></i> Foods
        </a>

        <div class="nav-section-label">Orders</div>
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
            <i class="fa-solid fa-receipt"></i> All Orders
            @php $pendingCount = \App\Models\Order::where('status','pending')->count(); @endphp
            @if($pendingCount > 0)
                <span class="badge-count">{{ $pendingCount }}</span>
            @endif
        </a>

        <div class="nav-section-label">Users</div>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Users
        </a>

        <div class="nav-section-label">Account</div>
        <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
            <i class="fa-solid fa-globe"></i> View Website
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="sidebar-link" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;color:rgba(255,255,255,.65);">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </nav>

    <div class="sidebar-footer">
        <div class="admin-profile">
            <div class="admin-avatar">
                {{ strtoupper(substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <div class="admin-name">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</div>
                <div class="admin-role">Super Admin</div>
            </div>
        </div>
    </div>
</aside>

{{-- MAIN --}}
<div class="main-wrap">
    {{-- Top bar --}}
    <div class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-right">
            <a href="{{ route('home') }}" class="topbar-btn" title="View Site" target="_blank">
                <i class="fa-solid fa-globe"></i>
            </a>
            <div style="font-size:.85rem;color:var(--grey);">
                Welcome, <strong>{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</strong>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script>
// Mobile sidebar toggle
document.addEventListener('keydown', e => { if (e.key === 'Escape') document.getElementById('sidebar').classList.remove('open'); });
</script>
@stack('scripts')
</body>
</html>
