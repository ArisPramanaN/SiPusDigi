@extends('layouts.admin')
@section('title', 'Edit Anggota')

@section('content')
<div class="content-area">

<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span style="color:var(--neutral-lighter)">›</span>
    <a href="{{ route('admin.members.index') }}">Members</a>
    <span style="color:var(--neutral-lighter)">›</span>
    <span class="current">Edit Anggota</span>
</div>

<div class="page-header">
    <div class="page-header-text">
        <h1 class="page-title">Edit Data Anggota</h1>
        <p class="page-subtitle">Perbarui informasi profil dan status keanggotaan {{ $member->name }}.</p>
    </div>
</div>

@if($errors->any())
<div class="alert alert-error">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('admin.members.update', $member) }}">
    @csrf @method('PUT')

    {{-- Informasi Pribadi --}}
    <div class="form-section">
        <div class="form-section-title">
            <i class="ti ti-user" style="color:var(--brand); font-size:18px;"></i>
            <h2>Informasi Pribadi</h2>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $member->name) }}"
                       placeholder="Nama lengkap anggota" required
                       class="{{ $errors->has('name') ? 'is-error' : '' }}">
            </div>
            <div class="form-group">
                <label>Alamat Email</label>
                <input type="email" name="email"
                       value="{{ old('email', $member->email) }}"
                       placeholder="nama@email.com" required
                       class="{{ $errors->has('email') ? 'is-error' : '' }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="tel" name="telepon"
                       value="{{ old('telepon', $member->telepon) }}"
                       placeholder="081234567890">
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                       value="{{ old('tanggal_lahir', $member->tanggal_lahir) }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin">
                    <option value="">Pilih...</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $member->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $member->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>ID Anggota</label>
                <input type="text" value="{{ $member->member_id ?? '-' }}" disabled
                       style="background:#f4f4f4; color:var(--text-muted);">
            </div>
        </div>
    </div>

    {{-- Tipe Keanggotaan --}}
    <div class="form-section">
        <div class="form-section-title">
            <i class="ti ti-id-badge" style="color:var(--brand); font-size:18px;"></i>
            <h2>Tipe Keanggotaan</h2>
        </div>

        <div class="form-group">
            <label>Pilih Tipe</label>
            <div style="display:flex; gap:24px; align-items:center; padding:12px 0; flex-wrap:wrap;">
                @foreach(['Pelajar', 'Mahasiswa', 'Dosen', 'Guru'] as $type)
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size:14px; color:var(--text);">
                    <input type="radio" name="membership_type" value="{{ $type }}"
                           {{ old('membership_type', $member->membership_type) == $type ? 'checked' : '' }}
                           onchange="showFields('{{ strtolower($type) }}')"
                           style="accent-color: var(--brand); width:18px; height:18px;">
                    {{ $type }}
                </label>
                @endforeach
            </div>
        </div>

        {{-- Status Anggota --}}
        <div class="form-group" style="margin-top:4px;">
            <label>Status Anggota</label>
            <select name="status">
                <option value="active"    {{ old('status', $member->status) == 'active'    ? 'selected' : '' }}>Active</option>
                <option value="suspended" {{ old('status', $member->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                <option value="inactive"  {{ old('status', $member->status) == 'inactive'  ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        {{-- Field Pelajar --}}
        <div id="fields-pelajar" class="dynamic-fields" style="display:none; margin-top:16px;">
            <div class="form-group">
                <label>Nama Sekolah</label>
                <input type="text" name="institusi"
                       value="{{ old('institusi', $member->institusi ?? '') }}"
                       placeholder="Contoh: SMAN 1 Jakarta">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Jurusan</label>
                    <select name="jurusan">
                        <option value="">Pilih jurusan...</option>
                        @foreach(['IPA','IPS','Bahasa','SMK'] as $j)
                            <option value="{{ $j }}" {{ old('jurusan', $member->jurusan ?? '') == $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>NISN</label>
                    <input type="text" name="nomor_identitas_akademik"
                           value="{{ old('nomor_identitas_akademik', $member->nomor_identitas_akademik ?? '') }}"
                           placeholder="Nomor Induk Siswa Nasional">
                </div>
            </div>
            <div class="form-group">
                <label>Kelas</label>
                <select name="kelas">
                    <option value="">Pilih kelas...</option>
                    @foreach(['10','11','12'] as $k)
                        <option value="{{ $k }}" {{ old('kelas', $member->kelas ?? '') == $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Field Mahasiswa --}}
        <div id="fields-mahasiswa" class="dynamic-fields" style="display:none; margin-top:16px;">
            <div class="form-group">
                <label>Nama Universitas</label>
                <input type="text" name="institusi"
                       value="{{ old('institusi', $member->institusi ?? '') }}"
                       placeholder="Contoh: Universitas Indonesia">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Program Studi</label>
                    <input type="text" name="jurusan"
                           value="{{ old('jurusan', $member->jurusan ?? '') }}"
                           placeholder="Contoh: Teknik Informatika">
                </div>
                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nomor_identitas_akademik"
                           value="{{ old('nomor_identitas_akademik', $member->nomor_identitas_akademik ?? '') }}"
                           placeholder="Nomor Induk Mahasiswa">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Jenjang</label>
                    <select name="jenjang">
                        <option value="">Pilih jenjang...</option>
                        @foreach(['D3','S1','S2','S3'] as $j)
                            <option value="{{ $j }}" {{ old('jenjang', $member->jenjang ?? '') == $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Semester</label>
                    <select name="semester">
                        <option value="">Pilih semester...</option>
                        @for($i = 1; $i <= 14; $i++)
                            <option value="{{ $i }}" {{ old('semester', $member->semester ?? '') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>

        {{-- Field Dosen --}}
        <div id="fields-dosen" class="dynamic-fields" style="display:none; margin-top:16px;">
            <div class="form-group">
                <label>Nama Universitas / Institusi</label>
                <input type="text" name="institusi"
                       value="{{ old('institusi', $member->institusi ?? '') }}"
                       placeholder="Contoh: Universitas Indonesia">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Fakultas / Departemen</label>
                    <input type="text" name="jurusan"
                           value="{{ old('jurusan', $member->jurusan ?? '') }}"
                           placeholder="Contoh: Fakultas Teknik">
                </div>
                <div class="form-group">
                    <label>NIP / NIDN</label>
                    <input type="text" name="nomor_identitas_akademik"
                           value="{{ old('nomor_identitas_akademik', $member->nomor_identitas_akademik ?? '') }}"
                           placeholder="Nomor Induk Pegawai / Dosen">
                </div>
            </div>
            <div class="form-group">
                <label>Mata Kuliah yang Diampu</label>
                <input type="text" name="mata_kuliah"
                       value="{{ old('mata_kuliah', $member->mata_kuliah ?? '') }}"
                       placeholder="Contoh: Pemrograman Web, Basis Data">
            </div>
        </div>

        {{-- Field Guru --}}
        <div id="fields-guru" class="dynamic-fields" style="display:none; margin-top:16px;">
            <div class="form-group">
                <label>Nama Sekolah</label>
                <input type="text" name="institusi"
                       value="{{ old('institusi', $member->institusi ?? '') }}"
                       placeholder="Contoh: SMAN 1 Jakarta">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Mata Pelajaran</label>
                    <input type="text" name="jurusan"
                           value="{{ old('jurusan', $member->jurusan ?? '') }}"
                           placeholder="Contoh: Matematika">
                </div>
                <div class="form-group">
                    <label>NIP / NUPTK</label>
                    <input type="text" name="nomor_identitas_akademik"
                           value="{{ old('nomor_identitas_akademik', $member->nomor_identitas_akademik ?? '') }}"
                           placeholder="Nomor Induk Pegawai / NUPTK">
                </div>
            </div>
            <div class="form-group">
                <label>Jenjang Sekolah</label>
                <select name="jenjang">
                    <option value="">Pilih jenjang...</option>
                    @foreach(['SD','SMP','SMA'] as $j)
                        <option value="{{ $j }}" {{ old('jenjang', $member->jenjang ?? '') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
        </div>

    </div>

    {{-- Alamat Tinggal --}}
    <div class="form-section">
        <div class="form-section-title">
            <i class="ti ti-map-pin" style="color:var(--brand); font-size:18px;"></i>
            <h2>Alamat Tinggal</h2>
        </div>

        <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea name="alamat" rows="3" placeholder="Jl. Contoh No. 1, Kel. Contoh, Kec. Contoh">{{ old('alamat', $member->alamat) }}</textarea>
        </div>

        <div class="form-row" style="grid-template-columns: 1fr 1fr 0.6fr;">
            <div class="form-group">
                <label>Kota/Kabupaten</label>
                <input type="text" name="kota"
                       value="{{ old('kota', $member->kota ?? '') }}"
                       placeholder="Jakarta Selatan">
            </div>
            <div class="form-group">
                <label>Provinsi</label>
                <input type="text" name="provinsi"
                       value="{{ old('provinsi', $member->provinsi ?? '') }}"
                       placeholder="DKI Jakarta">
            </div>
            <div class="form-group">
                <label>Kode Pos</label>
                <input type="text" name="kode_pos"
                       value="{{ old('kode_pos', $member->kode_pos ?? '') }}"
                       placeholder="12730">
            </div>
        </div>
    </div>

    {{-- Form Actions --}}
    <div class="form-actions" style="justify-content:space-between; padding-bottom:8px;">
        <button type="button"
                class="btn-delete-trigger"
                data-form="delete-form"
                data-type="member"
                data-name="{{ $member->name }}"
                data-email="{{ $member->email }}"
                data-member-id="{{ $member->member_id ?? '' }}"
                style="display:inline-flex; align-items:center; gap:6px; background:none; border:none; color:#A32D2D; font-size:13px; font-weight:600; cursor:pointer;">
            <i class="ti ti-trash"></i> Hapus Anggota
        </button>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.members.index') }}" class="btn btn-cancel">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </div>

</form>

<form id="delete-form" method="POST" action="{{ route('admin.members.destroy', $member) }}" style="display:none;">
    @csrf @method('DELETE')
</form>

<script>
function showFields(type) {
    document.querySelectorAll('.dynamic-fields').forEach(el => el.style.display = 'none');
    const target = document.getElementById('fields-' + type);
    if (target) target.style.display = 'block';
}

const currentType = "{{ old('membership_type', $member->membership_type) }}";
if (currentType) showFields(currentType.toLowerCase());
</script>

</div>
@endsection