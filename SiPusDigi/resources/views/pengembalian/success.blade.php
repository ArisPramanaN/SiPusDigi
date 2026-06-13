@extends('layouts.member')
@section('title', 'Pengembalian Berhasil')

@section('content')

<div style="max-width:500px;margin:40px auto;text-align:center;">

    <div style="width:80px;height:80px;border-radius:50%;background:var(--success-bg);display:flex;align-items:center;justify-content:center;font-size:36px;color:var(--success);margin:0 auto 20px;">
        <i class="ti ti-check"></i>
    </div>

    <div class="success-title">Pengembalian Berhasil!</div>
    <div class="success-sub">
        @if($peminjaman->kondisi_buku === 'hilang')
            Buku telah dilaporkan hilang. Terima kasih telah melaporkan kondisi buku.
        @elseif($peminjaman->kondisi_buku === 'rusak')
            Buku telah dikembalikan dengan status rusak. Terima kasih atas laporannya.
        @else
            Terima kasih telah mengembalikan buku.
            Kamu bisa meminjam buku lain sekarang!
        @endif
    </div>

    {{-- Book summary --}}
    <div class="success-card">
        <div class="success-book-row">
            <div class="success-cover cover-3">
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
                        <span style="color:var(--text-muted);">Dipinjam</span>
                        <span style="font-weight:600;">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:12px;">
                        <span style="color:var(--text-muted);">Dikembalikan</span>
                        <span style="font-weight:600;color:var(--success);">{{ $peminjaman->tanggal_dikembalikan->format('d M Y') }}</span>
                    </div>
                    @if($peminjaman->kondisi_buku)
                    <div style="display:flex;justify-content:space-between;font-size:12px;">
                        <span style="color:var(--text-muted);">Kondisi Buku</span>
                        <span style="font-weight:600;
                            @if($peminjaman->kondisi_buku === 'baik') color:var(--success);
                            @elseif($peminjaman->kondisi_buku === 'rusak') color:#f59e0b;
                            @else color:var(--danger);
                            @endif">
                            {{ ucfirst($peminjaman->kondisi_buku) }}
                        </span>
                    </div>
                    @endif
                    @if($peminjaman->denda > 0)
                    <div style="display:flex;justify-content:space-between;font-size:12px;">
                        <span style="color:var(--text-muted);">Denda</span>
                        <span style="font-weight:700;color:#dc2626;">Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Denda info block --}}
        @if($peminjaman->denda > 0)
        <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);display:flex;align-items:center;gap:8px;font-size:12px;color:#dc2626;">
            <i class="ti ti-alert-circle"></i>
            Denda keterlambatan sebesar <strong>Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</strong> telah dicatat.
        </div>
        @endif

        {{-- Offer to review --}}
        @php $alreadyReviewed = $peminjaman->book->reviews->where('user_id', auth()->id())->count(); @endphp
        @if(!$alreadyReviewed && $peminjaman->kondisi_buku !== 'hilang')
        <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);">
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px;">
                <i class="ti ti-heart" style="color:var(--brand);"></i>
                Bagaimana bukunya? Bagikan ulasanmu untuk membantu pembaca lain!
            </div>
            <a href="{{ route('reviews.create', $peminjaman->book) }}" class="btn btn-sm btn-full" style="background:var(--brand-light);color:var(--brand);border:1px solid #f5c6a0;">
                <i class="ti ti-star"></i> Tulis Ulasan Sekarang
            </a>
        </div>
        @endif
    </div>

    <div style="display:flex;flex-direction:column;gap:10px;">
        <a href="{{ route('books.index') }}" class="btn btn-primary btn-full btn-lg">
            <i class="ti ti-books"></i> Pinjam Buku Lain
        </a>
        <a href="{{ route('rak-buku.index', ['tab' => 'riwayat']) }}" class="btn btn-secondary btn-full">
            <i class="ti ti-history"></i> Lihat Riwayat
        </a>
    </div>

</div>

@endsection
