@extends('layouts.app')

@section('title', 'Unduh App')
@section('description', 'Aplikasi TokCoffee segera hadir. Pesan kopi, pantau promo, dan lewati antrean.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/downloadapp.css') }}">
@endpush

@php
    $steps = [
        'Daftar akun TokCoffee',
        'Pilih minuman yang kamu mau',
        'Atur spesifikasi minumannya',
        'Ambil kopimu di outlet pilihan',
        'Atau minta diantar ke lokasimu',
        'Nikmati kopi tanpa ribet',
    ];
@endphp

@section('content')
<section class="container app-hero">
    <div>
        <span class="sticker sticker--taro">Segera hadir</span>
        <h1>Kopi di ujung jarimu.</h1>
        <p>Pesan kopi premium, cek promo eksklusif, dan lewati antrean langsung dari aplikasi.</p>

        @guest
            <a href="{{ route('register') }}" class="btn">Kabari saya saat rilis <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        @endguest
        @auth
            <a href="{{ route('profile.edit') }}" class="btn">Lengkapi profilku <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        @endauth

        <div class="stores" aria-label="Toko aplikasi (belum tersedia)">
            <span class="store"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play (segera)" height="48"></span>
            <span class="store"><img src="{{ asset('img/appstore.png') }}" alt="App Store (segera)" height="48"></span>
            <small>Belum bisa diunduh.</small>
        </div>
    </div>

    <div class="phone-wrap">
        <img class="mockup" src="{{ asset('img/app/mockup.webp') }}" alt="Tampilan aplikasi TokCoffee" width="640" height="1138">
    </div>
</section>

<section class="container section" style="padding-top:24px">
    <div class="section__head">
        <h2>Pesan dalam enam langkah.</h2>
        <p>Klik langkahnya untuk melihat tampilan di aplikasi.</p>
    </div>

    <div class="howto">
        <ol class="steps">
            @foreach ($steps as $n => $text)
                <li>
                    <button type="button" class="step" data-step="{{ $n + 1 }}" aria-pressed="{{ $n === 0 ? 'true' : 'false' }}">
                        <span class="step__n">{{ $n + 1 }}</span>{{ $text }}
                    </button>
                </li>
            @endforeach
        </ol>

        <div class="phone-wrap">
            <div class="phone">
                <img id="step-img" data-base="{{ asset('img/app') }}" src="{{ asset('img/app/step1.webp') }}" alt="Layar aplikasi untuk langkah 1" width="540" height="960">
            </div>
        </div>
    </div>
</section>
@endsection
