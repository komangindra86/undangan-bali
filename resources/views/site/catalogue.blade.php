@extends('site.layout')

@section('title', 'Template Undangan Digital Bali: Gratis dan Premium | Bali Santih')
@section('description', 'Lihat semua template undangan digital Bali: pernikahan, metatah, otonan, tiga bulanan, dan lainnya. Gratis lewat aplikasi, premium mulai '.\App\Support\SiteLinks::priceFrom().'.')
@section('path', 'template')
@section('page', 'template')

@section('content')
    <section class="page-top">
        <div class="shell">
            <h1 class="display">Template undangan digital Bali</h1>
            <p>Desain gratis dibuat sendiri lewat aplikasi Android. Desain premium dan custom kami yang mengerjakan, mulai {{ \App\Support\SiteLinks::priceFrom() }}.</p>
            <p class="only-apple apple-note">Kamu memakai iPhone atau iPad. Aplikasi kami baru tersedia untuk Android, jadi undanganmu bisa dipesan lewat WhatsApp.</p>
        </div>
    </section>

    <nav class="chips" aria-label="Pilih upacara">
        <div class="shell">
            <button type="button" class="chip" data-pilih="" aria-pressed="true">Semua</button>
            @foreach ($ceremonies as $slug => $ceremony)
                <button type="button" class="chip" data-pilih="{{ $slug }}" aria-pressed="false">{{ $ceremony['name'] }}</button>
            @endforeach
        </div>
    </nav>

    @foreach ($ceremonies as $slug => $ceremony)
        <section class="designs-section" id="{{ $slug }}" data-upacara="{{ $slug }}">
            <div class="shell">
                <div class="designs-heading">
                    <h2 class="display">Undangan {{ $ceremony['name'] }}</h2>
                    <a href="{{ route('site.ceremony', $slug) }}">Tentang undangan {{ mb_strtolower($ceremony['name']) }} <span aria-hidden="true">→</span></a>
                </div>
                <div class="designs">
                    @foreach ($ceremony['templates'] as $template)
                        @include('site.template-card', ['template' => $template, 'ceremony' => $ceremony['name'], 'page' => 'template'])
                    @endforeach
                    @include('site.order-card', ['ceremony' => $ceremony['name']])
                </div>
            </div>
        </section>
    @endforeach
@endsection

@push('scripts')
    <script>
        (() => {
            const chips = [...document.querySelectorAll('[data-pilih]')];
            const sections = [...document.querySelectorAll('[data-upacara]')];
            const choose = (slug) => {
                chips.forEach((chip) => chip.setAttribute('aria-pressed', String(chip.dataset.pilih === slug)));
                sections.forEach((section) => { section.hidden = slug !== '' && section.dataset.upacara !== slug; });
            };
            chips.forEach((chip) => chip.addEventListener('click', () => {
                choose(chip.dataset.pilih);
                history.replaceState(null, '', chip.dataset.pilih ? '#' + chip.dataset.pilih : location.pathname);
                window.scrollTo({ top: document.querySelector('.chips').offsetTop - 74 });
            }));
            const asked = location.hash.slice(1);
            if (sections.some((section) => section.dataset.upacara === asked)) choose(asked);
        })();
    </script>
@endpush
