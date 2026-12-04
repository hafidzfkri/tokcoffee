@extends('layouts.app')

@section('title', 'Profil saya')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@php
    $shownName = old('name', $profile->name ?? auth()->user()->name);
@endphp

@section('content')
<section class="container profile">

    {{-- Kartu member --}}
    <aside class="member" aria-label="Kartu member">
        <div class="member__top">
            <img src="{{ asset('img/logo-cream.png') }}" alt="tokcoffee" width="100" height="26">
            <span class="sticker sticker--mustard" style="color:var(--ink)">Sobat kalcer</span>
        </div>
        <div>
            <span class="member__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($shownName, 0, 1)) }}</span>
        </div>
        <div>
            <h2>{{ $shownName }}</h2>
            <dl>
                <dt>Email</dt><dd>{{ auth()->user()->email }}</dd>
                <dt>Telepon</dt><dd>{{ $profile->phone ?? '—' }}</dd>
                <dt>Lahir</dt><dd>{{ $profile->birth_date ?? '—' }}</dd>
            </dl>
        </div>
    </aside>

    {{-- Form --}}
    <div class="pform">
        <h1>Profil saya</h1>
        <p class="pform__lead">Lengkapi datamu supaya nanti gampang pas pesan lewat aplikasi.</p>

        @if (session('success'))
            <div class="alert alert--ok" role="status">
                <svg class="i" aria-hidden="true"><use href="#i-check"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" data-loading="Menyimpan…">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Nama</label>
                <input class="input" id="name" name="name" type="text" value="{{ old('name', $profile->name ?? '') }}"
                       placeholder="Nama lengkap" autocomplete="name" required
                       @error('name') aria-invalid="true" @enderror>
                @error('name')
                    <p class="error"><svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>{{ $message }}</p>
                @enderror
            </div>

            <fieldset class="field" style="border:0;padding:0;min-width:0">
                <legend style="font-weight:700;font-size:.95rem;margin-bottom:6px">Jenis kelamin</legend>
                <div class="choice">
                    <label>
                        <input type="radio" name="gender" value="Laki-laki" required @if (old('gender', $profile->gender ?? '') === 'Laki-laki') checked @endif>
                        <span>Laki-laki</span>
                    </label>
                    <label>
                        <input type="radio" name="gender" value="Perempuan" @if (old('gender', $profile->gender ?? '') === 'Perempuan') checked @endif>
                        <span>Perempuan</span>
                    </label>
                </div>
                @error('gender')
                    <p class="error"><svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="field">
                <label for="birth_date">Tanggal lahir</label>
                <input class="input" id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', $profile->birth_date ?? '') }}" required
                       @error('birth_date') aria-invalid="true" @enderror>
                @error('birth_date')
                    <p class="error"><svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="phone">Nomor telepon</label>
                <input class="input" id="phone" name="phone" type="tel" value="{{ old('phone', $profile->phone ?? '') }}"
                       placeholder="08xxxxxxxxxx" autocomplete="tel" inputmode="tel" required
                       @error('phone') aria-invalid="true" @enderror>
                @error('phone')
                    <p class="error"><svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-block">
                <svg class="i" aria-hidden="true"><use href="#i-check"/></svg> Simpan perubahan
            </button>
        </form>
    </div>
</section>
@endsection
