<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SIPusDiGi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/member.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dafbuk.css') }}">
    @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="member-layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:32px;height:32px;border-radius:8px;" onerror="this.style.display='none'">
            <div>
                <span class="logo-name">SIPusDiGi</span>
                <span class="logo-branch">Member Portal</span>
            </div>
        </div>

        {{-- Profile block --}}
        <div class="sidebar-profile">
            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="profile-name">{{ auth()->user()->name }}</div>
            <div class="profile-id">{{ auth()->user()->member_id ?? 'Anggota' }}</div>
            <span class="profile-badge badge-{{ auth()->user()->membership_type === 'Premium' ? 'premium' : 'regular' }}">
                {{ auth()->user()->membership_type ?? 'Regular' }}
            </span>

            <div class="profile-stats">
                @php
                    $statsPinjam = \App\Models\Peminjaman::where('user_id', auth()->id())->where('status','dipinjam')->count();
                    $statsTotal  = \App\Models\Peminjaman::where('user_id', auth()->id())->count();
                    $statsUlasan = \App\Models\Review::where('user_id', auth()->id())->count();
                @endphp
                <div class="pstat">
                    <div class="pstat-num">{{ $statsPinjam }}</div>
                    <div class="pstat-label">Dipinjam</div>
                </div>
                <div class="pstat">
                    <div class="pstat-num">{{ $statsTotal }}</div>
                    <div class="pstat-label">Total</div>
                </div>
                <div class="pstat">
                    <div class="pstat-num">{{ $statsUlasan }}</div>
                    <div class="pstat-label">Ulasan</div>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav">
            <span class="nav-section-label">Menu Utama</span>

            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="ti ti-layout-dashboard"></i> Dashboard
            </a>

            <a href="{{ route('books.index') }}"
               class="nav-item {{ request()->routeIs('books.*') ? 'active' : '' }}">
                <i class="ti ti-books"></i> Daftar Buku
            </a>

            <a href="{{ route('rak-buku.index') }}"
               class="nav-item {{ request()->routeIs('rak-buku.*') ? 'active' : '' }}">
                <i class="ti ti-bookmarks"></i> Rak Buku Saya
                @if($statsPinjam > 0)
                    <span style="margin-left:auto;background:var(--brand);color:#fff;font-size:9px;font-weight:700;padding:1px 7px;border-radius:10px;">{{ $statsPinjam }}</span>
                @endif
            </a>

            <a href="{{ route('reviews.index') }}"
               class="nav-item {{ request()->routeIs('reviews.*') ? 'active' : '' }}">
                <i class="ti ti-star"></i> Rating &amp; Ulasan
            </a>

            <span class="nav-section-label" style="margin-top:8px;">Akun</span>

            <a href="{{ route('profile.edit') }}"
               class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="ti ti-user-circle"></i> Profil Saya
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item" style="color:rgba(255,255,255,.5);">
                    <i class="ti ti-logout"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN AREA --}}
    <div class="main-area" id="mainArea">

        {{-- Top Header --}}
        <header class="top-header">
            <div class="header-left">
                <button class="header-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <i class="ti ti-menu-2"></i>
                </button>
                <a href="{{ route('dashboard') }}" class="header-brand" id="headerBrand">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:26px;height:26px;border-radius:6px;" onerror="this.style.display='none'">
                    <span class="header-brand-title">SIPusDiGi</span>
                </a>
            </div>
            <div class="search-box">
                <i class="ti ti-search"></i>
                <form action="{{ route('books.index') }}" method="GET" style="flex:1;display:flex;">
                    <input type="text" name="search" placeholder="Cari buku, pengarang..." value="{{ request('search') }}">
                </form>
            </div>
            <div class="header-right">
                <div class="icon-btn"><i class="ti ti-bell"></i></div>
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <span class="user-name">{{ auth()->user()->name }}</span>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="page-content">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="ti ti-circle-check" style="font-size:16px;flex-shrink:0;"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">
                    <i class="ti ti-alert-circle" style="font-size:16px;flex-shrink:0;"></i>
                    {{ session('error') }}
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info">
                    <i class="ti ti-info-circle" style="font-size:16px;flex-shrink:0;"></i>
                    {{ session('info') }}
                </div>
            @endif

            @yield('content')
        </main>

    </div>

</div>

<script>
let sidebarVisible = true;
let isMobile = window.innerWidth <= 960;

function updateLayout() {
    isMobile = window.innerWidth <= 960;
    const sidebar = document.getElementById('sidebar');
    const main    = document.getElementById('mainArea');
    const brand   = document.getElementById('headerBrand');
    const overlay = document.getElementById('sidebarOverlay');

    if (isMobile) {
        main.classList.remove('sidebar-hidden');
        brand.classList.add('visible');
        if (sidebarVisible) {
            sidebar.classList.add('mobile-open');
            overlay.classList.add('visible');
        } else {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('visible');
        }
    } else {
        overlay.classList.remove('visible');
        if (sidebarVisible) {
            sidebar.classList.remove('collapsed');
            main.classList.remove('sidebar-hidden');
            brand.classList.remove('visible');
        } else {
            sidebar.classList.add('collapsed');
            main.classList.add('sidebar-hidden');
            brand.classList.add('visible');
        }
    }
}

function toggleSidebar() {
    sidebarVisible = !sidebarVisible;
    updateLayout();
}

window.addEventListener('resize', updateLayout);
updateLayout();
</script>

@stack('scripts')
</body>
</html>
