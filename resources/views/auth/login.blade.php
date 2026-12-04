@extends('layouts.auth')

@section('title', 'Masuk')
@section('quote', 'Kopi favoritmu nungguin.')
@section('quote-sub', 'Masuk ke akun TokCoffee untuk simpan favorit dan kelola profilmu.')

@section('form')
    <h1>Selamat datang kembali.</h1>
    <p class="auth__lead">Masuk dengan email dan password yang sudah kamu daftarkan.</p>

    <form class="auth__form" method="POST" action="{{ route('login') }}" data-loading="Sedang masuk…" novalidate>
        @csrf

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
                       placeholder="Masukkan password" autocomplete="current-password" required
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button type="button" class="input-toggle" data-toggle-password="password" aria-pressed="false" aria-label="Tampilkan password">
                    <svg class="i eye" aria-hidden="true"><use href="#i-eye"/></svg>
                    <svg class="i eye-off" aria-hidden="true"><use href="#i-eye-off"/></svg>
                </button>
            </div>
            @error('password')
                <p class="error" id="password-error"><svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>{{ $message }}</p>
            @enderror
        </div>

        <div class="field" style="display:flex;align-items:center;gap:8px;margin-top:12px;">
            <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--ink);">
            <label for="remember" style="font-weight:600;margin:0;cursor:pointer;">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-block">
            <svg class="i" aria-hidden="true"><use href="#i-coffee"/></svg> Masuk
        </button>
    </form>

    <p class="auth__switch">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
@endsection
