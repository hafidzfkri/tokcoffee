@extends('layouts.app')

@section('title', 'Menu')
@section('description', 'Semua menu TokCoffee: kopi, frappe, non-kopi, dan makanan. Cari dan filter sesuai seleramu.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
@endpush

@php
    $labels = ['coffee' => 'Kopi', 'frappe' => 'Frappe', 'noncoffee' => 'Non-kopi', 'food' => 'Makanan'];
@endphp

@section('content')
<section class="container page-hero">
    <h1>Mau minum apa hari ini?</h1>
    <p>Dari espresso yang pekat sampai frappe yang manis, plus camilan buat nemenin nongkrong.</p>
</section>

<section class="container">
    @guest
        <div class="notice">
            <svg class="i" aria-hidden="true"><use href="#i-heart"/></svg>
            <p><strong>Mau simpan menu favorit?</strong> Masuk dulu, nanti daftar favoritmu tersimpan di perangkat ini.</p>
            <a href="{{ route('login') }}" class="btn btn-sm">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-light">Daftar</a>
        </div>
    @endguest

    <div class="toolbar" role="search">
        <div class="input-wrap">
            <svg class="i lead" aria-hidden="true"><use href="#i-search"/></svg>
            <input class="input" id="menu-search" type="search" placeholder="Cari menu…" aria-label="Cari menu" autocomplete="off">
        </div>
        <div class="chips">
            <button type="button" class="chip" data-cat="all" aria-pressed="true">Semua</button>
            @foreach ($labels as $key => $label)
                <button type="button" class="chip" data-cat="{{ $key }}" aria-pressed="false">{{ $label }}</button>
            @endforeach
            @auth
                <button type="button" class="chip chip--fav" data-cat="fav" aria-pressed="false">
                    <svg class="i" aria-hidden="true"><use href="#i-heart"/></svg> Favoritku <span id="fav-count">0</span>
                </button>
            @endauth
        </div>
        <span class="toolbar__count" id="menu-count" aria-live="polite">{{ count(config('menu')) }} menu</span>
    </div>

    <div class="dishes" id="menu-grid" @auth data-fav-key="tokcoffee:fav:{{ auth()->id() }}" @endauth>
        @foreach (config('menu') as $m)
            <article class="dish" data-cat="{{ $m['cat'] }}" data-slug="{{ $m['slug'] }}" data-name="{{ strtolower($m['name']) }}">
                <div class="dish__photo">
                    <img src="{{ asset('img/menu/' . $m['slug'] . '.webp') }}" alt="{{ $m['name'] }}" loading="lazy" width="640" height="640">
                    <span class="sticker dish__tag">{{ $labels[$m['cat']] }}</span>
                    @auth
                        <button type="button" class="dish__fav" data-fav aria-pressed="false" aria-label="Simpan {{ $m['name'] }} ke favorit">
                            <svg class="i" aria-hidden="true"><use href="#i-heart"/></svg>
                        </button>
                    @endauth
                    @guest
                        <a class="dish__fav" href="{{ route('login') }}" title="Masuk untuk menyimpan favorit" aria-label="Masuk untuk menyimpan {{ $m['name'] }} ke favorit">
                            <svg class="i" aria-hidden="true"><use href="#i-heart"/></svg>
                        </a>
                    @endguest
                </div>
                <div class="dish__body">
                    <h3>{{ $m['name'] }}</h3>
                    <p>{{ $m['desc'] }}</p>
                    <span class="dish__price">Rp {{ number_format($m['price'], 0, ',', '.') }}</span>
                </div>
            </article>
        @endforeach
    </div>

    <div class="empty" id="menu-empty" hidden>
        <h3 id="menu-empty-title">Menu itu belum ada.</h3>
        <p id="menu-empty-text">Coba kata kunci lain, atau tampilkan semua menu lagi.</p>
        <button type="button" class="btn btn-sm" id="menu-reset">Reset pencarian</button>
    </div>
</section>
@endsection
