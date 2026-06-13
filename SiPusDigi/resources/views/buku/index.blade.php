@extends('layouts.member')
@section('title', 'Daftar Buku')

@section('content')
<div class="main-wrap">

    {{-- FILTER SIDEBAR --}}
    <aside class="filter-sidebar">
        <form method="GET" action="{{ route('books.index') }}" id="filterForm">

            <div class="filter-label">Cari Buku</div>
            <div class="search-wrap">
                <svg width="14" height="14" ...></svg>
                <input type="text" class="search-input" name="search"
                       value="{{ request('search') }}"
                       placeholder="Judul, penulis, atau ISBN..."
                       onchange="this.form.submit()">
            </div>

            <div class="filter-label">Kategori</div>
            <div class="cat-chips">
                @foreach(['semua','fiksi','teknologi','sains','sejarah'] as $cat)
                <button type="submit" name="kategori" value="{{ $cat }}"
                        class="cat-chip {{ request('kategori','semua') == $cat ? 'active' : '' }}">
                    {{ ucfirst($cat) }}
                </button>
                @endforeach
            </div>

            <div class="toggle-row">
                <span class="toggle-label">Tersedia saja</span>
                <label class="toggle-switch">
                    <input type="checkbox" name="tersedia" value="1"
                           {{ request('tersedia') ? 'checked' : '' }}
                           onchange="this.form.submit()">
                    <div class="toggle-track"></div>
                    <div class="toggle-thumb"></div>
                </label>
            </div>

            <div class="filter-label">Rating Minimum</div>
            <div class="rating-options">
                @foreach([['4.5','4.5 Keatas'],['4.0','4.0 Keatas'],['0','Semua Rating']] as [$val,$label])
                <button type="submit" name="rating" value="{{ $val }}"
                        class="rating-opt {{ request('rating','0') == $val ? 'selected' : '' }}">
                    <div class="radio-circle"></div>{{ $label }}
                </button>
                @endforeach
            </div>

        </form>
    </aside>

    {{-- BOOKS AREA --}}
    <div class="books-area">
        <div class="page-heading">
            <h1 class="page-title">Koleksi Buku SIPusDiGi</h1>
            <p class="page-desc">Telusuri ribuan judul buku dari berbagai genre...</p>
        </div>

        <div class="book-grid">
            @forelse($books as $book)
            <div class="book-card">
                <div class="card-cover">
                    @if($book->cover)
                        <img src="{{ asset('storage/'.$book->cover) }}"
                             style="width:100%;height:100%;object-fit:cover;">
                    @else
                        {{-- Placeholder warna seperti di HTML asli --}}
                        <div style="width:100%;height:100%;background:linear-gradient(145deg,#1a3a5c,#0a1f33);display:flex;align-items:center;justify-content:center;">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </div>
                    @endif
                    @if($book->stok <= 0)
                        <span class="hot-badge" style="background:#ef4444;">HABIS</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="card-rating">
                        <svg class="star-icon" width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <span class="rating-num">{{ $book->rating_rata > 0 ? $book->rating_rata : 'Baru' }}</span>
                    </div>
                    <div class="card-title">{{ $book->judul }}</div>
                    <div class="card-author">{{ $book->pengarang }}</div>
                    <div class="card-footer">
                        <span class="cat-tag">{{ strtoupper($book->kategori ?? '-') }}</span>
                        @auth
                            @if($book->isAvailable())
                                <a href="{{ route('peminjaman.confirm', $book) }}" class="btn-pinjam">Pinjam</a>
                            @else
                                <button class="btn-pinjam" disabled style="opacity:0.5;cursor:not-allowed;">Habis</button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-pinjam">Masuk</a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:48px;color:#94a3b8;">
                Tidak ada buku ditemukan.
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="pagination">
            <button class="page-btn page-btn-nav"
                    {{ $books->onFirstPage() ? 'disabled' : '' }}
                    onclick="window.location='{{ $books->previousPageUrl() }}'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            @foreach($books->getUrlRange(1, $books->lastPage()) as $page => $url)
                <button class="page-btn {{ $page == $books->currentPage() ? 'active' : '' }}"
                        onclick="window.location='{{ $url }}'">{{ $page }}</button>
            @endforeach
            <button class="page-btn page-btn-nav"
                    {{ !$books->hasMorePages() ? 'disabled' : '' }}
                    onclick="window.location='{{ $books->nextPageUrl() }}'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </div>

</div>
@endsection