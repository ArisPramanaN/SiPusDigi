<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Konfirmasi Peminjaman') — SIPusDiGi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/peminjaman.css') }}">
    @stack('styles')
</head>
<body>

<header class="loan-header">
    <div class="loan-header-left">
        <a href="@yield('back_url', route('books.index'))" class="loan-back" aria-label="Kembali">
            <i class="ti ti-arrow-left"></i>
        </a>
        <h1 class="loan-header-title">@yield('header_title', 'Konfirmasi Peminjaman')</h1>
    </div>
    <a href="{{ route('home') }}" class="loan-header-brand">SIPusDiGi</a>
</header>

<main class="loan-main">
    @yield('content')
</main>

@include('components.member-footer')

@stack('scripts')
</body>
</html>
