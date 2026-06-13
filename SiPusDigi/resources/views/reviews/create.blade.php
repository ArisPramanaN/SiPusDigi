@extends('layouts.member')
@section('title', 'Tulis Ulasan')

@section('content')

<div style="max-width:640px;margin:0 auto;">

    <div class="page-header" style="margin-bottom:16px;">
        <div>
            <div class="page-title">Bagian Pengalaman Membaca Anda</div>
            <div class="page-sub">Ulasan untuk: <strong>{{ $book->judul }}</strong></div>
        </div>
    </div>

    <div class="confirm-card">
        <div class="confirm-header">
            <i class="ti ti-star" style="font-size:20px;color:var(--star);"></i>
            <div>
                <div class="confirm-header-title">Tulis Ulasan &amp; Rating</div>
                <div class="confirm-header-sub">Dibaca oleh {{ $book->reviews()->count() }} pembaca sebelumnya</div>
            </div>
        </div>

        <div class="confirm-body">

            {{-- Book Preview --}}
            <div class="confirm-book-row">
                <div class="confirm-cover cover-4">
                    @if($book->cover)
                        <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->judul }}">
                    @else
                        <i class="ti ti-book"></i>
                    @endif
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:16px;font-weight:700;color:var(--text);margin-bottom:4px;">{{ $book->judul }}</div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px;">{{ $book->pengarang }}</div>
                    @if($book->kategori)
                    <span class="book-kategori">{{ $book->kategori }}</span>
                    @endif
                    @if($book->rating_rata > 0)
                    <div class="book-rating" style="margin-top:6px;">
                        <i class="ti ti-star-filled"></i> {{ $book->rating_rata }}
                        <span style="color:var(--text-muted);font-weight:400;">({{ $book->reviews()->count() }} ulasan)</span>
                    </div>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('reviews.store') }}">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                {{-- Star Rating --}}
                <div class="form-group">
                    <label class="form-label">Rating Kamu *</label>
                    <div class="stars-row" id="star-input">
                        @for($i=1;$i<=5;$i++)
                        <button type="button" class="star-btn" data-val="{{ $i }}" onclick="setRating({{ $i }})">☆</button>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="rating-val" value="{{ old('rating') }}">
                    @error('rating')
                    <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Ulasan --}}
                <div class="form-group">
                    <label class="form-label" for="ulasan">Ulasan (Opsional)</label>
                    <textarea class="form-textarea" id="ulasan" name="ulasan" rows="5"
                        placeholder="Ceritakan pengalamanmu membaca buku ini... Apa yang kamu suka? Apa kekurangannya?">{{ old('ulasan') }}</textarea>
                    @error('ulasan')
                    <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Anonim --}}
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_anonim" value="1" {{ old('is_anonim') ? 'checked' : '' }}>
                        Kirim sebagai Anonim (nama kamu tidak ditampilkan)
                    </label>
                </div>

                <div class="confirm-actions">
                    <button type="submit" class="btn btn-primary btn-lg" style="flex:1;justify-content:center;" id="submit-btn" disabled>
                        <i class="ti ti-send"></i> Kirim Ulasan
                    </button>
                    <a href="{{ route('reviews.index') }}" class="btn btn-secondary btn-lg">Batal</a>
                </div>
            </form>

        </div>
    </div>

</div>

@push('scripts')
<script>
let currentRating = {{ old('rating', 0) }};

function setRating(n) {
    currentRating = n;
    document.getElementById('rating-val').value = n;
    document.querySelectorAll('#star-input .star-btn').forEach((s, i) => {
        s.textContent = i < n ? '★' : '☆';
        s.classList.toggle('active', i < n);
    });
    document.getElementById('submit-btn').disabled = false;
}

// Restore on page load if old value
if (currentRating > 0) setRating(currentRating);
</script>
@endpush

@endsection
