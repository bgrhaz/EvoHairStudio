{{-- Layout khusus landing page: sengaja tidak memuat app.css / Materio agar gayanya tidak saling menimpa. --}}
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'DIMENSI EVO HAIR STUDIO')</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700&family=Poppins:wght@700&display=swap" rel="stylesheet">
  @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>

<body class="lp">
  @yield('content')
</body>

</html>
