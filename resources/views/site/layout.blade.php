{{--
    Shell of the public site. Sections: title, description, path (canonical), page (name used when counting visits),
    og (share image name in public/images/og), head (extra tags), content.
--}}
@php
    use App\Support\SiteLinks;

    $page = trim($__env->yieldContent('page'));
    $shareImage = SiteLinks::canonical('images/og/'.trim($__env->yieldContent('og', 'beranda')).'.jpg');
    $canonical = SiteLinks::canonical(trim($__env->yieldContent('path')));
    $orderUrl = SiteLinks::whatsapp(SiteLinks::orderMessage());
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <meta name="description" content="@yield('description')">
    <meta name="theme-color" content="#130f0b">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Undangan Bali Santih">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="@yield('title')">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    @foreach (['css/landing.css', 'css/site.css'] as $stylesheet)
        <link rel="stylesheet" href="{{ asset($stylesheet) }}?v={{ filemtime(public_path($stylesheet)) }}">
    @endforeach
    @if ($orderUrl)
        {{-- The app is Android only: on Apple phones and tablets the page offers an order over WhatsApp instead. --}}
        <script>
            if (/iPhone|iPad|iPod/.test(navigator.userAgent) || (/Macintosh/.test(navigator.userAgent) && navigator.maxTouchPoints > 1)) {
                document.documentElement.classList.add('apple');
            }
        </script>
    @endif
    @yield('head')
</head>
<body>
    <header class="nav-wrap">
        <nav class="nav shell" aria-label="Navigasi utama">
            <a class="brand" href="{{ route('landing') }}" aria-label="Undangan Bali Santih">
                <span class="brand-mark" aria-hidden="true"><span>B</span></span>
                <span class="brand-text">Undangan Bali Santih</span>
            </a>
            <div class="nav-links">
                <a href="{{ route('site.catalogue') }}">Template</a>
                <a href="{{ route('landing') }}#upacara">Upacara</a>
                <a href="{{ route('landing') }}#cara-kerja">Cara kerja</a>
                <a href="{{ route('landing') }}#undangan-custom">Undangan custom</a>
                <a href="{{ route('landing') }}#wedding-gift">Wedding Gift</a>
            </div>
            <a class="nav-cta not-apple" href="{{ SiteLinks::play($page) }}" data-klik="aplikasi" target="_blank" rel="noopener noreferrer">Download aplikasi</a>
            @if ($orderUrl)
                <a class="nav-cta only-apple" href="{{ $orderUrl }}" data-klik="whatsapp" target="_blank" rel="noopener noreferrer">Pesan via WhatsApp</a>
            @endif
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="footer-ceremonies shell">
            <a href="{{ route('site.catalogue') }}">Semua template</a>
            @foreach (config('upacara') as $slug => $ceremony)
                <a href="{{ route('site.ceremony', $slug) }}">Undangan {{ $ceremony['name'] }}</a>
            @endforeach
            @foreach (config('kata_undangan') as $slug => $wording)
                <a href="{{ route('site.wording', $slug) }}">Contoh kata undangan {{ $wording['name'] }}</a>
            @endforeach
        </div>
        <div class="footer-grid shell">
            <span>&copy; {{ date('Y') }} Undangan Bali Santih. Dibuat dengan hangat di Bali.</span>
            <div class="footer-links">
                <a href="{{ route('privacy-policy') }}">Kebijakan Privasi</a>
                <a href="{{ route('terms-of-service') }}">Syarat dan Ketentuan</a>
                <a href="{{ SiteLinks::play($page) }}" data-klik="aplikasi" target="_blank" rel="noopener noreferrer">Google Play</a>
            </div>
        </div>
    </footer>

    <script>
        (() => {
            const token = document.querySelector('meta[name="csrf-token"]').content;
            const count = (action, template) => {
                if (!navigator.sendBeacon) return;
                const data = new FormData();
                data.append('_token', token);
                data.append('action', action);
                data.append('page', @json($page));
                if (template) data.append('template', template);
                navigator.sendBeacon(@json(route('site.event', absolute: false)), data);
            };
            count('lihat');
            const source = { undangan: 'tamu', wariga: 'wariga' }[new URLSearchParams(location.search).get('dari')];
            if (source) count(source);
            document.addEventListener('click', (event) => {
                const link = event.target.closest('[data-klik]');
                if (link) count(link.dataset.klik, link.dataset.template);
            });

            const revealed = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) {
                revealed.forEach((element) => element.classList.add('visible'));
                return;
            }
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            revealed.forEach((element) => observer.observe(element));
        })();
    </script>
    @stack('scripts')
</body>
</html>
