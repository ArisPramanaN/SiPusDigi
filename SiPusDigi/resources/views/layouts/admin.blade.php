<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SIPusDiGi Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- CSS dashboard & member -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <!-- CSS catalog admin -->
    <link rel="stylesheet" href="{{ asset('css/books.css') }}"> 
    @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
        <svg width="32" height="32" viewBox="0 0 430 430" fill="none">
            <rect x="30" y="20" width="330" height="370" rx="32" fill="none" stroke="#0F2942" stroke-width="36"/>
            <rect x="30" y="340" width="330" height="60" rx="16" fill="none" stroke="#0F2942" stroke-width="36"/>
            <rect x="360" y="60" width="36" height="320" rx="16" fill="#0F2942"/>
            <circle cx="195" cy="195" r="62" fill="#FF6B4A"/>
        </svg>
        <div class="sidebar-logo-text">
            <span class="sidebar-logo-title">SIPusDiGi</span>
            <span class="sidebar-logo-sub">Library Admin</span>
        </div>
    </a>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
            Dashboard
        </a>

        <a href="{{ route('admin.books.index') }}"
           class="nav-item {{ request()->routeIs('admin.books*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
            Catalog
        </a>

        <a href="#" class="nav-item">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 3H1v18h15"/><path d="M16 3l5 5-5 5"/>
                <line x1="8" y1="12" x2="21" y2="12"/>
            </svg>
            Circulation
        </a>

        <a href="{{ route('admin.members.index') }}"
           class="nav-item {{ request()->routeIs('admin.members*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            Members
        </a>

        <a href="#" class="nav-item">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"/>
                <line x1="12" y1="20" x2="12" y2="4"/>
                <line x1="6" y1="20" x2="6" y2="14"/>
            </svg>
            Reports
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="#" class="nav-item">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            Help Center
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item"
                    style="width:100%;background:none;border:none;cursor:pointer;text-align:left;font-family:inherit;">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Log Out
            </button>
        </form>
    </div>
</aside>

{{-- HEADER --}}
<header class="header" id="header">
    <button class="header-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>

    <a href="{{ route('admin.dashboard') }}" class="header-brand" id="headerBrand">
        <svg width="26" height="26" viewBox="0 0 430 430" fill="none">
            <rect x="30" y="20" width="330" height="370" rx="32" fill="none" stroke="#0F2942" stroke-width="36"/>
            <rect x="30" y="340" width="330" height="60" rx="16" fill="none" stroke="#0F2942" stroke-width="36"/>
            <rect x="360" y="60" width="36" height="320" rx="16" fill="#0F2942"/>
            <circle cx="195" cy="195" r="62" fill="#FF6B4A"/>
        </svg>
        <span class="header-brand-title">SIPusDiGi</span>
    </a>

    <div class="header-search">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" placeholder="Cari buku atau anggota...">
    </div>

    <div class="header-actions">
        <button class="header-icon-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
        </button>
        <button class="header-icon-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.07 4.93l-1.41 1.41M4.93 19.07l-1.41-1.41M19.07 19.07l-1.41-1.41M4.93 4.93l-1.41 1.41M21 12h-2M5 12H3M12 21v-2M12 5V3"/>
            </svg>
        </button>
        <div class="header-avatar">
            <div class="avatar-img">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <span class="avatar-name">{{ auth()->user()->name }}</span>
        </div>
    </div>
</header>

{{-- MAIN CONTENT --}}
<div class="main-content" id="mainContent">
    @yield('content')
</div>

@include('components.admin-delete-modal')

{{-- SCRIPT GLOBAL (sidebar toggle) --}}
<script>
let sidebarVisible = true;
let isMobile = window.innerWidth <= 960;

function updateLayout() {
    isMobile = window.innerWidth <= 960;
    const sidebar  = document.getElementById('sidebar');
    const header   = document.getElementById('header');
    const main     = document.getElementById('mainContent');
    const brand    = document.getElementById('headerBrand');
    const overlay  = document.getElementById('sidebarOverlay');

    if (isMobile) {
        header.classList.remove('sidebar-hidden');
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
            header.classList.remove('sidebar-hidden');
            main.classList.remove('sidebar-hidden');
            brand.classList.remove('visible');
        } else {
            sidebar.classList.add('collapsed');
            header.classList.add('sidebar-hidden');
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

/* ===== DELETE CONFIRM MODAL ===== */
let pendingDeleteFormId = null;

function openDeleteModal(config) {
    const modal = document.getElementById('deleteConfirmModal');
    const textEl = document.getElementById('deleteModalText');
    const previewEl = document.getElementById('deletePreviewCard');
    const titleEl = document.getElementById('deleteModalTitle');
    const confirmBtn = document.getElementById('deleteConfirmBtn');

    pendingDeleteFormId = config.formId;

    if (config.type === 'book') {
        titleEl.textContent = 'Hapus Buku?';
        textEl.innerHTML = 'Apakah Anda yakin ingin menghapus buku <strong>' + escapeHtml(config.name) + '</strong> dari katalog perpustakaan?';
        previewEl.innerHTML = buildBookPreview(config);
    } else {
        titleEl.textContent = 'Hapus Anggota?';
        textEl.innerHTML = 'Apakah Anda yakin ingin menghapus anggota <strong>' + escapeHtml(config.name) + '</strong> dari sistem?';
        previewEl.innerHTML = buildMemberPreview(config);
    }

    confirmBtn.onclick = function() {
        const form = document.getElementById(pendingDeleteFormId);
        if (form) {
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<i class="ti ti-loader" style="animation:spin 0.8s linear infinite"></i> Menghapus...';
            form.submit();
        }
    };

    modal.classList.add('visible');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteConfirmModal');
    const confirmBtn = document.getElementById('deleteConfirmBtn');
    modal.classList.remove('visible');
    document.body.style.overflow = '';
    pendingDeleteFormId = null;
    confirmBtn.disabled = false;
    confirmBtn.innerHTML = '<i class="ti ti-trash"></i> Ya, Hapus';
}

function closeDeleteModalOnOverlay(e) {
    if (e.target.id === 'deleteConfirmModal') closeDeleteModal();
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str || '';
    return div.innerHTML;
}

function buildBookPreview(config) {
    const coverHtml = config.cover
        ? '<img src="' + escapeHtml(config.cover) + '" alt="">'
        : '<div class="delete-preview-cover-placeholder"><i class="ti ti-book"></i></div>';

    return '<div class="delete-preview-inner">' +
        '<div class="delete-preview-cover">' + coverHtml + '</div>' +
        '<div class="delete-preview-info">' +
            (config.kategori ? '<span class="delete-preview-tag">' + escapeHtml(config.kategori) + '</span>' : '') +
            (config.isbn ? '<div class="delete-preview-meta">ISBN: ' + escapeHtml(config.isbn) + '</div>' : '') +
            '<div class="delete-preview-name">' + escapeHtml(config.name) + '</div>' +
            '<div class="delete-preview-sub">' + escapeHtml(config.author) + '</div>' +
        '</div>' +
        '<div class="delete-preview-icon"><i class="ti ti-trash-x"></i></div>' +
    '</div>';
}

function buildMemberPreview(config) {
    const initials = (config.name || '??').substring(0, 2).toUpperCase();

    return '<div class="delete-preview-inner">' +
        '<div class="delete-preview-avatar">' + escapeHtml(initials) + '</div>' +
        '<div class="delete-preview-info">' +
            (config.memberId ? '<div class="delete-preview-meta">' + escapeHtml(config.memberId) + '</div>' : '') +
            '<div class="delete-preview-name">' + escapeHtml(config.name) + '</div>' +
            '<div class="delete-preview-sub">' + escapeHtml(config.email) + '</div>' +
        '</div>' +
        '<div class="delete-preview-icon"><i class="ti ti-user-x"></i></div>' +
    '</div>';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteModal();
});

document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-delete-trigger');
    if (!btn) return;

    openDeleteModal({
        formId: btn.dataset.form,
        type: btn.dataset.type,
        name: btn.dataset.name,
        author: btn.dataset.author || '',
        isbn: btn.dataset.isbn || '',
        kategori: btn.dataset.kategori || '',
        cover: btn.dataset.cover || '',
        email: btn.dataset.email || '',
        memberId: btn.dataset.memberId || '',
    });
});
</script>

@stack('scripts')
</body>
</html>