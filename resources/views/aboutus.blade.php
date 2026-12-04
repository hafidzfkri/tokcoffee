@extends('layouts.app')

@section('title', 'Cerita Kami')
@section('description', 'Cerita TokCoffee: dari petani lokal, barista, sampai orang-orang di balik merek.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/aboutus.css') }}">
@endpush

@php
    $expertise = [
        ['Processing Facilities', 'Roasting House'],
        ['Industry Network', 'Indonesian Coffee Specialty Association, National Coffee Judges'],
        ['Everything Start from The Root', 'Carefully Selected Grade A Coffee Beans'],
        ['Training Center', 'Espresso Lab Barista Training Center'],
        ['Quality Control', 'Certified Cupper'],
    ];
    $people = [
        ['Muhammad', 'Co-Founder & Head of Coffee', 'Mantan barista profesional yang pernah bekerja di Melbourne, Muhammad membawa ilmu roasting dan brewing internasional ke dalam setiap cangkir kopi kami. Ia bertanggung jawab atas pemilihan biji, kemitraan dengan petani lokal, dan menjaga kualitas rasa.'],
        ['Hafidz', 'Co-Founder & Brand Strategist', 'Lulusan desain komunikasi visual, Hafidz adalah otak di balik identitas visual dan nuansa hangat TokCoffee. Ia percaya bahwa kopi bukan sekadar minuman, tapi pengalaman, mulai dari logo, interior, hingga kampanye media sosial.'],
        ['Hazimulfikri', 'Product Innovator', 'Penggemar eksperimen rasa dan alumni jurusan Teknologi Pangan. Fikri adalah pencipta menu-menu unik seperti Kopi Gula Aren Pandan dan Latte Susu Jahe. Ia menggabungkan cita rasa lokal dengan sentuhan modern.'],
    ];
@endphp

@section('content')
<section class="container page-hero">
    <h1>Dari biji kopi sampai jadi cerita.</h1>
    <p>Sobat kalcer, ini kami: coffee shop dari Semarang yang mau kopi enak bisa dinikmati siapa saja.</p>
</section>

{{-- Cerita --}}
<section class="container section" style="padding-top:24px">
    <div class="story">
        <div class="story__text">
            <h2>Awal mula kami.</h2>
            <p>Tokcoffee adalah coffee shop yang berpusat di kota Semarang yang terdapat 23 cabang di pulau Jawa dan 15 cabang di pulau lainnya. Muhammad Hafidz Hazimulfikri, kerap disapa Fikri, adalah owner Tokcoffee yang didirikan pada bulan Juni 2028 di Kota Atlas.</p>
            <p>Fikri bercerita kalau dia mendirikan coffee shop ini karena dia sendiri anak gen Z banget yang sangat kalcer dan suka minum kopi, terutama americano 2 shot yang bisa bikin stres hilang sekejap.</p>
            <div class="story__stats">
                <span class="sticker sticker--matcha">23 cabang di Jawa</span>
                <span class="sticker sticker--taro">15 cabang di pulau lain</span>
            </div>
        </div>

        <div class="gallery">
            @foreach (range(1, 8) as $n)
                <figure><img src="{{ asset('img/about/gallery-' . $n . '.webp') }}" alt="Suasana TokCoffee {{ $n }}" loading="lazy" width="640" height="1100"></figure>
            @endforeach
        </div>
    </div>
</section>

{{-- Nilai --}}
<section class="container section" style="padding-top:0">
    <div class="section__head"><h2>Yang kami perjuangkan.</h2></div>
    <div class="values">
        <article class="value">
            <span class="value__icon"><svg class="i" aria-hidden="true"><use href="#i-leaf"/></svg></span>
            <h3>Menghidupkan</h3>
            <p>Menggunakan biji kopi asli Indonesia yang diambil langsung dari petani lokal, tanpa syarat, tanpa perantara, dengan tujuan “menghidupkan” petani untuk terus memproduksi bahan baku berkualitas dunia.</p>
        </article>
        <article class="value">
            <span class="value__icon"><svg class="i" aria-hidden="true"><use href="#i-zap"/></svg></span>
            <h3>Menghubungkan</h3>
            <p>Menghubungkan inovasi teknologi dengan seni menikmati kopi guna menjawab kebutuhan kaum urban akan pelayanan yang praktis dan jaminan kualitas rasa.</p>
        </article>
        <article class="value">
            <span class="value__icon"><svg class="i" aria-hidden="true"><use href="#i-users"/></svg></span>
            <h3>Memberdayakan</h3>
            <p>Mengembangkan kompetensi profesi barista, dari sisi pengetahuan dan kemampuan teknik, serta memberdayakan difabel untuk berkarya.</p>
        </article>
    </div>
</section>

{{-- Keahlian --}}
<section class="container section" style="padding-top:0">
    <div class="section__head">
        <h2>Kopi serius, suasananya santai.</h2>
        <p>Dari kebun sampai cangkir, setiap tahap ada yang menjaga.</p>
    </div>
    <div class="expertise">
        @foreach ($expertise as $n => [$title, $sub])
            <article class="xp">
                <img src="{{ asset('img/about/expertise-' . ($n + 1) . '.webp') }}" alt="" loading="lazy" width="640" height="640">
                <div><h3>{{ $title }}</h3><p>{{ $sub }}</p></div>
            </article>
        @endforeach
    </div>
</section>

{{-- Tim --}}
<section class="container section" style="padding-top:0">
    <div class="section__head">
        <h2>Orang-orang di balik merek.</h2>
    </div>
    <div class="people">
        @foreach ($people as $n => [$name, $role, $bio])
            <article class="person">
                <img src="{{ asset('img/about/person-' . ($n + 1) . '.webp') }}" alt="Foto {{ $name }}" loading="lazy" width="720" height="960">
                <div class="person__body">
                    <span class="sticker sticker--mustard" style="justify-self:start">{{ $role }}</span>
                    <h3>{{ $name }}</h3>
                    <p>{{ $bio }}</p>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
