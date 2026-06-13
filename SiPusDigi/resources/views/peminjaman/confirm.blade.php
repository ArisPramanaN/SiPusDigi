@extends('layouts.loan')
@section('title', 'Konfirmasi Peminjaman')
@section('back_url', route('books.index'))

@section('content')
<div class="loan-grid">

    {{-- Left: Book Information --}}
    <div class="loan-card">
        <div class="loan-book-layout">
            <div class="loan-book-cover">
                @if($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}">
                @else
                    <div class="loan-book-cover-placeholder">
                        <i class="ti ti-book"></i>
                    </div>
                @endif
            </div>
            <div class="loan-book-content">
                <div class="loan-tags">
                    @if($book->kategori)
                    <span class="loan-tag loan-tag-category">{{ $book->kategori }}</span>
                    @endif
                    <span class="loan-tag loan-tag-available">Tersedia</span>
                </div>
                <h2 class="loan-book-title">{{ $book->judul }}</h2>
                <p class="loan-book-author">oleh: {{ $book->pengarang }}</p>

                <p class="loan-section-label">Ringkasan Buku</p>
                <hr class="loan-section-divider">

                <p class="loan-book-summary">
                    {{ $book->deskripsi ?: 'Buku ini tersedia di koleksi perpustakaan digital SIPusDiGi. Pinjam sekarang dan nikmati pengalaman membaca yang menyenangkan.' }}
                </p>

                <div class="loan-book-lang">
                    <i class="ti ti-world"></i>
                    <span>Bahasa Indonesia</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Loan Details --}}
    <div class="loan-card">
        <h3 class="loan-form-title">Detail Peminjaman</h3>

        <form method="POST" action="{{ route('peminjaman.store') }}" id="form-pinjam">
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">
            <input type="hidden" name="durasi" id="durasi-input" value="{{ old('durasi', '14') }}">

            {{-- Durasi Peminjaman --}}
            <div class="loan-field">
                <label class="loan-field-label">Durasi Peminjaman</label>
                <div class="loan-duration-options" id="duration-options">
                    @foreach([7, 14, 30] as $days)
                    <button type="button"
                            class="loan-duration-btn {{ old('durasi', '14') == $days ? 'active' : '' }}"
                            data-days="{{ $days }}">
                        {{ $days }} Hari
                    </button>
                    @endforeach
                </div>
                @error('durasi')
                    <div class="loan-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanggal Pengambilan --}}
            <div class="loan-field">
                <label class="loan-field-label" for="tanggal_pengambilan">Tanggal Pengambilan</label>
                <input type="date"
                       name="tanggal_pengambilan"
                       id="tanggal_pengambilan"
                       class="loan-date-input"
                       min="{{ now()->format('Y-m-d') }}"
                       value="{{ old('tanggal_pengambilan', now()->format('Y-m-d')) }}">
                <div class="loan-date-hint">
                    <i class="ti ti-info-circle"></i>
                    <span>Buku harus diambil maksimal 24 jam setelah tanggal ini.</span>
                </div>
                @error('tanggal_pengambilan')
                    <div class="loan-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Syarat & Ketentuan --}}
            <div class="loan-terms">
                <input type="checkbox" name="syarat" value="1" id="syarat"
                       {{ old('syarat') ? 'checked' : '' }}>
                <label for="syarat">
                    Saya menyetujui <a href="#">Syarat &amp; Ketentuan</a> peminjaman SIPusDiGi
                    dan berkomitmen untuk mengembalikan buku tepat waktu.
                </label>
            </div>
            @error('syarat')
                <div class="loan-error" style="margin-top:-14px;margin-bottom:16px;">{{ $message }}</div>
            @enderror

            {{-- Ringkasan --}}
            <div class="loan-summary-box">
                <div class="loan-summary-row">
                    <span>Batas Pengembalian:</span>
                    <span class="loan-summary-value" id="preview-tanggal-kembali">{{ $tanggalKembali->format('d M Y') }}</span>
                </div>
                <div class="loan-summary-row">
                    <span>Biaya Peminjaman:</span>
                    <span class="loan-summary-value free">Gratis</span>
                </div>
            </div>

            <button type="submit" class="loan-submit-btn">Konfirmasi Pinjam</button>
            <a href="{{ route('books.index') }}" class="loan-cancel-link">Batal</a>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
(function () {
    const bulanId = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    function formatTgl(dateStr) {
        const d = new Date(dateStr + 'T00:00:00');
        return d.getDate() + ' ' + bulanId[d.getMonth()] + ' ' + d.getFullYear();
    }

    function updatePreview() {
        const tglInput = document.getElementById('tanggal_pengambilan');
        const durasi = parseInt(document.getElementById('durasi-input').value, 10);
        if (!tglInput.value) return;

        const tglPinjam = new Date(tglInput.value + 'T00:00:00');
        const tglKembali = new Date(tglPinjam);
        tglKembali.setDate(tglKembali.getDate() + durasi);

        const tglKembaliStr = tglKembali.getFullYear() + '-'
            + String(tglKembali.getMonth() + 1).padStart(2, '0') + '-'
            + String(tglKembali.getDate()).padStart(2, '0');

        document.getElementById('preview-tanggal-kembali').textContent = formatTgl(tglKembaliStr);
    }

    document.querySelectorAll('.loan-duration-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.loan-duration-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('durasi-input').value = btn.dataset.days;
            updatePreview();
        });
    });

    document.getElementById('tanggal_pengambilan').addEventListener('change', updatePreview);
    updatePreview();
})();
</script>
@endpush
