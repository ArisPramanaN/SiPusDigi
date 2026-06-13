@extends('layouts.admin')
@section('title', 'Berhasil Dihapus')

@section('content')
<div class="content-area">
    <div class="success-page">
        <div class="success-page-inner">

            <div class="success-icon-wrap">
                <div class="success-icon">
                    <i class="ti ti-check"></i>
                </div>
            </div>

            <h1 class="success-title">Berhasil!</h1>
            <p class="success-subtitle">
                Buku berhasil dihapus dari daftar katalog perpustakaan digital Anda.
            </p>

            <div class="success-card">
                <div class="success-card-top">
                    <div class="success-item-preview">
                        <div class="success-item-cover">
                            @if(!empty($book['cover']))
                                <img src="{{ asset('storage/' . $book['cover']) }}" alt="{{ $book['judul'] }}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="success-item-cover-placeholder" style="display:none;">
                                    <i class="ti ti-book"></i>
                                </div>
                            @else
                                <div class="success-item-cover-placeholder">
                                    <i class="ti ti-book"></i>
                                </div>
                            @endif
                        </div>
                        <div class="success-item-info">
                            @if(!empty($book['kategori']))
                            <span class="success-item-tag">{{ strtoupper($book['kategori']) }}</span>
                            @endif
                            @if(!empty($book['isbn']))
                            <div class="success-item-meta">ISBN: {{ $book['isbn'] }}</div>
                            @endif
                            <div class="success-item-name">{{ $book['judul'] }}</div>
                            <div class="success-item-sub">Ditulis oleh: {{ $book['pengarang'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="success-card-footer">
                    <span class="success-card-footer-text">
                        Terdaftar di Rak: <strong>{{ $book['kategori'] ?? 'Koleksi Utama' }}</strong>
                    </span>
                    <div class="success-card-footer-icon">
                        <i class="ti ti-bookmark"></i>
                    </div>
                </div>
            </div>

            <div class="success-actions">
                <a href="{{ route('admin.books.index') }}" class="btn-navy">
                    <i class="ti ti-books"></i> Kembali ke Daftar
                </a>
            </div>

        </div>
    </div>
</div>

@include('components.admin-footer')
@endsection
