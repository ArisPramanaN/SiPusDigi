@extends('layouts.member')
@section('title', 'Rak Buku Saya')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Rak Buku Saya</div>
        <div class="page-sub">Kelola semua peminjaman dan riwayat bacaan kamu.</div>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-primary">
        <i class="ti ti-plus"></i> Pinjam Buku Baru
    </a>
</div>

{{-- Tabs --}}
<div class="tabs">
    <a href="{{ route('rak-buku.index', ['tab' => 'aktif']) }}"
       class="tab-btn {{ $tab === 'aktif' ? 'active' : '' }}">
        Aktif
        @if($aktif->count())
            <span style="margin-left:6px;background:var(--brand);color:#fff;font-size:9px;font-weight:700;padding:1px 6px;border-radius:8px;">{{ $aktif->count() }}</span>
        @endif
    </a>
    <a href="{{ route('rak-buku.index', ['tab' => 'riwayat']) }}"
       class="tab-btn {{ $tab === 'riwayat' ? 'active' : '' }}">
        Riwayat
    </a>
</div>

{{-- TAB: AKTIF --}}
@if($tab === 'aktif')
    @if($aktif->count())
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($aktif as $p)
            <div class="loan-card">
                <div class="loan-cover cover-{{ ($loop->index % 8) + 1 }}">
                    @if($p->book->cover)
                        <img src="{{ asset('storage/'.$p->book->cover) }}" alt="{{ $p->book->judul }}">
                    @else
                        <i class="ti ti-book"></i>
                    @endif
                </div>
                <div class="loan-info">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:4px;">
                        <div>
                            <div class="loan-title">{{ $p->book->judul }}</div>
                            <div class="loan-author">{{ $p->book->pengarang }}</div>
                        </div>
                        <span class="status-badge status-{{ $p->status }}">
                            <i class="ti ti-{{ $p->status === 'dipinjam' ? 'book-2' : 'clock-exclamation' }}" style="font-size:9px;"></i>
                            {{ $p->status === 'dipinjam' ? 'Dipinjam' : 'Terlambat' }}
                        </span>
                    </div>

                    <div class="loan-meta">
                        <div class="loan-meta-item">
                            <span class="loan-meta-label">Tanggal Pinjam</span>
                            <span class="loan-meta-value">{{ $p->tanggal_pinjam->format('d M Y') }}</span>
                        </div>
                        <div class="loan-meta-item">
                            <span class="loan-meta-label">Batas Kembali</span>
                            <span class="loan-meta-value">{{ $p->tanggal_kembali->format('d M Y') }}</span>
                        </div>
                        <div class="loan-meta-item">
                            <span class="loan-meta-label">Kondisi Waktu</span>
                            @php $sisa = $p->sisaHari(); @endphp
                            <span class="days-chip {{ $sisa < 0 ? 'days-late' : ($sisa <= 3 ? 'days-warning' : 'days-ok') }}">
                                <i class="ti ti-clock" style="font-size:10px;"></i>
                                {{ $sisa < 0 ? abs($sisa).' hari terlambat' : ($sisa == 0 ? 'Hari ini!' : $sisa.' hari lagi') }}
                            </span>
                        </div>
                    </div>

                    <div class="loan-actions">
                        <a href="{{ route('pengembalian.confirm', $p) }}" class="btn btn-secondary btn-sm">
                            <i class="ti ti-arrow-back-up"></i> Kembalikan Buku
                        </a>
                        @if(!$p->book->reviews->where('user_id', auth()->id())->count())
                        <a href="{{ route('reviews.create', $p->book) }}" class="btn btn-sm" style="background:var(--brand-light);color:var(--brand);border:1px solid #f5c6a0;">
                            <i class="ti ti-star"></i> Beri Ulasan
                        </a>
                        @else
                        <span class="btn btn-sm" style="background:var(--success-bg);color:var(--success);border:1px solid #c3e5a0;cursor:default;">
                            <i class="ti ti-star-filled"></i> Sudah Diulas
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon"><i class="ti ti-bookmarks"></i></div>
            <div class="empty-title">Rak buku kosong</div>
            <div class="empty-sub">Kamu belum meminjam buku saat ini. Jelajahi koleksi kami dan temukan buku favoritmu!</div>
            <a href="{{ route('books.index') }}" class="btn btn-primary">
                <i class="ti ti-books"></i> Jelajahi Koleksi
            </a>
        </div>
    @endif
@endif

{{-- TAB: RIWAYAT --}}
@if($tab === 'riwayat')
    @if($riwayat->count())
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($riwayat as $p)
            <div class="loan-card" style="opacity:.85;">
                <div class="loan-cover cover-{{ ($loop->index % 8) + 1 }}">
                    @if($p->book->cover)
                        <img src="{{ asset('storage/'.$p->book->cover) }}" alt="{{ $p->book->judul }}">
                    @else
                        <i class="ti ti-book"></i>
                    @endif
                </div>
                <div class="loan-info">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:4px;">
                        <div>
                            <div class="loan-title">{{ $p->book->judul }}</div>
                            <div class="loan-author">{{ $p->book->pengarang }}</div>
                        </div>
                        <span class="status-badge status-dikembalikan">
                            <i class="ti ti-check" style="font-size:9px;"></i>
                            Dikembalikan
                        </span>
                    </div>

                    <div class="loan-meta">
                        <div class="loan-meta-item">
                            <span class="loan-meta-label">Dipinjam</span>
                            <span class="loan-meta-value">{{ $p->tanggal_pinjam->format('d M Y') }}</span>
                        </div>
                        <div class="loan-meta-item">
                            <span class="loan-meta-label">Dikembalikan</span>
                            <span class="loan-meta-value">{{ $p->tanggal_dikembalikan?->format('d M Y') ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="loan-actions">
                        @php $alreadyReviewed = $p->book->reviews->where('user_id', auth()->id())->count(); @endphp
                        @if(!$alreadyReviewed)
                        <a href="{{ route('reviews.create', $p->book) }}" class="btn btn-sm" style="background:var(--brand-light);color:var(--brand);border:1px solid #f5c6a0;">
                            <i class="ti ti-star"></i> Beri Ulasan
                        </a>
                        @else
                        <span class="btn btn-sm" style="background:var(--success-bg);color:var(--success);border:1px solid #c3e5a0;cursor:default;">
                            <i class="ti ti-star-filled"></i> Sudah Diulas
                        </span>
                        @endif
                        <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">
                            <i class="ti ti-refresh"></i> Pinjam Lagi
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div style="margin-top:20px;">
            {{ $riwayat->appends(['tab' => 'riwayat'])->links('vendor.pagination.simple-member') }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon"><i class="ti ti-history"></i></div>
            <div class="empty-title">Belum ada riwayat</div>
            <div class="empty-sub">Riwayat peminjaman kamu yang sudah dikembalikan akan muncul di sini.</div>
        </div>
    @endif
@endif

@endsection
