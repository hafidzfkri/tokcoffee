<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TokCoffee') · Nongki Kalcer, Kopinya Wajib Bener</title>
    <meta name="description" content="@yield('description', 'TokCoffee — coffee shop dari Semarang. Kopi dari petani lokal, menu kekinian, dan tempat nongkrong yang asik.')">
    <meta name="theme-color" content="#fbf5e9">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    {{-- Font: Bricolage Grotesque (judul) + Figtree (isi) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    @stack('styles')
</head>
<body class="@yield('body-class')">
    @include('partials.icons')
    <a class="skip-link" href="#main">Lewati ke konten utama</a>

    @include('partials.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    <script defer src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
