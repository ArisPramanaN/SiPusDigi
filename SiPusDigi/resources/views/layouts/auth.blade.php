<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — SIPusDiGi</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
    <div class="auth-wrapper">

        <div class="auth-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:45px; height:45px;">
            <div class="logo-text">
                <span class="logo-brand">SIPusDiGi</span>
            </div>
        </div>

        <div class="auth-card">
            @yield('content')
        </div>

        @yield('footer')

    </div>
</body>
</html>