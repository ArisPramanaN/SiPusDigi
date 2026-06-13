@extends('layouts.auth')
@section('title', 'Daftar Anggota')

@section('content')

    <div class="auth-card-header">
        <div class="header-icon"></div>
        <h1>Registrasi Anggota</h1>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Informasi Pribadi --}}
        <div class="section-title">
            <div class="section-icon"></div>
            <h2>Informasi Pribadi</h2>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>NAMA LENGKAP</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    placeholder="Nama lengkap Anda" required
                    class="{{ $errors->has('name') ? 'is-error' : '' }}">
            </div>
            <div class="form-group">
                <label>EMAIL</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    placeholder="nama@email.com" required
                    class="{{ $errors->has('email') ? 'is-error' : '' }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>NOMOR TELEPON</label>
                <input type="tel" name="telepon" value="{{ old('telepon') }}"
                    placeholder="081234567890">
            </div>
            <div class="form-group">
                <label>TANGGAL LAHIR</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
            </div>
        </div>

        <div class="form-group">
            <label>JENIS KELAMIN</label>
            <select name="jenis_kelamin">
                <option value="">Pilih...</option>
                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="form-divider"></div>

        {{-- Tipe Keanggotaan --}}
        <div class="section-title">
            <div class="section-icon"></div>
            <h2>Tipe Keanggotaan</h2>
        </div>

        <div class="radio-group-wrapper">
            <span class="radio-group-label">PILIH TIPE</span>
            <div class="radio-group">
                <label class="radio-item">
                    <input type="radio" name="membership_type" value="Pelajar"
                        {{ old('membership_type') == 'Pelajar' ? 'checked' : '' }}
                        onchange="showFields('pelajar')">
                    <span>Pelajar (SMA/SMK)</span>
                </label>
                <label class="radio-item">
                    <input type="radio" name="membership_type" value="Mahasiswa"
                        {{ old('membership_type') == 'Mahasiswa' ? 'checked' : '' }}
                        onchange="showFields('mahasiswa')">
                    <span>Mahasiswa</span>
                </label>
                <label class="radio-item">
                    <input type="radio" name="membership_type" value="Dosen"
                        {{ old('membership_type') == 'Dosen' ? 'checked' : '' }}
                        onchange="showFields('dosen')">
                    <span>Dosen</span>
                </label>
                <label class="radio-item">
                    <input type="radio" name="membership_type" value="Guru"
                        {{ old('membership_type') == 'Guru' ? 'checked' : '' }}
                        onchange="showFields('guru')">
                    <span>Guru</span>
                </label>
            </div>
        </div>

        {{-- Field Pelajar --}}
        <div id="fields-pelajar" class="dynamic-fields" style="display:none;">
            <div class="form-group">
                <label>NAMA SEKOLAH</label>
                <input type="text" name="institusi" value="{{ old('institusi') }}"
                    placeholder="Contoh: SMAN 1 Jakarta">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>JURUSAN</label>
                    <select name="jurusan">
                        <option value="">Pilih jurusan...</option>
                        @foreach(['IPA','IPS','Bahasa','SMK'] as $j)
                            <option value="{{ $j }}" {{ old('jurusan') == $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>NISN</label>
                    <input type="text" name="nomor_identitas_akademik" value="{{ old('nomor_identitas_akademik') }}"
                        placeholder="Nomor Induk Siswa Nasional">
                </div>
            </div>
            <div class="form-group">
                <label>KELAS</label>
                <select name="kelas">
                    <option value="">Pilih kelas...</option>
                    @foreach(['10','11','12'] as $k)
                        <option value="{{ $k }}" {{ old('kelas') == $k ? 'selected' : '' }}>Kelas {{ $k }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Field Mahasiswa --}}
        <div id="fields-mahasiswa" class="dynamic-fields" style="display:none;">
            <div class="form-group">
                <label>NAMA UNIVERSITAS</label>
                <input type="text" name="institusi" value="{{ old('institusi') }}"
                    placeholder="Contoh: Universitas Indonesia">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>PROGRAM STUDI</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan') }}"
                        placeholder="Contoh: Teknik Informatika">
                </div>
                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nomor_identitas_akademik" value="{{ old('nomor_identitas_akademik') }}"
                        placeholder="Nomor Induk Mahasiswa">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>JENJANG</label>
                    <select name="jenjang">
                        <option value="">Pilih jenjang...</option>
                        @foreach(['D3','S1','S2','S3'] as $j)
                            <option value="{{ $j }}" {{ old('jenjang') == $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>SEMESTER</label>
                    <select name="semester">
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
                <label>NAMA UNIVERSITAS / INSTITUSI</label>
                <input type="text" name="institusi" value="{{ old('institusi') }}"
                    placeholder="Contoh: Universitas Indonesia">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>FAKULTAS / DEPARTEMEN</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan') }}"
                        placeholder="Contoh: Fakultas Teknik">
                </div>
                <div class="form-group">
                    <label>NIP / NIDN</label>
                    <input type="text" name="nomor_identitas_akademik" value="{{ old('nomor_identitas_akademik') }}"
                        placeholder="Nomor Induk Pegawai / Dosen">
                </div>
            </div>
            <div class="form-group">
                <label>MATA KULIAH YANG DIAMPU</label>
                <input type="text" name="mata_kuliah" value="{{ old('mata_kuliah') }}"
                    placeholder="Contoh: Pemrograman Web, Basis Data">
            </div>
        </div>

        {{-- Field Guru --}}
        <div id="fields-guru" class="dynamic-fields" style="display:none;">
            <div class="form-group">
                <label>NAMA SEKOLAH</label>
                <input type="text" name="institusi" value="{{ old('institusi') }}"
                    placeholder="Contoh: SMAN 1 Jakarta">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>MATA PELAJARAN</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan') }}"
                        placeholder="Contoh: Matematika">
                </div>
                <div class="form-group">
                    <label>NIP / NUPTK</label>
                    <input type="text" name="nomor_identitas_akademik" value="{{ old('nomor_identitas_akademik') }}"
                        placeholder="Nomor Induk Pegawai / NUPTK">
                </div>
            </div>
            <div class="form-group">
                <label>JENJANG SEKOLAH</label>
                <select name="jenjang">
                    <option value="">Pilih jenjang...</option>
                    @foreach(['SD','SMP','SMA'] as $j)
                        <option value="{{ $j }}" {{ old('jenjang') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-divider"></div>

        {{-- Alamat Tinggal --}}
        <div class="section-title">
            <div class="section-icon"></div>
            <h2>Alamat Tinggal</h2>
        </div>

        <div class="form-group">
             <input type="text" name="alamat" value="{{ old('alamat') }}"
            placeholder="Jl. contoh no 1, kel contoh, kec contoh">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>KOTA / KABUPATEN</label>
                <input type="text" name="kota" value="{{ old('kota') }}"
                    placeholder="Jakarta Selatan">
            </div>
            <div class="form-group">
                <label>PROVINSI</label>
                <input type="text" name="provinsi" value="{{ old('provinsi') }}"
                    placeholder="DKI Jakarta">
            </div>
        </div>

        <div class="form-group">
            <label>KODE POS</label>
            <input type="text" name="kode_pos" value="{{ old('kode_pos') }}"
                placeholder="12730">
        </div>

        <div class="form-divider"></div>

        {{-- Keamanan Akun --}}
        <div class="section-title">
            <div class="section-icon"></div>
            <h2>Keamanan Akun</h2>
        </div>

        <div class="form-row">
            <div class="form-group" style="position:relative;">
                <label>PASSWORD</label>
                <input type="password" name="password" id="password-input"
                    placeholder="Minimal 8 karakter" required>
                <span onclick="togglePassword('password-input','eye-icon-1')"
                    style="position:absolute; right:14px; top:38px; cursor:pointer; color:#6B7280; font-size:18px;">
                    <i class="ti ti-eye" id="eye-icon-1"></i>
                </span>
            </div>
            <div class="form-group" style="position:relative;">
                <label>KONFIRMASI PASSWORD</label>
                <input type="password" name="password_confirmation" id="password-confirm"
                    placeholder="Ulangi password" required>
                <span onclick="togglePassword('password-confirm','eye-icon-2')"
                    style="position:absolute; right:14px; top:38px; cursor:pointer; color:#6B7280; font-size:18px;">
                    <i class="ti ti-eye" id="eye-icon-2"></i>
                </span>
            </div>
        </div>

        <button type="submit" class="btn-submit">Daftar Sekarang</button>

    </form>

    <script>
    function showFields(type) {
        document.querySelectorAll('.dynamic-fields').forEach(el => el.style.display = 'none');
        const target = document.getElementById('fields-' + type);
        if (target) target.style.display = 'block';
    }

    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'ti ti-eye-off';
        } else {
            input.type = 'password';
            icon.className = 'ti ti-eye';
        }
    }

    const oldType = "{{ old('membership_type') }}";
    if (oldType) showFields(oldType.toLowerCase());
    </script>

@endsection

@section('footer')
    <p class="auth-footer">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk di sini</a>
    </p>
@endsection