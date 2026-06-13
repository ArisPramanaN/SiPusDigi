@extends('layouts.member')
@section('title', 'Konfirmasi Pengembalian')

@section('content')

<div style="max-width:680px;margin:0 auto;">

    <div class="page-header" style="margin-bottom:16px;">
        <div>
            <div class="page-title">Konfirmasi Pengembalian</div>
            <div class="page-sub">Pastikan kondisi buku sebelum melakukan pengembalian.</div>
        </div>
    </div>

    <div class="confirm-card">
        <div class="confirm-header" style="background:var(--navy-mid);">
            <i class="ti ti-arrow-back-up" style="font-size:20px;color:#4ade80;"></i>
            <div>
                <div class="confirm-header-title">Konfirmasi Pengembalian</div>
                <div class="confirm-header-sub">Peminjaman #{{ $peminjaman->id }}</div>
            </div>
        </div>

        <div class="confirm-body">

            {{-- Book Info --}}
            <div class="confirm-book-row">
                <div class="confirm-cover cover-3">
                    @if($peminjaman->book->cover)
                        <img src="{{ asset('storage/'.$peminjaman->book->cover) }}" alt="{{ $peminjaman->book->judul }}">
                    @else
                        <i class="ti ti-book"></i>
                    @endif
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="margin-bottom:8px;">
                        @php $sisa = $peminjaman->sisaHari(); @endphp
                        <span class="days-chip {{ $sisa < 0 ? 'days-late' : ($sisa <= 3 ? 'days-warning' : 'days-ok') }}">
                            <i class="ti ti-clock" style="font-size:10px;"></i>
                            {{ $sisa < 0 ? abs($sisa).' hari terlambat' : ($sisa == 0 ? 'Jatuh tempo hari ini' : $sisa.' hari tersisa') }}
                        </span>
                    </div>
                    <div style="font-size:17px;font-weight:700;color:var(--text);margin-bottom:4px;">{{ $peminjaman->book->judul }}</div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px;">{{ $peminjaman->book->pengarang }}</div>
                </div>
            </div>

            {{-- Denda keterlambatan --}}
            @if($sisa < 0)
            @php $denda = $peminjaman->hitungDenda(); @endphp
            <div style="background:#fff3f3;border:1px solid #fca5a5;border-radius:12px;padding:16px;margin-bottom:16px;">
                <div style="font-size:12px;font-weight:700;color:#dc2626;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;">
                    <i class="ti ti-alert-triangle" style="font-size:13px;"></i> Denda Keterlambatan
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div style="font-size:13px;color:var(--text);">
                        {{ abs($sisa) }} hari × Rp 1.000
                    </div>
                    <div style="font-size:18px;font-weight:700;color:#dc2626;">
                        Rp {{ number_format($denda, 0, ',', '.') }}
                    </div>
                </div>
            </div>
            @endif

            {{-- Form Pengembalian --}}
            <form method="POST" action="{{ route('pengembalian.store', $peminjaman) }}">
                @csrf

                {{-- Kondisi Buku --}}
                <div style="background:var(--cream);border-radius:12px;padding:16px;margin-bottom:16px;">
                    <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px;">
                        Kondisi Buku Saat Dikembalikan <span style="color:var(--danger);">*</span>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;">

                        {{-- Baik --}}
                        <label for="kondisi-baik" style="cursor:pointer;">
                            <input type="radio" name="kondisi_buku" id="kondisi-baik" value="baik"
                                {{ old('kondisi_buku') == 'baik' ? 'checked' : '' }}
                                style="display:none;" class="kondisi-radio">
                            <div class="kondisi-card" data-value="baik"
                                style="background:#fff;border:2px solid var(--border);border-radius:10px;padding:14px 8px;text-align:center;transition:all .15s;">
                                <i class="ti ti-circle-check" style="font-size:24px;color:var(--success);margin-bottom:6px;display:block;"></i>
                                <div style="font-size:13px;font-weight:600;color:var(--text);">Baik</div>
                                <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">Tidak ada kerusakan</div>
                            </div>
                        </label>

                        {{-- Rusak --}}
                        <label for="kondisi-rusak" style="cursor:pointer;">
                            <input type="radio" name="kondisi_buku" id="kondisi-rusak" value="rusak"
                                {{ old('kondisi_buku') == 'rusak' ? 'checked' : '' }}
                                style="display:none;" class="kondisi-radio">
                            <div class="kondisi-card" data-value="rusak"
                                style="background:#fff;border:2px solid var(--border);border-radius:10px;padding:14px 8px;text-align:center;transition:all .15s;">
                                <i class="ti ti-tool" style="font-size:24px;color:#f59e0b;margin-bottom:6px;display:block;"></i>
                                <div style="font-size:13px;font-weight:600;color:var(--text);">Rusak</div>
                                <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">Ada kerusakan fisik</div>
                            </div>
                        </label>

                        {{-- Hilang --}}
                        <label for="kondisi-hilang" style="cursor:pointer;">
                            <input type="radio" name="kondisi_buku" id="kondisi-hilang" value="hilang"
                                {{ old('kondisi_buku') == 'hilang' ? 'checked' : '' }}
                                style="display:none;" class="kondisi-radio">
                            <div class="kondisi-card" data-value="hilang"
                                style="background:#fff;border:2px solid var(--border);border-radius:10px;padding:14px 8px;text-align:center;transition:all .15s;">
                                <i class="ti ti-book-off" style="font-size:24px;color:var(--danger);margin-bottom:6px;display:block;"></i>
                                <div style="font-size:13px;font-weight:600;color:var(--text);">Hilang</div>
                                <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">Buku tidak ditemukan</div>
                            </div>
                        </label>

                    </div>
                    @error('kondisi_buku')
                        <div style="font-size:12px;color:var(--danger);margin-top:10px;">
                            <i class="ti ti-alert-circle" style="font-size:11px;"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Catatan Tambahan --}}
                <div style="margin-bottom:16px;" id="catatan-wrapper">
                    <label for="catatan" style="display:block;font-size:12px;font-weight:600;color:var(--text);margin-bottom:6px;">
                        Catatan Tambahan
                        <span id="catatan-label-opsional" style="font-weight:400;color:var(--text-muted);">(Opsional)</span>
                        <span id="catatan-label-wajib" style="font-weight:400;color:var(--danger);display:none;"> — wajib untuk kondisi rusak/hilang</span>
                    </label>
                    <textarea name="catatan" id="catatan" rows="3"
                        placeholder="Deskripsikan kondisi buku lebih detail..."
                        style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;background:#fff;font-size:13px;color:var(--text);resize:vertical;outline:none;box-sizing:border-box;font-family:inherit;">{{ old('catatan') }}</textarea>
                    <div id="catatan-warning" style="display:none;font-size:11px;color:var(--danger);margin-top:4px;">
                        <i class="ti ti-alert-circle" style="font-size:10px;"></i> Catatan tambahan tidak boleh melebihi 500 karakter.
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-top:4px;">
                        @error('catatan')
                            <div style="font-size:11px;color:var(--danger);">
                                <i class="ti ti-alert-circle" style="font-size:10px;"></i> {{ $message }}
                            </div>
                        @else
                            <div></div>
                        @enderror
                        <div id="char-count" style="font-size:11px;color:var(--text-muted);">0 / 500</div>
                    </div>
                </div>

                {{-- Details --}}
                <div class="confirm-details" style="margin-bottom:16px;">
                    <div class="detail-item">
                        <span class="detail-label">Tanggal Pinjam</span>
                        <span class="detail-value">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Batas Kembali</span>
                        <span class="detail-value" style="{{ $sisa < 0 ? 'color:var(--danger)' : 'color:var(--brand)' }}">{{ $peminjaman->tanggal_kembali->format('d M Y') }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Tanggal Kembali</span>
                        <span class="detail-value">{{ now()->format('d M Y') }} (Hari ini)</span>
                    </div>
                    @if($sisa < 0)
                    <div class="detail-item">
                        <span class="detail-label" style="color:#dc2626;">Denda</span>
                        <span class="detail-value" style="color:#dc2626;font-weight:700;">Rp {{ number_format($peminjaman->hitungDenda(), 0, ',', '.') }}</span>
                    </div>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="confirm-actions">
                    <button type="submit" class="btn btn-primary btn-lg" style="flex:1;justify-content:center;">
                        <i class="ti ti-check"></i> Konfirmasi Pengembalian
                    </button>
                    <a href="{{ route('rak-buku.index') }}" class="btn btn-secondary btn-lg">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>

</div>

<script>
(function () {
    const radios   = document.querySelectorAll('.kondisi-radio');
    const cards    = document.querySelectorAll('.kondisi-card');
    const catatan  = document.getElementById('catatan');
    const charCount = document.getElementById('char-count');
    const catatanWarning = document.getElementById('catatan-warning');
    const labelOps = document.getElementById('catatan-label-opsional');
    const labelWjb = document.getElementById('catatan-label-wajib');

    function updateCards() {
        radios.forEach(function (r) {
            const card = document.querySelector('.kondisi-card[data-value="' + r.value + '"]');
            if (!card) return;
            if (r.checked) {
                const colors = { baik: 'var(--success)', rusak: '#f59e0b', hilang: 'var(--danger)' };
                card.style.border = '2px solid ' + (colors[r.value] || 'var(--brand)');
                card.style.background = r.value === 'baik' ? '#f0fdf4' : r.value === 'rusak' ? '#fffbeb' : '#fff5f5';
            } else {
                card.style.border = '2px solid var(--border)';
                card.style.background = '#fff';
            }
        });

        const selected = document.querySelector('.kondisi-radio:checked');
        if (selected && (selected.value === 'rusak' || selected.value === 'hilang')) {
            labelOps.style.display = 'none';
            labelWjb.style.display = 'inline';
        } else {
            labelOps.style.display = 'inline';
            labelWjb.style.display = 'none';
        }
    }

    radios.forEach(function (r) {
        r.addEventListener('change', updateCards);
    });

    cards.forEach(function (card) {
        card.addEventListener('click', function () {
            const radio = document.getElementById('kondisi-' + card.dataset.value);
            if (radio) { radio.checked = true; updateCards(); }
        });
    });

    function updateCharCount() {
        const len = catatan.value.length;
        charCount.textContent = len + ' / 500';
        const overLimit = len > 500;
        charCount.style.color = len > 450 ? 'var(--danger)' : 'var(--text-muted)';
        catatanWarning.style.display = overLimit ? 'block' : 'none';
        catatan.style.borderColor = overLimit ? 'var(--danger)' : '';
    }

    catatan.addEventListener('input', updateCharCount);

    document.querySelector('form').addEventListener('submit', function (e) {
        if (catatan.value.length > 500) {
            e.preventDefault();
            catatanWarning.style.display = 'block';
            catatan.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    // Init state for old() values
    updateCharCount();
    updateCards();
})();
</script>

@endsection
