@extends('layouts.app')

@section('title', 'Kontak')
@section('description', 'Hubungi TokCoffee untuk pertanyaan, kemitraan, atau hubungan investor.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/contactus.css') }}">
@endpush

@php
    // user login: nama & email terisi otomatis
    $prefill = auth()->check() ? ['name' => auth()->user()->name, 'email' => auth()->user()->email] : [];
    // field: [name, label, type, wajib?, autocomplete]
    $tabs = [
        [
            'id' => 'pertanyaan', 'tab' => 'Pertanyaan', 'title' => 'Ada yang mau ditanyakan?',
            'text' => 'Kalau punya pertanyaan atau kekhawatiran, isi formulir ini dan kami balas secepatnya.',
            'email' => 'hellotokcoffee@gmail.com', 'action' => 'https://formspree.io/f/xqaqwkva', 'send' => 'Kirim pesan',
            'fields' => [
                ['name', 'Nama', 'text', 1, 'name'],
                ['email', 'Email', 'email', 1, 'email'],
                ['phone', 'No HP', 'tel', 1, 'tel'],
                ['message', 'Pesan', 'textarea', 1, 'off'],
            ],
        ],
        [
            'id' => 'kemitraan', 'tab' => 'Kemitraan', 'title' => 'Tertarik bermitra?',
            'text' => 'Hubungi tim kami untuk kolaborasi bisnis. Ceritakan singkat idemu atau lampirkan proposal.',
            'email' => 'kemitraantokcoffee@gmail.com', 'action' => 'https://formspree.io/f/mnndlqek', 'send' => 'Kirim proposal',
            'fields' => [
                ['company_name', 'Nama perusahaan', 'text', 1, 'organization'],
                ['email', 'Email', 'email', 1, 'email'],
                ['phone', 'Kontak', 'tel', 1, 'tel'],
                ['message', 'Proposal / pesan', 'textarea', 1, 'off'],
            ],
        ],
        [
            'id' => 'investor', 'tab' => 'Hubungan Investor', 'title' => 'Investasi & laporan keuangan',
            'text' => 'Untuk pertanyaan investasi atau laporan keuangan, hubungi tim investor kami.',
            'email' => 'investortokcoffee@gmail.com', 'action' => 'https://formspree.io/f/xjkwjvnn', 'send' => 'Kirim pesan',
            'fields' => [
                ['name', 'Nama', 'text', 1, 'name'],
                ['email', 'Email', 'email', 1, 'email'],
                ['company', 'Perusahaan', 'text', 0, 'organization'],
                ['message', 'Pesan', 'textarea', 1, 'off'],
            ],
        ],
    ];
@endphp

@section('content')
<section class="container page-hero">
    <h1>Ngobrol sama kami.</h1>
    <p>Pilih topiknya, tulis pesanmu, dan tim yang tepat akan membalas.</p>
</section>

<section class="container">
    <div class="tabs" role="tablist" aria-label="Topik kontak">
        @foreach ($tabs as $i => $t)
            <button type="button" role="tab" id="tab-{{ $t['id'] }}" aria-controls="panel-{{ $t['id'] }}"
                    aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? '0' : '-1' }}">{{ $t['tab'] }}</button>
        @endforeach
    </div>

    @foreach ($tabs as $i => $t)
        <div class="panel" id="panel-{{ $t['id'] }}" role="tabpanel" aria-labelledby="tab-{{ $t['id'] }}" data-tone="{{ $i + 1 }}" @if ($i !== 0) hidden @endif>
            <div class="info">
                <h2>{{ $t['title'] }}</h2>
                <p>{{ $t['text'] }}</p>
                <ul>
                    <li><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg><a href="tel:+6285177889900">0851-7788-9900</a></li>
                    <li><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg><a href="mailto:{{ $t['email'] }}">{{ $t['email'] }}</a></li>
                    <li><svg class="i" aria-hidden="true"><use href="#i-pin"/></svg><span>Gedung Pixel Prime, Lantai 7, Ruang 707</span></li>
                </ul>
            </div>

            <form class="cform" action="{{ $t['action'] }}" method="POST" data-formspree>
                @foreach ($t['fields'] as [$name, $label, $type, $required, $auto])
                    <div class="field">
                        <label for="{{ $t['id'] }}-{{ $name }}">{{ $label }} @if (! $required)<span class="opt">(opsional)</span>@endif</label>
                        @if ($type === 'textarea')
                            <textarea class="input" id="{{ $t['id'] }}-{{ $name }}" name="{{ $name }}" rows="5" @if ($required) required @endif></textarea>
                        @else
                            <input class="input" id="{{ $t['id'] }}-{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $auto }}" value="{{ $prefill[$name] ?? '' }}" @if ($required) required @endif>
                        @endif
                    </div>
                @endforeach

                <button type="submit" class="btn btn-block">
                    <svg class="i" aria-hidden="true"><use href="#i-send"/></svg> {{ $t['send'] }}
                </button>
                <div class="form-status" role="status" aria-live="polite"></div>
            </form>
        </div>
    @endforeach
</section>
@endsection
