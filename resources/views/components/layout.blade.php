@props(['title' => null, 'user' => null, 'active' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <meta name="format-detection" content="telephone=no">
    <meta name="description" content="Daftar magang, lengkapi dokumen, absen, dan isi logbook harian di kantor ATR/BPN dalam satu web.">
    <title>{{ $title ? $title.' · SIMAG-BPN' : 'SIMAG-BPN · Sistem Informasi Magang BPN' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/logo.png') }}">
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1">
    <script src="{{ asset('js/app.js') }}?v=1" defer></script>
</head>
<body>
@if ($user)
    <header class="topbar">
        <div class="wrap topbar-in">
            <a class="brand" href="{{ route('beranda') }}">
                <img src="{{ asset('img/logo.png') }}" alt="" width="44" height="44">SIMAG-BPN
            </a>
            <nav class="tabs" aria-label="Menu utama">
                @foreach (['beranda' => 'Beranda', 'pendaftaran' => 'Pendaftaran', 'status' => 'Status Seleksi'] as $name => $label)
                    <a href="{{ route($name) }}" @if ($active === $name) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="account">
                <span class="account-name">{{ $user->name }}</span>
                <form method="post" action="{{ route('keluar') }}">@csrf
                    <button class="btn btn-line btn-sm">Keluar</button>
                </form>
            </div>
        </div>
    </header>
@endif
{{ $slot }}
</body>
</html>
