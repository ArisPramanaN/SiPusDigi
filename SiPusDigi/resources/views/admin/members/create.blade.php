@extends('layouts.admin')
@section('title', 'Tambah Anggota')

@section('content')
<div class="content-area">

    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <span style="color:var(--neutral-lighter)">›</span>
        <a href="{{ route('admin.members.index') }}">Members</a>
        <span style="color:var(--neutral-lighter)">›</span>
        <span class="current">Tambah Anggota</span>
    </div>

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-text">
            <h1 class="page-title">Tambah Anggota Baru</h1>
            <p class="page-subtitle">Daftarkan anggota baru ke perpustakaan SIPusDiGi.</p>
        </div>
    </div>

    {{-- Error --}}
    @if($errors->any())
    <div style="background:#FCEBEB; border:1px solid rgba(163,45,45,0.2); border-radius:var(--radius-md); padding:12px 16px; font-size:13px; color:#A32D2D; margin-bottom:16px;">
        <ul style="padding-left:1rem; margin:0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.members.store') }}">
        @csrf

        {{-- Informasi Pribadi --}}
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <h2 class="section-title">Informasi Pribadi</h2>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-input" name="name" value="{{ old('name') }}"
                           placeholder="Nama lengkap anggota" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-input" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-input" name="telepon" value="{{ old('telepon') }}"
                           placeholder="081234567890">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-input" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                </div>
            </div>
            <div class="form-row last">
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <select class="form-select" name="jenis_kelamin">
                        <option value="">Pilih...</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Tipe Keanggotaan --}}
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </div>
                <h2 class="section-title">Tipe Keanggotaan</h2>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
                @foreach(['Pelajar'=>'Pelajar (SMA/SMK)', 'Mahasiswa'=>'Mahasiswa', 'Dosen'=>'Dosen', 'Guru'=>'Guru'] as $val => $label)
                <label style="display:flex; align-items:center; gap:8px; padding:10px 16px; border:1.5px solid var(--neutral-lighter); border-radius:var(--radius-md); cursor:pointer; font-size:13.5px; font-weight:500; color:var(--primary); transition:all 0.2s;">
                    <input type="radio" name="membership_type" value="{{ $val }}"
                           {{ old('membership_type') == $val ? 'checked' : '' }}
                           onchange="showFields('{{ strtolower($val) }}')"
                           style="accent-color:var(--secondary);">
                    {{ $label }}
                </label>
                @endforeach
            </div>

            {{-- Field Pelajar --}}
            <div id="fields-pelajar" class="dynamic-fields" style="display:none;">
                <div class="form-group">
                    <label class="form-label">Nama Sekolah</label>
                    <input type="text" class="form-input" name="institusi" value="{{ old('institusi') }}" placeholder="Contoh: SMAN 1 Jakarta">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Jurusan</label>
                        <select class="form-select" name="jurusan">
                            <option value="">Pilih jurusan...</option>
                            @foreach(['IPA','IPS','Bahasa','SMK'] as $j)
                                <option value="{{ $j }}" {{ old('jurusan') == $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NISN</label>
                        <input type="text" class="form-input" name="nomor_identitas_akademik" value="{{ old('nomor_identitas_akademik') }}" placeholder="Nomor Induk Siswa Nasional">
                    </div>
                </div>
                <div class="form-row last">
                    <div class="form-group">
                        <label class="form-label">Kelas</label>
                        <select class="form-select" name="kelas">
                            <option value="">Pilih kelas...</option>
                            @foreach(['10','11','12'] as $k)
                                <option value="{{ $k }}" {{ old('kelas') == $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Field Mahasiswa --}}
            <div id="fields-mahasiswa" class="dynamic-fields" style="display:none;">
                <div class="form-group">
                    <label class="form-label">Nama Universitas</label>
                    <input type="text" class="form-input" name="institusi" value="{{ old('institusi') }}" placeholder="Contoh: Universitas Indonesia">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Program Studi</label>
                        <input type="text" class="form-input" name="jurusan" value="{{ old('jurusan') }}" placeholder="Contoh: Teknik Informatika">
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIM</label>
                        <input type="text" class="form-input" name="nomor_identitas_akademik" value="{{ old('nomor_identitas_akademik') }}" placeholder="Nomor Induk Mahasiswa">
                    </div>
                </div>
                <div class="form-row last">
                    <div class="form-group">
                        <label class="form-label">Jenjang</label>
                        <select class="form-select" name="jenjang">
                            <option value="">Pilih jenjang...</option>
                            @foreach(['D3','S1','S2','S3'] as $j)
                                <option value="{{ $j }}" {{ old('jenjang') == $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <select class="form-select" name="semester">
                            <option value="">Pilih semester...</option>
                            @for($i = 1; $i <= 14; $i++)
                                <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            {{-- Field Dosen --}}
            <div id="fields-dosen" class="dynamic-fields" style="display:none;">
                <div class="form-group">
                    <label class="form-label">Nama Universitas / Institusi</label>
                    <input type="text" class="form-input" name="institusi" value="{{ old('institusi') }}" placeholder="Contoh: Universitas Indonesia">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Fakultas / Departemen</label>
                        <input type="text" class="form-input" name="jurusan" value="{{ old('jurusan') }}" placeholder="Contoh: Fakultas Teknik">
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIP / NIDN</label>
                        <input type="text" class="form-input" name="nomor_identitas_akademik" value="{{ old('nomor_identitas_akademik') }}" placeholder="Nomor Induk Pegawai / Dosen">
                    </div>
                </div>
                <div class="form-row last">
                    <div class="form-group">
                        <label class="form-label">Mata Kuliah Diampu</label>
                        <input type="text" class="form-input" name="mata_kuliah" value="{{ old('mata_kuliah') }}" placeholder="Contoh: Pemrograman Web, Basis Data">
                    </div>
                </div>
            </div>

            {{-- Field Guru --}}
            <div id="fields-guru" class="dynamic-fields" style="display:none;">
                <div class="form-group">
                    <label class="form-label">Nama Sekolah</label>
                    <input type="text" class="form-input" name="institusi" value="{{ old('institusi') }}" placeholder="Contoh: SMAN 1 Jakarta">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Mata Pelajaran</label>
                        <input type="text" class="form-input" name="jurusan" value="{{ old('jurusan') }}" placeholder="Contoh: Matematika">
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIP / NUPTK</label>
                        <input type="text" class="form-input" name="nomor_identitas_akademik" value="{{ old('nomor_identitas_akademik') }}" placeholder="Nomor Induk Pegawai / NUPTK">
                    </div>
                </div>
                <div class="form-row last">
                    <div class="form-group">
                        <label class="form-label">Jenjang Sekolah</label>
                        <select class="form-select" name="jenjang">
                            <option value="">Pilih jenjang...</option>
                            @foreach(['SD','SMP','SMA'] as $j)
                                <option value="{{ $j }}" {{ old('jenjang') == $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Alamat Tinggal --}}
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <h2 class="section-title">Alamat Tinggal</h2>
            </div>
            <div class="form-row single">
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <input type="text" class="form-input" name="alamat" value="{{ old('alamat') }}" placeholder="Jl. contoh no 1, kel contoh, kec contoh">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kota / Kabupaten</label>
                    <input type="text" class="form-input" name="kota" value="{{ old('kota') }}" placeholder="Jakarta Selatan">
                </div>
                <div class="form-group">
                    <label class="form-label">Provinsi</label>
                    <input type="text" class="form-input" name="provinsi" value="{{ old('provinsi') }}" placeholder="DKI Jakarta">
                </div>
            </div>
            <div class="form-row last">
                <div class="form-group">
                    <label class="form-label">Kode Pos</label>
                    <input type="text" class="form-input" name="kode_pos" value="{{ old('kode_pos') }}" placeholder="12730">
                </div>
            </div>
        </div>

        {{-- Keamanan Akun --}}
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h2 class="section-title">Keamanan Akun</h2>
            </div>
            <div class="form-row">
                <div class="form-group" style="position:relative;">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-input" name="password" id="password-input"
                           placeholder="Minimal 8 karakter" required style="padding-right:44px;">
                    <button type="button" onclick="togglePassword('password-input','eye1')"
                            style="position:absolute; right:12px; top:36px; background:none; border:none; cursor:pointer; color:var(--neutral-light); padding:4px;">
                        <svg id="eye1" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <div class="form-group" style="position:relative;">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-input" name="password_confirmation" id="password-confirm"
                           placeholder="Ulangi password" required style="padding-right:44px;">
                    <button type="button" onclick="togglePassword('password-confirm','eye2')"
                            style="position:absolute; right:12px; top:36px; background:none; border:none; cursor:pointer; color:var(--neutral-light); padding:4px;">
                        <svg id="eye2" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <div class="form-row last">
                <div class="form-group">
                    <label class="form-label">Status Anggota</label>
                    <select class="form-select" name="status">
                        <option value="active"    {{ old('status','active') == 'active'    ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="inactive"  {{ old('status') == 'inactive'  ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="form-actions">
            <a href="{{ route('admin.members.index') }}" class="btn btn-cancel">Batal</a>
            <button type="submit" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Anggota
            </button>
        </div>
    </form>

</div>

@push('scripts')
<script>
function showFields(type) {
    document.querySelectorAll('.dynamic-fields').forEach(el => el.style.display = 'none');
    const target = document.getElementById('fields-' + type);
    if (target) target.style.display = 'block';
}
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const isPass = input.type === 'password';
    input.type = isPass ? 'text' : 'password';
}
const oldType = "{{ old('membership_type') }}";
if (oldType) showFields(oldType.toLowerCase());
</script>
@endpush
@endsection