<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="color:#ffffff;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KUGAS') }} — @yield('title', 'Kumpulan Tugas')</title>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            color: #ffffff !important;
            background: #08080f;
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
            margin: 0; padding: 0;
        }

        /* ── Mesh background ── */
        .mesh-bg {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 60% 50% at 10% 20%, rgba(99,60,255,.28) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 90% 80%, rgba(220,40,160,.22) 0%, transparent 55%),
                radial-gradient(ellipse 70% 60% at 50% 50%, rgba(30,20,80,.8) 0%, transparent 70%),
                #08080f;
        }
        .mesh-orb {
            position: absolute; border-radius: 9999px;
            filter: blur(90px); opacity: .3; pointer-events: none;
            animation: drift 14s ease-in-out infinite alternate;
        }
        .orb1 { width:500px;height:500px;background:rgba(111,76,255,.4);top:-150px;left:-100px; }
        .orb2 { width:400px;height:400px;background:rgba(220,50,180,.35);bottom:-100px;right:-100px;animation-delay:-6s; }
        @keyframes drift { from{transform:translate(0,0) scale(1)} to{transform:translate(20px,15px) scale(1.04)} }

        .grain-overlay {
            position: fixed; inset: 0; pointer-events: none; z-index: 1;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            opacity: .28;
        }

        /* ══════════════════════════
           SIDEBAR
        ══════════════════════════ */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: 248px;
            background: rgba(12,8,28,.85);
            backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
            border-right: 1px solid rgba(255,255,255,.07);
            z-index: 50;
            display: flex; flex-direction: column;
            transition: transform .3s ease;
        }

        /* Brand */
        .sb-brand {
            display: flex; align-items: center; gap: 12px;
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            flex-shrink: 0;
        }
        .sb-logo {
            width: 36px; height: 36px; border-radius: 11px;
            background: linear-gradient(135deg, #7c3aed, #db2777);
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; color: #fff;
            box-shadow: 0 4px 14px rgba(124,58,237,.4); flex-shrink: 0;
        }
        .sb-name {
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem; font-weight: 800; color: #fff !important;
            line-height: 1;
        }
        .sb-sub { font-size: .68rem; color: rgba(255,255,255,.28) !important; margin-top: 3px; }

        /* Nav */
        .sb-nav {
            flex: 1; overflow-y: auto; padding: 14px 12px;
        }
        .sb-nav::-webkit-scrollbar { width: 3px; }
        .sb-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.08); border-radius: 3px; }

        .sb-section {
            font-size: .62rem; font-weight: 700;
            letter-spacing: .12em; text-transform: uppercase;
            color: rgba(255,255,255,.2) !important;
            padding: 0 10px;
            margin: 16px 0 6px;
        }
        .sb-section:first-child { margin-top: 4px; }

        .sb-divider {
            height: 1px; background: rgba(255,255,255,.06);
            margin: 10px 10px;
        }

        /* Nav item */
        .nav-item {
            display: flex; align-items: center; gap: 11px;
            padding: 9px 10px;
            border-radius: 12px;
            color: rgba(255,255,255,.45) !important;
            font-size: .855rem; font-weight: 500;
            text-decoration: none;
            transition: all .2s ease;
            margin-bottom: 2px;
            border: 1px solid transparent;
            position: relative;
        }
        .nav-item:hover {
            background: rgba(255,255,255,.06);
            color: rgba(255,255,255,.82) !important;
        }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(124,58,237,.22), rgba(219,39,119,.14));
            color: #fff !important;
            border-color: rgba(139,92,246,.2);
        }

        .nav-icon {
            width: 32px; height: 32px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: .78rem;
            background: rgba(255,255,255,.06);
            flex-shrink: 0;
            transition: all .2s;
            color: rgba(255,255,255,.4) !important;
        }
        .nav-item:hover .nav-icon {
            background: rgba(255,255,255,.1);
            color: rgba(255,255,255,.75) !important;
        }
        .nav-item.active .nav-icon {
            background: linear-gradient(135deg, #7c3aed, #db2777);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(124,58,237,.35);
        }

        /* Add task button — special CTA */
        .nav-item-cta {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 10px;
            border-radius: 12px;
            color: #fff !important;
            font-size: .855rem; font-weight: 700;
            text-decoration: none;
            transition: all .2s ease;
            margin-bottom: 2px;
            background: linear-gradient(135deg, rgba(124,58,237,.25), rgba(219,39,119,.18));
            border: 1px solid rgba(139,92,246,.25);
        }
        .nav-item-cta:hover {
            background: linear-gradient(135deg, rgba(124,58,237,.38), rgba(219,39,119,.28));
            box-shadow: 0 4px 16px rgba(124,58,237,.25);
            transform: translateY(-1px);
        }
        .nav-item-cta.active {
            background: linear-gradient(135deg, #7c3aed, #db2777);
            box-shadow: 0 4px 20px rgba(124,58,237,.45);
            border-color: transparent;
        }
        .nav-icon-cta {
            width: 32px; height: 32px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: .78rem;
            background: rgba(255,255,255,.15);
            flex-shrink: 0;
            color: #fff !important;
        }
        .nav-item-cta.active .nav-icon-cta { background: rgba(255,255,255,.2); }

        /* User card bottom */
        .sb-user {
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,.06);
            flex-shrink: 0;
        }
        .sb-user-inner {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px;
            border-radius: 14px;
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.07);
            cursor: pointer;
            transition: background .2s;
            position: relative;
            text-decoration: none;
        }
        .sb-user-inner:hover { background: rgba(255,255,255,.08); }
        .sb-avatar {
            width: 34px; height: 34px; border-radius: 10px;
            background: linear-gradient(135deg, #7c3aed, #db2777);
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem; font-weight: 700; color: #fff !important;
            flex-shrink: 0;
        }
        .sb-user-name  { font-size: .8rem; font-weight: 600; color: #fff !important; line-height: 1; }
        .sb-user-email { font-size: .68rem; color: rgba(255,255,255,.32) !important; margin-top: 2px; }
        .sb-user-icon  { margin-left: auto; color: rgba(255,255,255,.2) !important; font-size: .7rem; }

        /* ══════════════════════════
           TOPBAR
        ══════════════════════════ */
        .topbar {
            position: sticky; top: 0; z-index: 30;
            height: 60px;
            background: rgba(12,8,28,.7);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,.06);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px;
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar-title {
            font-family: 'Outfit', sans-serif;
            font-size: .95rem; font-weight: 700;
            color: #fff !important;
        }
        .topbar-breadcrumb {
            font-size: .78rem; color: rgba(255,255,255,.3) !important;
            display: flex; align-items: center; gap: 6px;
        }
        .topbar-breadcrumb i { font-size: .65rem; }

        /* Hamburger */
        .hamburger {
            display: none;
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.1);
            align-items: center; justify-content: center;
            color: rgba(255,255,255,.65) !important;
            cursor: pointer; transition: all .2s;
        }
        .hamburger:hover { background: rgba(255,255,255,.12); color: #fff !important; }

        /* Topbar right actions */
        .topbar-actions { display: flex; align-items: center; gap: 10px; }

        .topbar-avatar {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #7c3aed, #db2777);
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem; font-weight: 700; color: #fff !important;
            cursor: pointer; transition: all .2s;
            border: 1.5px solid rgba(139,92,246,.3);
            flex-shrink: 0;
        }
        .topbar-avatar:hover { box-shadow: 0 0 16px rgba(124,58,237,.45); transform: scale(1.05); }

        /* Dropdown */
        .dropdown-wrap { position: relative; }
        .dropdown-panel {
            position: absolute; right: 0; top: calc(100% + 10px);
            width: 210px;
            background: rgba(14,9,35,.97);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 16px; padding: 8px;
            box-shadow: 0 16px 40px rgba(0,0,0,.55);
            display: none; z-index: 100;
        }
        .dropdown-panel.open { display: block; animation: fadeDown .18s ease; }
        @keyframes fadeDown { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }

        .dp-header {
            padding: 10px 12px 10px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            margin-bottom: 6px;
        }
        .dp-name  { font-size: .84rem; font-weight: 700; color: #fff !important; }
        .dp-email { font-size: .71rem; color: rgba(255,255,255,.3) !important; margin-top: 2px; word-break: break-all; }

        .dp-item {
            display: flex; align-items: center; gap: 9px;
            padding: 8px 12px; border-radius: 10px;
            color: rgba(255,255,255,.55) !important;
            font-size: .82rem; font-weight: 500;
            text-decoration: none; transition: all .2s;
            cursor: pointer; border: none;
            background: none; width: 100%; text-align: left;
            font-family: 'DM Sans', sans-serif;
        }
        .dp-item:hover { background: rgba(255,255,255,.08); color: #fff !important; }
        .dp-item.danger:hover { background: rgba(239,68,68,.1); color: #f87171 !important; }
        .dp-item i { width: 16px; text-align: center; font-size: .78rem; }
        .dp-divider { height: 1px; background: rgba(255,255,255,.07); margin: 5px 0; }

        /* ══════════════════════════
           MAIN CONTENT
        ══════════════════════════ */
        .main-content { margin-left: 248px; min-height: 100vh; position: relative; z-index: 10; }

        .page-wrapper { padding: 24px 28px; max-width: 1280px; margin: 0 auto; }

        /* Flash messages */
        .flash-success {
            background: rgba(52,211,153,.1); border: 1px solid rgba(52,211,153,.25);
            color: #6ee7b7 !important; border-radius: 14px; padding: 11px 16px;
            font-size: .875rem; display: flex; align-items: center; gap: 10px;
        }
        .flash-error {
            background: rgba(248,113,113,.1); border: 1px solid rgba(248,113,113,.25);
            color: #fca5a5 !important; border-radius: 14px; padding: 11px 16px;
            font-size: .875rem; display: flex; align-items: center; gap: 10px;
        }

        /* Mobile sidebar overlay */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.6); z-index: 40;
            backdrop-filter: blur(2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main-content { margin-left: 0; }
            .hamburger { display: flex; }
            .page-wrapper { padding: 16px 18px; }
            .topbar { padding: 0 16px; }
        }
    </style>

    @stack('styles')

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <!-- Background -->
    <div class="mesh-bg">
        <div class="mesh-orb orb1"></div>
        <div class="mesh-orb orb2"></div>
    </div>
    <div class="grain-overlay"></div>

    <!-- Mobile overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    {{-- ════════════════════════
         SIDEBAR
    ════════════════════════ --}}
    <aside class="sidebar" id="sidebar">

        {{-- Brand --}}
        <div class="sb-brand">
            <div class="sb-logo"><i class="fas fa-layer-group"></i></div>
            <div>
                <div class="sb-name">KUGAS</div>
                <div class="sb-sub">Kumpulan Tugas</div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="sb-nav">

            <div class="sb-section">Menu</div>

            {{-- Semua Tugas — active hanya di /tasks (bukan /tasks/create atau /tasks/{id}/edit) --}}
            <a href="{{ url('/tasks') }}"
               class="nav-item {{ request()->is('tasks') || (request()->is('tasks*') && !request()->is('tasks/create') && !request()->routeIs('tasks.edit')) ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-list-check"></i></div>
                <span>Semua Tugas</span>
            </a>

            {{-- Tambah Tugas — CTA style, active hanya di /tasks/create --}}
            <a href="{{ url('/tasks/create') }}"
               class="nav-item-cta {{ request()->is('tasks/create') ? 'active' : '' }}">
                <div class="nav-icon-cta"><i class="fas fa-plus"></i></div>
                <span>Tambah Tugas</span>
            </a>

            <div class="sb-divider"></div>
            <div class="sb-section">Filter Cepat</div>

            <a href="{{ route('tasks.index', ['filter' => 'pending']) }}"
               class="nav-item {{ request()->is('tasks*') && request()->get('filter') === 'pending' ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-hourglass-half"></i></div>
                <span>Pending</span>
            </a>

            <a href="{{ route('tasks.index', ['filter' => 'selesai']) }}"
               class="nav-item {{ request()->is('tasks*') && request()->get('filter') === 'selesai' ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-circle-check"></i></div>
                <span>Selesai</span>
            </a>

            <div class="sb-divider"></div>
            <div class="sb-section">Akun</div>

            <a href="{{ route('profile.edit') }}"
               class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-user-circle"></i></div>
                <span>Profile Saya</span>
            </a>

        </nav>

        {{-- User card bottom --}}
        <div class="sb-user">
            <div class="sb-user-inner" onclick="toggleDropdown()">
                <div class="sb-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="sb-user-name truncate">{{ Auth::user()->name ?? 'User' }}</div>
                    <div class="sb-user-email truncate">{{ Auth::user()->email ?? '' }}</div>
                </div>
                <i class="fas fa-ellipsis-h sb-user-icon"></i>

                {{-- Dropdown --}}
                <div class="dropdown-panel" id="userDropdown" style="bottom:calc(100% + 8px);top:auto;right:0;">
                    <div class="dp-header">
                        <div class="dp-name">{{ Auth::user()->name }}</div>
                        <div class="dp-email">{{ Auth::user()->email }}</div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="dp-item">
                        <i class="fas fa-user-circle"></i> Profile Saya
                    </a>
                    <div class="dp-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dp-item danger w-full">
                            <i class="fas fa-sign-out-alt"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- ════════════════════════
         MAIN
    ════════════════════════ --}}
    <div class="main-content">

        {{-- Topbar --}}
        <div class="topbar">
            <div class="topbar-left">
                <button class="hamburger" onclick="toggleSidebar()">
                    <i class="fas fa-bars" style="font-size:.8rem;"></i>
                </button>
                <div>
                    <div class="topbar-title">@yield('title', 'KUGAS')</div>
                    <div class="topbar-breadcrumb">
                        <span>KUGAS</span>
                        <i class="fas fa-chevron-right"></i>
                        <span>@yield('title', 'Dashboard')</span>
                    </div>
                </div>
            </div>

            <div class="topbar-actions">
                {{-- Quick add button --}}
                <a href="{{ url('/tasks/create') }}"
                   style="display:flex;align-items:center;gap:6px;padding:7px 14px;border-radius:10px;font-size:.78rem;font-weight:700;color:#fff !important;background:linear-gradient(135deg,#7c3aed,#db2777);text-decoration:none;box-shadow:0 0 18px rgba(124,58,237,.3);transition:all .2s;"
                   onmouseover="this.style.boxShadow='0 0 28px rgba(124,58,237,.5)'"
                   onmouseout="this.style.boxShadow='0 0 18px rgba(124,58,237,.3)'">
                    <i class="fas fa-plus" style="font-size:.7rem;"></i>
                    <span class="hidden sm:inline">Tambah</span>
                </a>

                {{-- Avatar dropdown --}}
                <div class="dropdown-wrap" id="topbarDropWrap">
                    <div class="topbar-avatar" onclick="toggleTopbarDropdown()">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="dropdown-panel" id="topbarDropdown">
                        <div class="dp-header">
                            <div class="dp-name">{{ Auth::user()->name }}</div>
                            <div class="dp-email">{{ Auth::user()->email }}</div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="dp-item">
                            <i class="fas fa-user-circle"></i> Profile Saya
                        </a>
                        <a href="{{ route('tasks.index') }}" class="dp-item">
                            <i class="fas fa-tasks"></i> Tugas Saya
                        </a>
                        <div class="dp-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dp-item danger w-full">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('success') || session('error'))
            <div style="padding: 16px 28px 0;">
                @if(session('success'))
                    <div class="flash-success">
                        <i class="fas fa-check-circle" style="color:#34d399;flex-shrink:0;"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="flash-error">
                        <i class="fas fa-exclamation-circle" style="color:#f87171;flex-shrink:0;"></i>
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        @endif

        {{-- Page content --}}
        <div class="page-wrapper">
            @yield('content')
        </div>
    </div>

<script>
    // ========== SIDEBAR FUNCTIONS ==========
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('open');
    }
    
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('open');
    }

    function toggleDropdown() {
        event.stopPropagation();
        document.getElementById('userDropdown').classList.toggle('open');
        document.getElementById('topbarDropdown').classList.remove('open');
    }

    function toggleTopbarDropdown() {
        event.stopPropagation();
        document.getElementById('topbarDropdown').classList.toggle('open');
        document.getElementById('userDropdown').classList.remove('open');
    }

    document.addEventListener('click', function() {
        const userDropdown = document.getElementById('userDropdown');
        const topbarDropdown = document.getElementById('topbarDropdown');
        if (userDropdown) userDropdown.classList.remove('open');
        if (topbarDropdown) topbarDropdown.classList.remove('open');
    });
</script>

<script>
    // ========== SWEETALERT2 TOAST FUNCTIONS ==========
    window.showToast = function(title, message, type) {
        if (typeof Swal === 'undefined') return;
        
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#1a1a2e',
            color: '#ffffff'
        });
        
        Toast.fire({
            icon: type || 'success',
            title: message || title
        });
    };
    
    window.confirmDelete = function(title, message, callback) {
        if (typeof Swal === 'undefined') return;
        
        Swal.fire({
            title: title || 'Yakin ingin menghapus?',
            text: message || 'Data yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#1a1a2e',
            color: '#ffffff'
        }).then((result) => {
            if (result.isConfirmed && callback) {
                callback();
            }
        });
    };
</script>

<script>
    // SweetAlert2 Toast Functions
    window.showToast = function(title, message, type) {
        if (typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#1a1a2e',
                color: '#ffffff'
            });
            Toast.fire({
                icon: type || 'success',
                title: message || title
            });
        } else {
            console.log('SweetAlert2 not loaded');
        }
    };

    window.confirmDelete = function(title, message, callback) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title || 'Yakin ingin menghapus?',
                text: message || 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#1a1a2e',
                color: '#ffffff'
            }).then((result) => {
                if (result.isConfirmed && callback) {
                    callback();
                }
            });
        } else {
            console.log('SweetAlert2 not loaded');
        }
    };
</script>

@stack('scripts')

    @stack('scripts')
</body>
</html>