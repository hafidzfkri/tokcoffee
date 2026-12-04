@extends('layouts.app')

@section('title', 'Keranjang')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
@endpush

@section('content')
<section class="container page-hero">
    <h1>Keranjang belanja.</h1>
    <p>Halo, {{ auth()->user()->name }}. Fitur pemesanan langsung sedang disiapkan bersama aplikasi TokCoffee.</p>
</section>

<section class="container" style="padding-bottom:64px;">
    <div class="notice">
        <svg class="i" aria-hidden="true"><use href="#i-coffee"/></svg>
        <p><strong>Keranjang masih kosong.</strong> Jelajahi menu favoritmu sambil menunggu fitur order online rilis.</p>
        <a href="{{ route('menu') }}" class="btn btn-sm">Lihat menu</a>
        <a href="{{ route('order') }}" class="btn btn-sm btn-light">Cek pesanan</a>
    </div>
</section>
@endsection
