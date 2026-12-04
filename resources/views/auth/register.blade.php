@extends('layouts.auth')

@section('title', 'Daftar')
@section('quote', 'Satu akun, semua nongki.')
@section('quote-sub', 'Simpan profilmu sekarang, biar pas aplikasinya rilis tinggal pesan.')

@section('form')
    <h1>Daftar dulu, sobat kalcer.</h1>
    <p class="auth__lead">Cukup tiga isian. Setelah itu kamu langsung masuk dan bisa lengkapi profil.</p>

    <form class="auth__form" method="POST" action="{{ route('register') }}" data-loading="Membuat akunmu…" novalidate>
        @csrf

        <div class="field">
            <label for="name">Nama lengkap</label>
            <div class="input-wrap">
                <svg class="i lead" aria-hidden="true"><use href="#i-user"/></svg>
                <input class="input" id="name" name="name" type="text" value="{{ old('name') }}"
                       placeholder="Contoh: Sari Wulandari" autocomplete="name" required
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            </div>
            @error('name')
                <p class="error" id="name-error"><svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <div class="input-wrap">
                <svg class="i lead" aria-hidden="true"><use href="#i-mail"/></svg>
                <input class="input" id="email" name="email" type="email" value="{{ old('email') }}"
                       placeholder="kamu@email.com" autocomplete="email" inputmode="email" required
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email')
                <p class="error" id="email-error"><svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <div class="input-wrap">
                <svg class="i lead" aria-hidden="true"><use href="#i-lock"/></svg>
                <input class="input" id="password" name="password" type="password"
                       placeholder="Minimal 6 karakter" autocomplete="new-password" minlength="6" required
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button type="button" class="input-toggle" data-toggle-password="password" aria-pressed="false" aria-label="Tampilkan password">
                    <svg class="i eye" aria-hidden="true"><use href="#i-eye"/></svg>
                    <svg class="i eye-off" aria-hidden="true"><use href="#i-eye-off"/></svg>
                </button>
            </div>
            <div class="meter" data-strength="password" data-level="0">
                <div class="meter__bar"><span></span><span></span><span></span><span></span></div>
                <span class="meter__label" aria-live="polite">Minimal 6 karakter</span>
            </div>
            @error('password')
                <p class="error" id="password-error"><svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-block">
            <svg class="i" aria-hidden="true"><use href="#i-coffee"/></svg> Buat akun
        </button>
    </form>

    <p class="auth__legal">
        Dengan mendaftar, kamu setuju dengan <a href="{{ url('/') }}">Syarat &amp; Ketentuan</a>
        dan <a href="{{ url('/') }}">Kebijakan Privasi</a> kami.
    </p>

    <p class="auth__switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
@endsection
