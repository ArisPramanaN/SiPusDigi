@extends('layouts.member')
@section('title', 'Rating & Ulasan')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Rating &amp; Ulasan Buku</div>
        <div class="page-sub">Tulis ulasanmu dan bantu pembaca lain menemukan buku terbaik.</div>
    </div>
</div>

{{-- My Reviews summary --}}
@if($myReviews->count())
<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <div class="card-title"><div class="card-title-dot"></div> Riwayat Ulasan Kamu</div>
        <span style="font-size:12px;color:var(--text-muted);">{{ $myReviews->count() }} ulasan</span>
    </div>
    <div style="padding:16px;display:flex;flex-direction:column;gap:0;">
        @foreach($myReviews as $rev)
        <div style="display:flex;gap:14px;align-items:flex-start;padding:12px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border);' : '' }}">
            <div class="loan-cover cover-{{ ($loop->index % 8) + 1 }}" style="width:52px;height:72px;border-radius:8px;flex-shrink:0;">
                @if($rev->book->cover)
                    <img src="{{ asset('storage/'.$rev->book->cover) }}" alt="{{ $rev->book->judul }}">
                @else
                    <i class="ti ti-book" style="font-size:18px;"></i>
                @endif
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:700;color:var(--text);margin-bottom:4px;">{{ $rev->book->judul }}</div>
                <div style="display:flex;gap:2px;margin-bottom:6px;">
                    @for($i=1;$i<=5;$i++)
                    <i class="ti ti-star-filled" style="font-size:13px;color:{{ $i <= $rev->rating ? 'var(--star)' : 'var(--border)' }};"></i>
                    @endfor
                </div>
                @if($rev->ulasan)
                <div style="font-size:12px;color:var(--text-mid);line-height:1.5;margin-bottom:8px;font-style:italic;">"{{ Str::limit($rev->ulasan, 100) }}"</div>
                @endif
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <a href="{{ route('reviews.edit', $rev) }}" class="btn btn-sm btn-secondary">
                        <i class="ti ti-edit"></i> Edit
                    </a>
                    <form method="POST" action="{{ route('reviews.destroy', $rev) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="ti ti-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            <div style="font-size:10px;color:var(--text-muted);white-space:nowrap;flex-shrink:0;">
                {{ $rev->created_at->format('d M Y') }}
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- All Books --}}
<div class="card">
    <div class="card-header">
        <div class="card-title"><div class="card-title-dot"></div> Semua Koleksi</div>
        <span style="font-size:12px;color:var(--text-muted);">Pilih buku untuk diulas</span>
    </div>
    <div style="padding:4px 16px 16px;">
        @forelse($books as $book)
        @php $myReview = $book->reviews->first(); @endphp
        <div style="display:flex;gap:14px;align-items:flex-start;padding:12px 0;border-bottom:1px solid var(--border);">
            <div class="loan-cover cover-{{ ($loop->index % 8) + 1 }}" style="width:52px;height:72px;border-radius:8px;flex-shrink:0;">
                @if($book->cover)
                    <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->judul }}">
                @else
                    <i class="ti ti-book" style="font-size:18px;"></i>
                @endif
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:14px;font-weight:700;color:var(--text);margin-bottom:2px;">{{ $book->judul }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px;">{{ $book->pengarang }}</div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <div style="display:flex;gap:2px;align-items:center;">
                        @for($i=1;$i<=5;$i++)
                        <i class="ti ti-star-filled" style="font-size:12px;color:{{ $i <= round($book->rating_rata) ? 'var(--star)' : 'var(--border)' }};"></i>
                        @endfor
                        <span style="font-size:11px;color:var(--text-muted);margin-left:4px;">
                            {{ $book->rating_rata > 0 ? $book->rating_rata : 'Belum ada' }}
                            ({{ $book->reviews_count }})
                        </span>
                    </div>
                    @if($book->kategori)
                    <span class="book-kategori" style="margin-bottom:0;">{{ $book->kategori }}</span>
                    @endif
                </div>
            </div>
            <div style="flex-shrink:0;">
                @if($myReview)
                    <a href="{{ route('reviews.edit', $myReview) }}" class="btn btn-sm btn-secondary">
                        <i class="ti ti-edit"></i> Edit Ulasan
                    </a>
                @else
                    <a href="{{ route('reviews.create', $book) }}" class="btn btn-sm btn-primary">
                        <i class="ti ti-star"></i> Ulas
                    </a>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-icon"><i class="ti ti-books"></i></div>
            <div class="empty-title">Belum ada koleksi buku</div>
            <div class="empty-sub">Koleksi buku akan muncul di sini.</div>
        </div>
        @endforelse
    </div>
</div>

@endsection
