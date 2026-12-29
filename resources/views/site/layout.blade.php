<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'SMP Muhammadiyah 6 PLUS Surakarta')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/home.css" />
  @stack('head')
</head>
<body>
  @include('site._header')
  @yield('content')
  @include('site._footer')
  @include('site._scripts')
  @stack('scripts')
</body>
</html>
