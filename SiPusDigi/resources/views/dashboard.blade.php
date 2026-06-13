@extends('layouts.member')
@section('title', 'Dashboard')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Selamat Datang, {{ auth()->user()->name }}! 👋</div>
        <div class="page-sub">Ini ringkasan aktivitas peminjaman dan koleksi kamu.</div>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-primary">
        <i class="ti ti-books"></i> Jelajahi Buku
    </a>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#E6F1FB;color:#185FA5;">
            <i class="ti ti-book-2"></i>
        </div>
        <div class="stat-label">Sedang Dipinjam</div>
        <div class="stat-value">{{ $peminjamanAktif->count() }}</div>
        <div class="stat-sub">buku aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#EAF3DE;color:#3B6D11;">
            <i class="ti ti-check"></i>
        </div>
        <div class="stat-label">Sudah Dikembalikan</div>
        <div class="stat-value">{{ $totalKembali }}</div>
        <div class="stat-sub">dari {{ $totalPinjam }} total pinjam</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#FAECE7;color:#D94F2B;">
            <i class="ti ti-star"></i>
        </div>
        <div class="stat-label">Ulasan Ditulis</div>
        <div class="stat-value">{{ $totalUlasan }}</div>
        <div class="stat-sub">ulasan kamu</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#FCEBEB;color:#A32D2D;">
            <i class="ti ti-clock-exclamation"></i>
        </div>
        <div class="stat-label">Terlambat</div>
        <div class="stat-value">{{ $terlambat }}</div>
        <div class="stat-sub">buku overdue</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:16px;">

    {{-- Peminjaman Aktif --}}
    <div>
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <div class="card-title-dot"></div>
                    Buku Sedang Dipinjam
                </div>
                <a href="{{ route('rak-buku.index') }}" class="btn btn-secondary btn-sm">
                    Lihat Semua <i class="ti ti-arrow-right"></i>
                </a>
            </div>
            <div class="card-body" style="padding:16px;">
                @forelse($peminjamanAktif as $p)
                <div class="loan-card" style="margin-bottom:12px;">
                    <div class="loan-cover cover-{{ ($loop->index % 8) + 1 }}">
                        @if($p->book->cover)
                            <img src="{{ asset('storage/'.$p->book->cover) }}" alt="{{ $p->book->judul }}">
                        @else
                            <i class="ti ti-book"></i>
                        @endif
                    </div>
                    <div class="loan-info">
                        <div class="loan-title">{{ $p->book->judul }}</div>
                        <div class="loan-author">{{ $p->book->pengarang }}</div>
                        <div class="loan-meta">
                            <div class="loan-meta-item">
                                <span class="loan-meta-label">Dipinjam</span>
                                <span class="loan-meta-value">{{ $p->tanggal_pinjam->format('d M Y') }}</span>
                            </div>
                            <div class="loan-meta-item">
                                <span class="loan-meta-label">Batas Kembali</span>
                                <span class="loan-meta-value">{{ $p->tanggal_kembali->format('d M Y') }}</span>
                            </div>
                            <div class="loan-meta-item">
                                <span class="loan-meta-label">Sisa</span>
                                @php $sisa = $p->sisaHari(); @endphp
                                <span class="days-chip {{ $sisa < 0 ? 'days-late' : ($sisa <= 3 ? 'days-warning' : 'days-ok') }}">
                                    {{ $sisa < 0 ? abs($sisa).' hari terlambat' : ($sisa == 0 ? 'Hari ini!' : $sisa.' hari lagi') }}
                                </span>
                            </div>
                        </div>
                        <div class="loan-actions">
                            <a href="{{ route('pengembalian.confirm', $p) }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-back-up"></i> Kembalikan
                            </a>
                            @if(!$p->book->reviews->where('user_id', auth()->id())->count())
                            <a href="{{ route('reviews.create', $p->book) }}" class="btn btn-sm" style="background:var(--brand-light);color:var(--brand);border:1px solid #f5c6a0;">
                                <i class="ti ti-star"></i> Beri Ulasan
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state" style="padding:40px 20px;">
                    <div class="empty-icon"><i class="ti ti-books"></i></div>
                    <div class="empty-title">Belum ada buku dipinjam</div>
                    <div class="empty-sub">Jelajahi koleksi kami dan pinjam buku favoritmu sekarang!</div>
                    <a href="{{ route('books.index') }}" class="btn btn-primary">
                        <i class="ti ti-books"></i> Jelajahi Koleksi
                    </a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Right column --}}
    <div style="display:flex;flex-direction:column;gap:14px;">

        {{-- Quick Links --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title"><div class="card-title-dot"></div> Aksi Cepat</div>
            </div>
            <div class="card-body" style="padding:12px;display:flex;flex-direction:column;gap:7px;">
                <a href="{{ route('books.index') }}" class="btn btn-secondary" style="justify-content:flex-start;gap:10px;font-size:13px;">
                    <i class="ti ti-search" style="color:var(--brand);"></i> Cari Buku Baru
                </a>
                <a href="{{ route('rak-buku.index') }}" class="btn btn-secondary" style="justify-content:flex-start;gap:10px;font-size:13px;">
                    <i class="ti ti-bookmarks" style="color:var(--brand);"></i> Rak Buku Saya
                </a>
                <a href="{{ route('reviews.index') }}" class="btn btn-secondary" style="justify-content:flex-start;gap:10px;font-size:13px;">
                    <i class="ti ti-star" style="color:var(--brand);"></i> Rating &amp; Ulasan
                </a>
                <a href="{{ route('profile.edit') }}" class="btn btn-secondary" style="justify-content:flex-start;gap:10px;font-size:13px;">
                    <i class="ti ti-user" style="color:var(--brand);"></i> Edit Profil
                </a>
            </div>
        </div>

        {{-- Buku Terpopuler --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title"><div class="card-title-dot"></div> Buku Populer</div>
            </div>
            <div style="padding:12px 16px;display:flex;flex-direction:column;gap:10px;">
                @forelse($bukuPopuler as $b)
                <div style="display:flex;gap:10px;align-items:center;">
                    <span style="width:20px;font-size:12px;font-weight:700;color:var(--text-muted);flex-shrink:0;">{{ $loop->iteration }}</span>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:12px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $b->judul }}</div>
                        <div style="font-size:10px;color:var(--text-muted);">{{ $b->pengarang }}</div>
                    </div>
                    <span style="font-size:10px;color:var(--text-muted);">{{ $b->peminjaman_count }}x</span>
                </div>
                @empty
                <div style="font-size:13px;color:var(--text-muted);text-align:center;padding:16px 0;">Belum ada data</div>
                @endforelse
            </div>
        </div>

        {{-- Membership Info --}}
        <div style="background:var(--navy);border-radius:14px;padding:18px;position:relative;overflow:hidden;">
            <div style="font-size:10px;font-weight:600;letter-spacing:.5px;color:rgba(255,255,255,.5);margin-bottom:4px;text-transform:uppercase;">Keanggotaan</div>
            <div style="font-size:18px;font-weight:700;color:#fff;line-height:1.2;">{{ auth()->user()->membership_type ?? 'Regular' }}</div>
            <div style="font-size:11px;color:rgba(255,255,255,.4);margin-top:4px;">ID: {{ auth()->user()->member_id ?? '-' }}</div>
            <div style="display:flex;align-items:center;gap:6px;margin-top:10px;">
                <span style="width:6px;height:6px;border-radius:50%;background:#4ade80;flex-shrink:0;"></span>
                <span style="font-size:11px;color:rgba(255,255,255,.5);">Status: {{ ucfirst(auth()->user()->status ?? 'Active') }}</span>
            </div>
            <i class="ti ti-id-badge-2" style="position:absolute;right:14px;top:14px;font-size:24px;color:rgba(255,255,255,.1);"></i>
        </div>

    </div>

</div>

@endsection
