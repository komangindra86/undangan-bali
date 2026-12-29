@extends('site.layout')

@php
    use App\Support\SiteLinks;

    $visit = 'kata-'.$page;
    $orderUrl = SiteLinks::whatsapp(SiteLinks::orderMessage($ceremony['name']));
    $breadcrumbs = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => SiteLinks::canonical()],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Undangan '.$ceremony['name'], 'item' => SiteLinks::canonical('undangan/'.$wording['ceremony'])],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Contoh kata-kata'],
        ],
    ];
@endphp

@section('title', $wording['title'])
@section('description', $wording['description'])
@section('path', 'contoh-undangan/'.$page)
@section('page', $visit)
@section('og', $wording['ceremony'])

@section('head')
    <script type="application/ld+json">{!! json_encode($breadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
    <section class="page-top">
        <div class="shell">
            <nav class="crumbs" aria-label="Lokasi halaman"><a href="{{ route('landing') }}">Beranda</a> / <a href="{{ route('site.ceremony', $wording['ceremony']) }}">Undangan {{ $ceremony['name'] }}</a> / <span>Contoh kata-kata</span></nav>
            <h1 class="display">{{ $wording['heading'] }}</h1>
            <p>{{ $wording['lead'] }}</p>
        </div>
    </section>

    <section class="section section-cream wording">
        <div class="shell">
            <nav class="wording-index" aria-label="Daftar contoh">
                <h2>Pilih contoh</h2>
                <ol>
                    @foreach ($texts as $number => $item)
                        <li><a href="#contoh-{{ $number + 1 }}">{{ $item['title'] }}</a></li>
                    @endforeach
                </ol>
            </nav>
            <div class="wording-list">
                @foreach ($texts as $number => $item)
                    <article id="contoh-{{ $number + 1 }}">
                        <h2 class="display">{{ $item['title'] }}</h2>
                        <p>{{ $item['note'] }}</p>
                        @include('site.sample-text', ['text' => $item['text']])
                    </article>
                @endforeach
                <article>
                    <h2 class="display">Yang perlu ditulis di undangan</h2>
                    <ul class="ticks">
                        @foreach ($wording['parts'] as $part)
                            <li>{{ $part }}</li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <section class="designs-section">
        <div class="shell">
            <div class="designs-heading">
                <h2 class="display">Jadikan undangan digital</h2>
                <a href="{{ route('site.ceremony', $wording['ceremony']) }}">Semua desain {{ $ceremony['name'] }}</a>
            </div>
            <p class="designs-lead">Pilih desainnya, isi nama, tanggal, dan foto, lalu bagikan tautannya lewat WhatsApp. Desain gratis dibuat di aplikasi Android.</p>
            <div class="designs">
                @foreach ($templates as $template)
                    @include('site.template-card', ['template' => $template, 'ceremony' => $ceremony['name'], 'page' => $visit])
                @endforeach
            </div>
            @if ($orderUrl)
                <p class="designs-lead">Tidak sempat membuat sendiri? <a href="{{ $orderUrl }}" data-klik="whatsapp" target="_blank" rel="noopener noreferrer">Pesan lewat WhatsApp, mulai {{ SiteLinks::priceFrom() }}</a>.</p>
            @endif
        </div>
    </section>

    <section class="section">
        <div class="shell questions">
            <h2 class="display">Yang sering ditanyakan</h2>
            @foreach ($wording['faq'] as $question => $answer)
                <details @if ($loop->first) open @endif>
                    <summary>{{ $question }}</summary>
                    <p>{{ $answer }}</p>
                </details>
            @endforeach
        </div>
    </section>

    <section class="others">
        <div class="shell">
            <h2 class="display">Contoh kata-kata lainnya</h2>
            <div class="other-links">
                @foreach ($others as $slug => $other)
                    <a href="{{ route('site.wording', $slug) }}">Undangan {{ $other['name'] }}</a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
