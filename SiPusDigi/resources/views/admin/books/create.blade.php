@extends('layouts.admin')

@section('title', 'Tambah Buku Baru')

@section('content')
<div class="content-area">
    <div class="breadcrumb">
        <a href="{{ route('admin.books.index') }}">Catalog</a>
        <span class="breadcrumb-sep">›</span>
        <span class="current">Tambah Buku Baru</span>
    </div>

    <h1 class="page-title">Tambah Buku Baru</h1>
    <p class="page-subtitle">Lengkapi formulir di bawah ini untuk menambahkan koleksi literatur baru ke dalam<br>database SIPusDiGi. Pastikan data ISBN dan inventaris akurat.</p>

    @if($errors->any())
    <div class="form-alert">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <h2 class="section-title">Informasi Dasar</h2>
            </div>

            <div class="form-row single">
                <div class="form-group">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" class="form-input {{ $errors->has('judul') ? 'is-error' : '' }}"
                           name="judul" value="{{ old('judul') }}" placeholder="Contoh: Laskar Pelangi" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Penulis</label>
                    <input type="text" class="form-input {{ $errors->has('pengarang') ? 'is-error' : '' }}"
                           name="pengarang" value="{{ old('pengarang') }}" placeholder="Nama lengkap penulis" required>
                </div>
                <div class="form-group">
                    <label class="form-label">ISBN</label>
                    <input type="text" class="form-input {{ $errors->has('isbn') ? 'is-error' : '' }}"
                           name="isbn" value="{{ old('isbn') }}" placeholder="978-602-291...">
                </div>
            </div>
            <div class="form-row last">
                <div class="form-group">
                    <label class="form-label">Penerbit</label>
                    <input type="text" class="form-input {{ $errors->has('penerbit') ? 'is-error' : '' }}"
                           name="penerbit" value="{{ old('penerbit') }}" placeholder="Nama penerbit">
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="text" class="form-input {{ $errors->has('tahun_terbit') ? 'is-error' : '' }}"
                           name="tahun_terbit" value="{{ old('tahun_terbit') }}" placeholder="YYYY" maxlength="4">
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <h2 class="section-title">Klasifikasi &amp; Deskripsi</h2>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kategori/Genre</label>
                    <select class="form-select {{ $errors->has('kategori') ? 'is-error' : '' }}" name="kategori">
                        <option value="">Pilih Kategori</option>
                        @foreach(['fiksi'=>'Fiksi','nonfiksi'=>'Non-Fiksi','teknologi'=>'Teknologi','sastra'=>'Sastra','sejarah'=>'Sejarah','sains'=>'Sains','bisnis'=>'Bisnis','pendidikan'=>'Pendidikan'] as $val => $label)
                            <option value="{{ $val }}" {{ old('kategori') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Bahasa</label>
                    <select class="form-select">
                        <option value="id" selected>Bahasa Indonesia</option>
                        <option value="en">English</option>
                        <option value="ar">Arabic</option>
                        <option value="other">Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="form-row single last">
                <div class="form-group">
                    <label class="form-label">Sinopsis Buku</label>
                    <textarea class="form-textarea {{ $errors->has('deskripsi') ? 'is-error' : '' }}"
                              name="deskripsi" placeholder="Tuliskan ringkasan cerita atau konten buku di sini...">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <h2 class="section-title">Aset &amp; Inventaris</h2>
            </div>

            <div class="asset-row">
                <div class="form-group">
                    <label class="form-label">Unggah Sampul Buku</label>
                    <div class="upload-area" id="uploadArea"
                         onclick="document.getElementById('fileInput').click()"
                         ondragover="handleDragOver(event)"
                         ondragleave="handleDragLeave(event)"
                         ondrop="handleDrop(event)">
                        <img class="upload-preview" id="uploadPreview" alt="Preview Sampul">
                        <div id="uploadPlaceholder">
                            <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 12 15 15"/></svg>
                            <p class="upload-title">Seret foto ke sini atau <span class="upload-link">Pilih File</span></p>
                            <p class="upload-hint">JPG, PNG, atau WEBP. Maksimum 5MB.<br>Rasio disarankan 2:3 untuk hasil terbaik.</p>
                        </div>
                        <input type="file" id="fileInput" name="cover" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="handleFileSelect(event)">
                    </div>
                </div>

                <div class="form-group">
                    <div class="stock-widget">
                        <label class="form-label stock-label">Jumlah Stok</label>
                        <div class="stock-control">
                            <button class="stock-btn" type="button" onclick="changeStock(-1)">−</button>
                            <input type="number" class="stock-input" id="stockInput" name="stok"
                                   value="{{ old('stok', 1) }}" min="0" max="9999" required>
                            <button class="stock-btn" type="button" onclick="changeStock(1)">+</button>
                        </div>
                        <div class="stock-hint">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            Stok ini akan menentukan jumlah buku yang tersedia untuk dipinjam oleh anggota.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <div></div>
            <div class="form-actions-right">
                <a href="{{ route('admin.books.index') }}" class="btn btn-cancel">Batal</a>
                <button class="btn btn-primary" type="submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Buku
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function changeStock(d) {
    const inp = document.getElementById('stockInput');
    inp.value = Math.max(0, Math.min(9999, (parseInt(inp.value) || 0) + d));
}
function handleFileSelect(e) {
    const f = e.target.files[0];
    if (f) showPreview(f);
}
function handleDragOver(e) {
    e.preventDefault();
    document.getElementById('uploadArea').classList.add('dragging');
}
function handleDragLeave() {
    document.getElementById('uploadArea').classList.remove('dragging');
}
function handleDrop(e) {
    e.preventDefault();
    document.getElementById('uploadArea').classList.remove('dragging');
    const f = e.dataTransfer.files[0];
    if (f && f.type.startsWith('image/')) {
        document.getElementById('fileInput').files = e.dataTransfer.files;
        showPreview(f);
    }
}
function showPreview(f) {
    const r = new FileReader();
    r.onload = e => {
        const p = document.getElementById('uploadPreview');
        p.src = e.target.result;
        p.classList.add('visible');
        document.getElementById('uploadPlaceholder').style.display = 'none';
    };
    r.readAsDataURL(f);
}
</script>
@endpush
@endsection
