@extends('layouts.admin')
@section('title', 'Berhasil')

@section('content')
<div class="content-area">
<div style="display:flex; align-items:center; justify-content:center; min-height:60vh;">
    <div style="text-align:center; max-width:560px; width:100%;">

        <div style="width:80px; height:80px; background:#FF5722; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 24px;">
            <i class="ti ti-check" style="font-size:36px; color:#fff;"></i>
        </div>

        <h1 style="font-size:2rem; font-weight:800; color:var(--text); margin-bottom:8px;">Berhasil!</h1>
        <p style="color:var(--text-muted); font-size:0.95rem; margin-bottom:28px;">
            @if(($action ?? '') === 'Buku Ditambahkan')
                Buku berhasil ditambahkan ke dalam katalog perpustakaan digital Anda.
            @else
                Data buku berhasil diperbarui dalam katalog perpustakaan digital Anda.
            @endif
        </p>

        <div style="background:#fff; border:1px solid #E5E7EB; border-radius:16px; overflow:hidden; text-align:left; margin-bottom:28px; box-shadow: 0 2px 12px rgba(0,0,0,0.06);">

            <div style="background:#fff; padding:12px;">
                <div style="background:#EEF2FF; border-radius:12px; padding:16px 20px; display:flex; align-items:center; gap:16px;">
                    <div style="width:64px; height:86px; border-radius:6px; overflow:hidden; flex-shrink:0; background:linear-gradient(135deg,#1a3a5c,#0F2942); box-shadow:0 2px 8px rgba(0,0,0,0.15);">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}"
                                 style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,0.4);">
                                <i class="ti ti-book" style="font-size:24px;"></i>
                            </div>
                        @endif
                    </div>
                    <div style="flex:1; min-width:0;">
                        @if($book->kategori)
                        <span style="display:inline-block; background:#FEF3F2; color:#D44A2A; font-size:10px; font-weight:700; padding:3px 10px; border-radius:20px; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:6px;">
                            {{ $book->kategori }}
                        </span>
                        @endif
                        @if($book->isbn)
                        <div style="font-size:11px; color:#9CA3AF; margin-bottom:4px;">ISBN: {{ $book->isbn }}</div>
                        @endif
                        <div style="font-weight:700; color:#0D1B2A; font-size:16px; line-height:1.3; margin-bottom:4px;">{{ $book->judul }}</div>
                        <div style="font-size:13px; color:#6B7280;">Ditulis oleh: {{ $book->pengarang }}</div>
                    </div>
                    <div style="text-align:right; flex-shrink:0;">
                        <div style="font-size:10px; color:#9CA3AF; font-weight:600; letter-spacing:0.5px; margin-bottom:6px;">STATUS AKSI</div>
                        <span style="background:#FEF3F2; color:#D44A2A; font-size:12px; font-weight:600; padding:5px 12px; border-radius:20px; display:inline-flex; align-items:center; gap:5px;">
                            <i class="ti ti-refresh" style="font-size:11px;"></i>
                            {{ $action ?? 'Data Diperbarui' }}
                        </span>
                    </div>
                </div>
            </div>

            <div style="background:#fff; padding:16px 24px; display:flex; flex-direction:column; gap:12px;">
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:13px;">
                    <span style="color:#9CA3AF; font-weight:500;">Stok Tersedia</span>
                    <span style="color:#0D1B2A; font-weight:600;">{{ $book->stok }} eksemplar</span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:13px;">
                    <span style="color:#9CA3AF; font-weight:500;">Waktu Eksekusi</span>
                    <span style="color:#0D1B2A; font-weight:600;">{{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:13px;">
                    <span style="color:#9CA3AF; font-weight:500;">Admin Pelaksana</span>
                    <span style="color:#0D1B2A; font-weight:600;">{{ auth()->user()->name }}</span>
                </div>
            </div>

        </div>

        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <a href="{{ route('admin.books.index') }}" class="btn-navy">
                <i class="ti ti-books"></i> Kembali ke Katalog
            </a>
            @if(($action ?? '') === 'Buku Ditambahkan')
            <a href="{{ route('admin.books.create') }}" class="btn-outline-brand">
                <i class="ti ti-plus"></i> Tambah Buku Lagi
            </a>
            @else
            <a href="{{ route('admin.books.edit', $book) }}" class="btn-outline-brand">
                <i class="ti ti-edit"></i> Kelola Buku
            </a>
            @endif
        </div>

    </div>
</div>
</div>
@endsection
