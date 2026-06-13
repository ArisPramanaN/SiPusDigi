@extends('layouts.auth')
@section('title', 'Login')

@section('content')

    <div class="auth-card-header">
        <div class="header-icon"></div>
        <h1>Masuk ke Akun</h1>
    </div>

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label>ALAMAT EMAIL</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                required
                class="{{ $errors->has('email') ? 'is-error' : '' }}"
            >
        </div>

        <div class="form-group" style="position:relative;">
            <label>PASSWORD</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
                id="password-input"
            >
            <span onclick="togglePassword()" style="position:absolute; right:14px; top:38px; cursor:pointer; color:#6B7280; font-size:18px;">
                <i class="ti ti-eye" id="eye-icon"></i>
            </span>
        </div>

        <div class="remember-row">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn-submit">Masuk</button>
    </form>

    <script>
    function togglePassword() {
        const input = document.getElementById('password-input');
        const icon = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'ti ti-eye-off';
        } else {
            input.type = 'password';
            icon.className = 'ti ti-eye';
        }
    }
    </script>

@endsection

@section('footer')
    <p class="auth-footer">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar sebagai anggota</a>
    </p>
@endsection