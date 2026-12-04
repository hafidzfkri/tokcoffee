<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · TokCoffee</title>
    <meta name="theme-color" content="#fbf5e9">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth">
    @include('partials.icons')

    <div class="auth__grid">
        <section class="auth__panel">
            <div class="auth__top">
                <a href="{{ route('home') }}" aria-label="TokCoffee — ke beranda">
                    <img src="{{ asset('img/logo-ink.png') }}" alt="tokcoffee" width="115" height="30">
                </a>
                <a class="auth__back" href="{{ route('home') }}">
                    <svg class="i" aria-hidden="true"><use href="#i-arrow-left"/></svg> Beranda
                </a>
            </div>

            <main class="auth__main" id="main">
                @yield('form')
            </main>
        </section>

        <aside class="auth__visual" aria-hidden="true">
            <div class="auth__chips">
                <span class="sticker sticker--matcha">Kopi dari petani lokal</span>
                <span class="sticker">38 cabang</span>
                <span class="sticker sticker--taro">Nongki kalcer</span>
            </div>

            <div class="auth__stage">
                <figure class="snap snap--a">
                    <img src="{{ asset('img/menu/matcha-latte.webp') }}" alt="" width="320" height="352">
                    <figcaption>Matcha Latte <span>Rp 28.000</span></figcaption>
                </figure>
                <figure class="snap snap--b">
                    <img src="{{ asset('img/menu/taro-latte.webp') }}" alt="" width="320" height="352">
                    <figcaption>Taro Latte <span>Rp 20.000</span></figcaption>
                </figure>
                <figure class="snap snap--c">
                    <img src="{{ asset('img/menu/americano.webp') }}" alt="" width="320" height="352">
                    <figcaption>Americano <span>Rp 22.000</span></figcaption>
                </figure>
            </div>

            <p class="auth__quote">
                @yield('quote', 'Nongki kalcer, kopinya wajib bener.')
                <small>@yield('quote-sub')</small>
            </p>
        </aside>
    </div>

    <script defer src="{{ asset('js/app.js') }}"></script>
</body>
</html>
