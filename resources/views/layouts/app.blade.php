<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Berita') · SMP Muhammadiyah 6 PLUS Surakarta</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>
  <header class="navbar">
    <div class="wrap">
      <a href="{{ route('berita.index') }}" class="brand">
        <img class="brand-logo" src="{{ asset('assets/logo-smp6.png') }}" alt="Logo SMP Muhammadiyah 6 Surakarta">
        <div><div class="brand-name">SMP Muhammadiyah 6</div><div class="brand-sub">SURAKARTA</div></div>
      </a>
      <nav class="nav-menu">
        <a href="{{ route('berita.index') }}" class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}">Artikel</a>
      </nav>
    </div>
  </header>

  <main class="ap">
    <div class="wrap">
      @yield('content')
    </div>
  </main>

  <footer class="footer">
    <div class="wrap">
      <div>&copy; {{ date('Y') }} SMP Muhammadiyah 6 PLUS Surakarta</div>
    </div>
  </footer>
</body>
</html>
