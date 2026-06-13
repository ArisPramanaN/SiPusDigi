@extends('layouts.member')
@section('title', 'Edit Ulasan')

@section('content')

<div style="max-width:640px;margin:0 auto;">

    <div class="page-header" style="margin-bottom:16px;">
        <div>
            <div class="page-title">Edit Ulasan</div>
            <div class="page-sub">Perbarui ulasan untuk: <strong>{{ $book->judul }}</strong></div>
        </div>
    </div>

    <div class="confirm-card">
        <div class="confirm-header">
            <i class="ti ti-edit" style="font-size:20px;color:var(--star);"></i>
            <div>
                <div class="confirm-header-title">Edit Rating &amp; Ulasan</div>
                <div class="confirm-header-sub">Ditulis pada {{ $review->created_at->format('d M Y') }}</div>
            </div>
        </div>

        <div class="confirm-body">

            {{-- Book Preview --}}
            <div class="confirm-book-row">
                <div class="confirm-cover cover-5">
                    @if($book->cover)
                        <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->judul }}">
                    @else
                        <i class="ti ti-book"></i>
                    @endif
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:16px;font-weight:700;color:var(--text);margin-bottom:4px;">{{ $book->judul }}</div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px;">{{ $book->pengarang }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('reviews.update', $review) }}">
                @csrf @method('PUT')

                {{-- Star Rating --}}
                <div class="form-group">
                    <label class="form-label">Rating Kamu *</label>
                    <div class="stars-row" id="star-input">
                        @for($i=1;$i<=5;$i++)
                        <button type="button" class="star-btn {{ $i <= $review->rating ? 'active' : '' }}" data-val="{{ $i }}" onclick="setRating({{ $i }})">
                            {{ $i <= $review->rating ? '★' : '☆' }}
                        </button>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="rating-val" value="{{ old('rating', $review->rating) }}">
                    @error('rating')
                    <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Ulasan --}}
                <div class="form-group">
                    <label class="form-label" for="ulasan">Ulasan (Opsional)</label>
                    <textarea class="form-textarea" id="ulasan" name="ulasan" rows="5"
                        placeholder="Ceritakan pengalamanmu...">{{ old('ulasan', $review->ulasan) }}</textarea>
                    @error('ulasan')
                    <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Anonim --}}
                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="is_anonim" value="1" {{ old('is_anonim', $review->is_anonim) ? 'checked' : '' }}>
                        Kirim sebagai Anonim
                    </label>
                </div>

                <div class="confirm-actions">
                    <button type="submit" class="btn btn-primary btn-lg" style="flex:1;justify-content:center;">
                        <i class="ti ti-check"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('reviews.index') }}" class="btn btn-secondary btn-lg">Batal</a>
                </div>
            </form>

        </div>
    </div>

</div>

@push('scripts')
<script>
function setRating(n) {
    document.getElementById('rating-val').value = n;
    document.querySelectorAll('#star-input .star-btn').forEach((s, i) => {
        s.textContent = i < n ? '★' : '☆';
        s.classList.toggle('active', i < n);
    });
}
</script>
@endpush

@endsection
