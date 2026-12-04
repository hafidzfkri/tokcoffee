@extends('layouts.app')

@section('title', 'Pesanan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
@endpush

@section('content')
<section class="container page-hero">
    <h1>Pesanan saya.</h1>
    <p>Pantau riwayat dan status pesanan kopi TokCoffee kamu di sini.</p>
</section>

<section class="container" style="padding-bottom:64px;">
    <div class="notice">
        <svg class="i" aria-hidden="true"><use href="#i-phone-app"/></svg>
        <p><strong>Belum ada pesanan aktif.</strong> Fitur pesan tanpa antre akan segera tersedia di aplikasi TokCoffee.</p>
        <a href="{{ route('menu') }}" class="btn btn-sm">Jelajahi menu</a>
        <a href="{{ route('download') }}" class="btn btn-sm btn-light">Info aplikasi</a>
    </div>
</section>
@endsection
