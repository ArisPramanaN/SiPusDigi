@extends('layouts.member')
@section('title', 'Peminjaman Berhasil')

@section('content')

<div style="max-width:500px;margin:40px auto;text-align:center;">

    <div class="success-icon" style="width:80px;height:80px;border-radius:50%;background:#EAF3DE;display:flex;align-items:center;justify-content:center;font-size:36px;color:#3B6D11;margin:0 auto 20px;">
        <i class="ti ti-check"></i>
    </div>

    <div class="success-title">Peminjaman Berhasil! 🎉</div>
    <div class="success-sub">
        Buku telah berhasil dipinjam dan ditambahkan ke rak buku kamu.
        Selamat membaca, {{ auth()->user()->name }}!
    </div>

    {{-- Book Card --}}
    <div class="success-card">
        <div class="success-book-row">
            <div class="success-cover cover-2">
                @if($peminjaman->book->cover)
                    <img src="{{ asset('storage/'.$peminjaman->book->cover) }}" alt="{{ $peminjaman->book->judul }}">
                @else
                    <i class="ti ti-book"></i>
                @endif
            </div>
            <div style="flex:1;min-width:0;text-align:left;">
                <div style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:3px;">{{ $peminjaman->book->judul }}</div>
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:12px;">{{ $peminjaman->book->pengarang }}</div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <div style="display:flex;justify-content:space-between;font-size:12px;">
                        <span style="color:var(--text-muted);">Tanggal Pinjam</span>
                        <span style="font-weight:600;">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:12px;">
                        <span style="color:var(--text-muted);">Batas Kembali</span>
                        <span style="font-weight:600;color:var(--brand);">{{ $peminjaman->tanggal_kembali->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);display:flex;align-items:center;gap:8px;font-size:12px;color:var(--info);">
            <i class="ti ti-info-circle"></i>
            Ingat untuk mengembalikan buku sebelum <strong>{{ $peminjaman->tanggal_kembali->format('d M Y') }}</strong>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:10px;">
        <a href="{{ route('rak-buku.index') }}" class="btn btn-primary btn-full btn-lg">
            <i class="ti ti-bookmarks"></i> Lihat Rak Buku Saya
        </a>
        <a href="{{ route('books.index') }}" class="btn btn-secondary btn-full">
            <i class="ti ti-books"></i> Pinjam Buku Lain
        </a>
    </div>

</div>

@endsection
