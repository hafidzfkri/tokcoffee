@extends('layouts.app')

@section('title', 'TokCoffee')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@php
    $menu = collect(config('menu'))->keyBy('slug');
    // 6 menu andalan di bento (urutan = posisi kartu)
    $bento = ['americano', 'matcha-latte', 'hazelnut-latte', 'houjicha-latte', 'butter-croissant', 'potato-stick'];
    // rekomendasi "pilih sesuai mood"
    $moods = [
        ['Butuh melek',     'americano'],
        ['Pengen santai',   'houjicha-latte'],
        ['Lagi manis-manis','taro-latte'],
        ['Perut kosong',    'chicken-teriyaki-burger'],
    ];
@endphp

@section('content')

{{-- ============ HERO (tamu) ============ --}}
@auth
@php
    $user = auth()->user();
    $p = $user->profile;
    $shown = filled($p?->name) ? $p->name : $user->name;
    $first = explode(' ', trim($shown))[0];
    $checks = [
        ['Nama', filled($p?->name)],
        ['Jenis kelamin', filled($p?->gender)],
        ['Tanggal lahir', filled($p?->birth_date)],
        ['Nomor telepon', filled($p?->phone)],
    ];
    $done = filled($p?->name) + filled($p?->gender) + filled($p?->birth_date) + filled($p?->phone);
    $birthday = filled($p?->birth_date) && substr($p->birth_date, 5) === date('m-d');
@endphp

{{-- ============ DASHBOARD (khusus yang sudah login) ============ --}}
<section class="container dash">
    <div>
        @if ($birthday)
            <span class="sticker sticker--velvet dash__badge">Selamat ulang tahun!</span>
        @else
            <span class="sticker sticker--matcha dash__badge">Sobat kalcer</span>
        @endif

        <h1><span data-greet>Halo</span>, {{ $first }}.</h1>
        <p class="dash__lead">
            @if ($done < 4)
                Lengkapi profilmu dulu, biar nanti pesan lewat aplikasi tinggal klik.
            @else
                Profilmu sudah lengkap. Tinggal pilih kopinya.
            @endif
        </p>

        <div class="progress" aria-label="Kelengkapan profil">
            <div class="progress__head">
                <strong>Kelengkapan profil</strong>
                <span>{{ $done }} dari 4</span>
            </div>
            <div class="meter__bar progress__bar" role="progressbar" aria-valuemin="0" aria-valuemax="4" aria-valuenow="{{ $done }}">
                @foreach (range(1, 4) as $n)
                    <span @if ($n <= $done) class="on" @endif></span>
                @endforeach
            </div>
            <ul class="todo">
                @foreach ($checks as [$label, $ok])
                    <li class="{{ $ok ? 'is-done' : '' }}">
                        <svg class="i" aria-hidden="true"><use href="#i-{{ $ok ? 'check' : 'plus' }}"/></svg>{{ $label }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="hero__cta">
            @if ($done < 4)
                <a href="{{ route('profile.edit') }}" class="btn">Lengkapi profil <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                <a href="{{ route('menu') }}" class="btn btn-light">Lihat menu</a>
            @else
                <a href="{{ route('menu') }}" class="btn">Lihat menu <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                <a href="{{ route('menu') }}?fav=1" class="btn btn-light"><svg class="i" aria-hidden="true"><use href="#i-heart"/></svg> Favoritku</a>
            @endif
        </div>
    </div>

    <aside class="member" aria-label="Kartu member">
        <div class="member__top">
            <img src="{{ asset('img/logo-cream.png') }}" alt="tokcoffee" width="100" height="26">
            <span class="sticker sticker--mustard" style="color:var(--ink)">Member</span>
        </div>
        <span class="member__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($shown, 0, 1)) }}</span>
        <div>
            <h2>{{ $shown }}</h2>
            <dl>
                <dt>Email</dt><dd>{{ $user->email }}</dd>
                <dt>Telepon</dt><dd>{{ filled($p?->phone) ? $p->phone : '—' }}</dd>
                <dt>Lahir</dt><dd>{{ filled($p?->birth_date) ? $p->birth_date : '—' }}</dd>
            </dl>
        </div>
    </aside>
</section>
@endauth

@guest
<section class="container hero">
    <div class="hero__copy">
        <span class="sticker sticker--matcha hero__badge">Coffee shop dari Semarang</span>
        <h1>Nongki kalcer, kopinya wajib bener.</h1>
        <p class="hero__lead">Biji kopi asli Indonesia langsung dari petani lokal, diseduh barista yang peduli sama rasa.</p>
        <div class="hero__cta">
            <a href="{{ route('menu') }}" class="btn">
                Lihat menu <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg>
            </a>
            <a href="{{ route('download') }}" class="btn btn-light">
                <svg class="i" aria-hidden="true"><use href="#i-phone-app"/></svg> Unduh app
            </a>
        </div>
        <div class="hero__proof">
            <span><svg class="i" aria-hidden="true"><use href="#i-check"/></svg> 38 cabang</span>
            <span><svg class="i" aria-hidden="true"><use href="#i-check"/></svg> Biji kopi Grade A</span>
            <span><svg class="i" aria-hidden="true"><use href="#i-check"/></svg> Barista bersertifikat</span>
        </div>
    </div>

    <div class="stage" data-parallax>
        <img class="stage__hands" src="{{ asset('img/hands-cups.webp') }}" alt="Dua tangan mengangkat cup kopi TokCoffee" width="440" height="490">
        <span class="sticker s1">Hot or iced</span>
        <span class="sticker sticker--taro s2">28 menu</span>
        <span class="sticker sticker--white s3" style="background:var(--paper)">Kopi mulai Rp 22.000</span>
    </div>
</section>

@endguest

{{-- ============ MARQUEE ============ --}}
<div class="marquee-wrap" aria-hidden="true">
<div class="marquee">
    <div class="marquee__track">
        @foreach ([1, 2] as $copy)
            <div class="marquee__group">
                @foreach (config('menu') as $m)
                    <span>{{ $m['name'] }}</span>
                    <svg class="i"><use href="#i-coffee"/></svg>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
</div>

{{-- ============ MENU ANDALAN ============ --}}
<section class="container section">
    <div class="section__head">
        <h2>Rasa yang bikin balik lagi.</h2>
        <p>Enam menu yang paling sering jadi pilihan pertama.</p>
    </div>

    <div class="bento">
        @foreach ($bento as $i => $slug)
            <a href="{{ route('menu') }}" class="tile {{ $i === 0 ? 'tile--big' : '' }} {{ $i === 3 ? 'tile--wide' : '' }}">
                <img src="{{ asset('img/menu/' . $slug . '.webp') }}" alt="" loading="lazy" width="640" height="640">
                <span class="tile__info">
                    <span class="tile__name">{{ $menu[$slug]['name'] }}</span>
                    <span class="tile__price">Rp {{ number_format($menu[$slug]['price'], 0, ',', '.') }}</span>
                </span>
            </a>
        @endforeach

        <div class="tile tile--cta tile--wide">
            <strong>Masih ada {{ count(config('menu')) - 6 }} menu lain.</strong>
            <a href="{{ route('menu') }}" class="btn btn-dark btn-sm">Buka semua menu <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
    </div>
</section>

{{-- ============ PILIH SESUAI MOOD ============ --}}
<section class="container section" style="padding-top:0">
    <div class="mood">
        <h2>Lagi pengen yang mana?</h2>

        @foreach ($moods as $n => [$label, $slug])
            <input class="mood__radio" type="radio" name="mood" id="mood-{{ $n + 1 }}" @if ($n === 0) checked @endif>
        @endforeach

        <div class="mood__chips" role="presentation">
            @foreach ($moods as $n => [$label, $slug])
                <label for="mood-{{ $n + 1 }}">{{ $label }}</label>
            @endforeach
        </div>

        <div class="mood__cards" aria-live="polite">
            @foreach ($moods as $n => [$label, $slug])
                <article class="mood__card" data-mood="{{ $n + 1 }}">
                    <img src="{{ asset('img/menu/' . $slug . '.webp') }}" alt="{{ $menu[$slug]['name'] }}" loading="lazy" width="640" height="640">
                    <div>
                        <span class="sticker">{{ $label }}</span>
                        <h3>{{ $menu[$slug]['name'] }}</h3>
                        <p>{{ $menu[$slug]['desc'] }}</p>
                        <div class="mood__row">
                            <span class="mood__price">Rp {{ number_format($menu[$slug]['price'], 0, ',', '.') }}</span>
                            <a href="{{ route('menu') }}" class="btn btn-sm">Lihat di menu</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ NILAI BRAND (tamu saja) ============ --}}
@guest
<section class="container section" style="padding-top:0">
    <div class="section__head">
        <h2>Lebih dari sekadar kopi enak.</h2>
        <p>Tiga hal yang kami pegang sejak cabang pertama.</p>
    </div>

    <div class="values">
        <article class="value">
            <span class="value__icon"><svg class="i" aria-hidden="true"><use href="#i-leaf"/></svg></span>
            <h3>Menghidupkan</h3>
            <p>Biji kopi asli Indonesia dibeli langsung dari petani lokal, tanpa perantara, supaya petani terus berproduksi.</p>
        </article>
        <article class="value">
            <span class="value__icon"><svg class="i" aria-hidden="true"><use href="#i-zap"/></svg></span>
            <h3>Menghubungkan</h3>
            <p>Teknologi dan seni menikmati kopi dipertemukan, untuk kebutuhan kaum urban yang mau praktis tanpa kompromi rasa.</p>
        </article>
        <article class="value">
            <span class="value__icon"><svg class="i" aria-hidden="true"><use href="#i-users"/></svg></span>
            <h3>Memberdayakan</h3>
            <p>Mengembangkan kompetensi barista dan memberi ruang berkarya bagi teman-teman difabel.</p>
        </article>
    </div>

    <div class="facts">
        <div><strong>38</strong><span>cabang di Jawa dan pulau lain</span></div>
        <div><strong>Grade A</strong><span>biji kopi pilihan, dipilih satu-satu</span></div>
        <div><strong>Espresso Lab</strong><span>pusat pelatihan barista kami sendiri</span></div>
    </div>
</section>

@endguest

{{-- ============ FAQ ============ --}}
<section class="container section" style="padding-top:0">
    <div class="faq">
        <div class="section__head" style="margin-bottom:0">
            <h2>Masih penasaran?</h2>
            <p>Jawaban singkat untuk pertanyaan yang paling sering masuk.</p>
        </div>

        <div class="faq__list">
            <details open>
                <summary>Bisa pesan lewat aplikasi?<svg class="i" aria-hidden="true"><use href="#i-plus"/></svg></summary>
                <p>Aplikasinya sedang disiapkan. Daftar akun dulu, nanti pas rilis kamu tinggal masuk dan pesan tanpa antre. <a href="{{ route('download') }}">Lihat kabar aplikasi</a>.</p>
            </details>
            <details>
                <summary>Biji kopinya dari mana?<svg class="i" aria-hidden="true"><use href="#i-plus"/></svg></summary>
                <p>Dari petani lokal Indonesia, dibeli langsung tanpa perantara, lalu disangrai dan dicek kualitasnya oleh certified cupper kami.</p>
            </details>
            <details>
                <summary>Cabang TokCoffee ada di mana saja?<svg class="i" aria-hidden="true"><use href="#i-plus"/></svg></summary>
                <p>Pusatnya di Semarang. Ada 23 cabang di Pulau Jawa dan 15 cabang di pulau lainnya.</p>
            </details>
            <details>
                <summary>Mau buka kemitraan atau jadi investor?<svg class="i" aria-hidden="true"><use href="#i-plus"/></svg></summary>
                <p>Kirim pesan lewat halaman <a href="{{ route('contactus') }}">Kontak</a>, pilih tab Kemitraan atau Hubungan Investor. Tim kami yang balas.</p>
            </details>
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="container">
    <div class="cta">
        <div>
            @guest
                <h2>Gabung jadi sobat kalcer.</h2>
                <p>Daftar gratis, lengkapi profilmu, dan jadi yang pertama tahu pas aplikasi rilis.</p>
                <a href="{{ route('register') }}" class="btn">Buat akun <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
            @endguest
            @auth
                <h2>Akunmu sudah siap.</h2>
                <p>Begitu aplikasinya rilis, kamu tinggal masuk dan pesan. Sementara itu, cek menu dan simpan favoritmu.</p>
                <a href="{{ route('download') }}" class="btn">Lihat kabar aplikasi <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
            @endauth
        </div>
        <div class="cta__pic" aria-hidden="true">
            <img src="{{ asset('img/menu/taro-latte.webp') }}" alt="" loading="lazy" width="320" height="320">
            <span class="sticker sticker--mustard">Nongki kalcer</span>
        </div>
    </div>
</section>

@endsection
