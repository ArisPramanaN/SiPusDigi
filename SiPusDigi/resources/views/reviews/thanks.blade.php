@extends('layouts.member')
@section('title', 'Terima Kasih')

@section('content')

<div style="max-width:500px;margin:40px auto;text-align:center;">

    <div style="width:80px;height:80px;border-radius:50%;background:var(--brand-light);display:flex;align-items:center;justify-content:center;font-size:36px;color:var(--brand);margin:0 auto 20px;">
        <i class="ti ti-heart"></i>
    </div>

    <div class="success-title">Ulasan Berhasil Terkirim!</div>
    <div class="success-sub">
        Terima kasih sudah berbagi pengalaman membacamu!
        Ulasan kamu sangat membantu pembaca lain.
    </div>

    {{-- Review summary --}}
    <div class="success-card">
        <div style="display:flex;gap:14px;align-items:flex-start;margin-bottom:14px;">
            <div class="loan-cover cover-6" style="width:56px;height:76px;border-radius:8px;flex-shrink:0;">
                @if($review->book->cover)
                    <img src="{{ asset('storage/'.$review->book->cover) }}" alt="{{ $review->book->judul }}">
                @else
                    <i class="ti ti-book" style="font-size:20px;"></i>
                @endif
            </div>
            <div style="flex:1;min-width:0;text-align:left;">
                <div style="font-size:14px;font-weight:700;color:var(--text);margin-bottom:4px;">{{ $review->book->judul }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">{{ $review->book->pengarang }}</div>
                <div style="display:flex;gap:3px;margin-bottom:6px;">
                    @for($i=1;$i<=5;$i++)
                    <i class="ti ti-star-filled" style="font-size:15px;color:{{ $i <= $review->rating ? 'var(--star)' : 'var(--border)' }};"></i>
                    @endfor
                    <span style="font-size:12px;color:var(--text-muted);margin-left:4px;">{{ $review->rating }}/5</span>
                </div>
                @if($review->ulasan)
                <div style="font-size:12px;color:var(--text-mid);line-height:1.5;font-style:italic;">"{{ Str::limit($review->ulasan, 120) }}"</div>
                @endif
            </div>
        </div>

        <div style="padding-top:12px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;font-size:11px;color:var(--text-muted);">
            <span><i class="ti ti-user" style="font-size:11px;"></i> {{ $review->is_anonim ? 'Anonim' : auth()->user()->name }}</span>
            <span><i class="ti ti-calendar" style="font-size:11px;"></i> {{ $review->created_at->format('d M Y') }}</span>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:10px;">
        <a href="{{ route('reviews.index') }}" class="btn btn-primary btn-full btn-lg">
            <i class="ti ti-star"></i> Lihat Semua Ulasan
        </a>
        <a href="{{ route('books.index') }}" class="btn btn-secondary btn-full">
            <i class="ti ti-books"></i> Jelajahi Buku Lain
        </a>
    </div>

</div>

@endsection
