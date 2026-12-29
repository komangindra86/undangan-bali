@extends('site.layout')

@php
    use App\Support\SiteLinks;

    $name = $ceremony['name'];
    $orderUrl = SiteLinks::whatsapp(SiteLinks::orderMessage($name));
    $breadcrumbs = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => SiteLinks::canonical()],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Template', 'item' => SiteLinks::canonical('template')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Undangan '.$name],
        ],
    ];
@endphp

@section('title', $ceremony['title'])
@section('description', $ceremony['description'])
@section('path', 'undangan/'.$page)
@section('page', $page)
@section('og', $page)

@section('head')
    <script type="application/ld+json">{!! json_encode($breadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
    <section class="page-top">
        <div class="shell">
            <nav class="crumbs" aria-label="Lokasi halaman"><a href="{{ route('landing') }}">Beranda</a> / <a href="{{ route('site.catalogue') }}">Template</a> / <span>{{ $name }}</span></nav>
            <h1 class="display">{{ $ceremony['heading'] }}</h1>
            <p>{{ $ceremony['lead'] }}</p>
            <div class="hero-actions">
                <a class="button button-primary not-apple" href="{{ SiteLinks::play($page) }}" data-klik="aplikasi" target="_blank" rel="noopener noreferrer">Buat gratis di aplikasi</a>
                @if ($orderUrl)
                    <a class="button button-secondary" href="{{ $orderUrl }}" data-klik="whatsapp" target="_blank" rel="noopener noreferrer">Pesan via WhatsApp, mulai {{ SiteLinks::priceFrom() }}</a>
                @endif
            </div>
            <p class="only-apple apple-note">Aplikasi kami baru tersedia untuk Android. Dari iPhone atau iPad, undangan bisa dipesan lewat WhatsApp.</p>
        </div>
    </section>

    <section class="designs-section">
        <div class="shell">
            <div class="designs-heading"><h2 class="display">Pilihan desain</h2></div>
            <div class="designs">
                @foreach ($templates as $template)
                    @include('site.template-card', ['template' => $template, 'ceremony' => $name, 'page' => $page])
                @endforeach
                @include('site.order-card', ['ceremony' => $name])
            </div>
        </div>
    </section>

    <section class="section section-cream">
        <div class="shell info-grid">
            <div>
                <h2 class="display">Isi undangan</h2>
                @if ($meaning)
                    <p>{{ $meaning }}</p>
                @endif
                <ul class="ticks">
                    @foreach ($ceremony['contents'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2 class="display">Contoh kata-kata undangan</h2>
                <p>Boleh disalin dan disesuaikan dengan acaramu.</p>
                @include('site.sample-text', ['text' => $ceremony['sample']])
                @if ($wording)
                    <p class="sample-more"><a href="{{ route('site.wording', $wording) }}">Lihat versi WhatsApp, bahasa Bali, dan ucapan selamat</a></p>
                @endif
            </div>
        </div>
    </section>

    <section class="section">
        <div class="shell questions">
            <h2 class="display">Yang sering ditanyakan</h2>
            <details open>
                <summary>Apakah benar gratis?</summary>
                <p>Ya. Desain bertanda "Gratis di Android" bisa dibuat dan dibagikan tanpa biaya lewat aplikasi Android. Yang berbayar adalah desain premium dan undangan yang kami kerjakan untukmu, mulai {{ SiteLinks::priceFrom() }}.</p>
            </details>
            <details>
                <summary>Bagaimana cara membagikannya?</summary>
                <p>Undangan berupa tautan. Kirim lewat WhatsApp atau media sosial, dan nama tamu bisa ditulis di tiap tautan. Tamu membukanya di browser tanpa memasang aplikasi.</p>
            </details>
            <details>
                <summary>Berapa lama undangan bisa dibuka?</summary>
                <p>Sampai 30 hari setelah tanggal acara.</p>
            </details>
            <details>
                <summary>Bisa dari iPhone?</summary>
                <p>Tamu bisa membuka undangan dari ponsel apa pun. Untuk membuatnya sendiri dibutuhkan ponsel Android; dari iPhone, undangan bisa dipesan lewat WhatsApp.</p>
            </details>
        </div>
    </section>

    <section class="others">
        <div class="shell">
            <h2 class="display">Undangan untuk upacara lain</h2>
            <div class="other-links">
                @foreach ($others as $slug => $other)
                    <a href="{{ route('site.ceremony', $slug) }}">Undangan {{ $other['name'] }}</a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
