@php
    $links = [
        ['home',      'Beranda'],
        ['menu',      'Menu'],
        ['aboutus',   'Cerita Kami'],
        ['contactus', 'Kontak'],
        ['download',  'Unduh App'],
    ];
@endphp

<header class="site-header">
    <div class="nav">
        <a class="nav__logo" href="{{ route('home') }}" aria-label="TokCoffee — ke beranda">
            <img src="{{ asset('img/logo-ink.png') }}" alt="tokcoffee" width="115" height="30">
        </a>

        <ul class="nav__links" id="nav-links">
            @foreach ($links as [$name, $label])
                <li>
                    <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
                </li>
            @endforeach
        </ul>

        <div class="nav__actions">
            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-sm">Daftar</a>
            @endguest

            @auth
                @php
                    $profile = auth()->user()->profile;
                    $missing = 4 - (filled($profile?->name) + filled($profile?->gender) + filled($profile?->birth_date) + filled($profile?->phone));
                @endphp
                <div class="acct">
                    <button type="button" class="acct__btn" id="acct-btn" aria-haspopup="true" aria-expanded="false" aria-controls="acct-menu">
                        <span class="acct__avatar {{ $missing > 0 ? 'has-todo' : '' }}" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="acct__name">{{ auth()->user()->name }}</span>
                    </button>
                    <div class="acct__menu" id="acct-menu" role="menu">
                        <p class="acct__who">{{ auth()->user()->email }}</p>
                        <a href="{{ route('profile.edit') }}" role="menuitem">
                            <svg class="i" aria-hidden="true"><use href="#i-user"/></svg> Profil saya
                            @if ($missing > 0)<span class="acct__todo" title="Data profil belum lengkap">{{ $missing }}</span>@endif
                        </a>
                        <a href="{{ route('menu') }}?fav=1" role="menuitem">
                            <svg class="i" aria-hidden="true"><use href="#i-heart"/></svg> Menu favoritku
                        </a>
                        <hr>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="danger" role="menuitem">
                                <svg class="i" aria-hidden="true"><use href="#i-logout"/></svg> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

            <button type="button" class="nav__burger" id="nav-burger" aria-expanded="false" aria-controls="nav-links" aria-label="Buka menu navigasi">
                <svg class="i bars" aria-hidden="true"><use href="#i-menu"/></svg>
                <svg class="i x" aria-hidden="true"><use href="#i-x"/></svg>
            </button>
        </div>
    </div>
</header>
