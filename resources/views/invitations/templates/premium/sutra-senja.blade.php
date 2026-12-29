{{-- Sutra Senja (premium): dusk and silk. Photos fill the whole screen and change as the guest scrolls, names are set very
     large and apart, and a gold thread is drawn down the page from the first word to the last. --}}
@php
    extract(App\Support\PremiumWedding::data($invitation, $isPreview ?? false));

    $photos = $gallery ?: array_values(array_filter([$heroPhoto]));
    // The photo behind a scene, going round the gallery again when it is short.
    $photo = fn (int $index): ?string => $photos ? $photos[$index % count($photos)] : null;
    $scenes = [];
    $scene = function (?string $path) use (&$scenes): int {
        $scenes[] = $path;

        return count($scenes) - 1;
    };

    $names = [$invitation->groom_nickname, $invitation->bride_nickname];
    $nameSize = min(23, round(140 / max(1, ...array_map(mb_strlen(...), $names)), 1));

    $hero = $scene($photo(0));
    $greeting = $scene($photo(1));
    $people = [
        ['who' => 'groom', 'role' => 'Mempelai pria', 'childOf' => 'Putra dari', 'scene' => $scene($groomPhoto)],
        ['who' => 'bride', 'role' => 'Mempelai wanita', 'childOf' => 'Putri dari', 'scene' => $scene($bridePhoto)],
    ];
    $chapters = array_map(fn (array $chapter, int $index) => $chapter + ['scene' => $scene($chapter['photo'] ?: $photo($index + 2))], $story, array_keys($story));
    $event = $scene($photo(count($story) + 2));
    $closing = $scene($photo(0));
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#17100f">
    <title>{{ $isPreview ? 'Preview '.$invitation->template->name : 'Undangan '.$couple }}</title>
    @include('invitations.partials.link-preview')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz@6..96&family=Italiana&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    @include('invitations.templates.premium.parts.base')
    <style>
        :root {
            --ss-night: #17100f;
            --ss-plum: #2c1a1d;
            --ss-ivory: #f5ead8;
            --ss-soft: #d8c8b3;
            --ss-copper: #e0ab72;
            --orn: #e0ab72;
            --mote: #f3c98f;
            --pm-accent: #e0ab72;
            --pm-accent-ink: #4a2c1c;
            --ss-display: Italiana, 'Gilda Display', Georgia, serif;
            /* Italiana draws its 0 and 1 like the letters O and I, so figures have a face of their own. */
            --ss-figure: 'Bodoni Moda', 'Bodoni MT', Georgia, serif;
            --ss-name: min({{ $nameSize }}vw, {{ round($nameSize * 5.2) }}px);
        }
        html { background: #0f0a09; }
        body { background: transparent; color: var(--ss-ivory); font: 300 15px/1.75 Jost, system-ui, -apple-system, 'Segoe UI', sans-serif; }
        .ss-page { background: none; overflow: visible; z-index: 1; }

        /* The stage: every scene's photo waits here, one on top of the other, and fades in for its part of the page. */
        .ss-stage { background: radial-gradient(120% 80% at 50% 12%, #5a3230, var(--ss-plum) 46%, var(--ss-night)); height: 100vh; height: 100lvh; left: 50%; max-width: 520px; overflow: hidden; position: fixed; top: 0; transform: translateX(-50%); width: 100%; z-index: 0; }
        .ss-stage img { height: 100%; inset: 0; object-fit: cover; object-position: 50% 22%; opacity: 0; position: absolute; transform: scale(1.12); transition: opacity 1.3s ease, transform 7s cubic-bezier(.2, .6, .2, 1); width: 100%; }
        .ss-stage img.is-on { opacity: 1; transform: scale(1.01); }
        .ss-stage::before, .ss-stage::after { content: ''; inset: 0; position: absolute; z-index: 1; }
        .ss-stage::before { background: linear-gradient(180deg, rgba(23, 16, 15, .5), rgba(23, 16, 15, 0) 24%, rgba(23, 16, 15, 0) 44%, rgba(23, 16, 15, .9) 92%); }
        .ss-stage::after { background: #1b1211; opacity: var(--dim, .1); transition: opacity 1s ease; }

        /* The gold thread down the left edge, drawn as far as the guest has read. */
        .ss-thread { bottom: 0; left: max(13px, calc(50% - 247px)); pointer-events: none; position: fixed; top: 0; width: 1px; z-index: 2; }
        .ss-thread::before { background: rgba(224, 171, 114, .2); content: ''; inset: 0; position: absolute; }
        .ss-thread i { background: linear-gradient(180deg, rgba(224, 171, 114, 0), var(--ss-copper) 30%, #ffe3b8); height: 100%; inset: 0; position: absolute; transform: scaleY(var(--read, 0)); transform-origin: top; width: 1px; }
        .ss-thread b { background: #ffe9c8; border-radius: 50%; box-shadow: 0 0 14px 4px rgba(243, 201, 143, .75); height: 5px; left: -2px; position: absolute; top: calc(var(--read, 0) * 100% - 3px); width: 5px; }

        .ss-scene { display: flex; flex-direction: column; justify-content: flex-end; min-height: 100vh; min-height: 100svh; padding: 90px 26px 64px 34px; position: relative; }
        .ss .pm-demo { background: rgba(23, 16, 15, .82); border: 0; color: var(--ss-soft); }
        /* A soft dark veil that travels with the words, so they stay readable over a light part of a photo. */
        .ss-veil { position: relative; }
        .ss-veil::before { background: linear-gradient(180deg, rgba(23, 16, 15, 0), rgba(23, 16, 15, .66) 26%, rgba(23, 16, 15, .66) 76%, rgba(23, 16, 15, 0)); content: ''; inset: -70px -26px -70px -34px; position: absolute; z-index: -1; }
        .ss-small { color: var(--ss-copper); font-size: 11px; font-weight: 500; letter-spacing: .3em; line-height: 1.6; margin: 0; text-transform: uppercase; }
        .ss-title { font: 400 clamp(46px, 14vw, 72px)/.98 var(--ss-display); margin: 0; }
        .ss-title span { display: block; }
        .ss-title span + span { padding-left: 15%; }
        .ss-copy { color: var(--ss-soft); margin: 18px 0 0; max-width: 380px; }
        .ss-band { background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='44' height='22'%3E%3Cg fill='none' stroke='%23e0ab72' stroke-width='.9'%3E%3Cpath d='M0 11 11 1l11 10-11 10zM22 11 33 1l11 10-11 10z'/%3E%3C/g%3E%3Cg fill='%23e0ab72'%3E%3Cpath d='M11 6c2 2.600 2 7.400 0 10-2-2.600-2-7.400 0-10M33 6c2 2.600 2 7.400 0 10-2-2.600-2-7.400 0-10'/%3E%3Cpath d='M6 11c2.600-2 7.400-2 10 0-2.600 2-7.400 2-10 0M28 11c2.600-2 7.400-2 10 0-2.600 2-7.400 2-10 0'/%3E%3Ccircle cx='22' cy='3' r='1.200'/%3E%3Ccircle cx='22' cy='19' r='1.200'/%3E%3Ccircle cx='0' cy='3' r='1.200'/%3E%3Ccircle cx='0' cy='19' r='1.200'/%3E%3C/g%3E%3C/svg%3E") repeat-x center / 44px 22px; height: 22px; opacity: .8; }

        .ss-button { align-items: center; background: none; border: 1px solid rgba(245, 234, 216, .5); border-radius: 0; color: var(--ss-ivory); cursor: pointer; display: inline-flex; font: 400 13px/1 Jost, system-ui, sans-serif; gap: 10px; justify-content: center; letter-spacing: .12em; min-height: 50px; padding: 0 24px; text-decoration: none; text-transform: uppercase; transition: background .3s ease, color .3s ease; }
        .ss-button.is-full { background: var(--ss-ivory); border-color: var(--ss-ivory); color: #2a1a16; }
        .ss-button:hover { background: var(--ss-copper); border-color: var(--ss-copper); color: #24150f; }
        .ss-button:focus-visible { outline: 2px solid var(--ss-copper); outline-offset: 4px; }

        /* Names: the first on the left, the second pushed to the right. */
        .ss-names { font: 400 var(--ss-name)/.92 var(--ss-display); margin: 0; text-transform: uppercase; }
        .ss-names span { display: block; overflow-wrap: anywhere; }
        .ss-names span + i + span, .ss-names span:last-child { text-align: right; }
        .ss-names i { color: var(--ss-copper); display: block; font: 400 max(30px, calc(var(--ss-name) * .42))/1 var(--ss-display); text-align: center; }
        .ss-hero { padding-bottom: 46px; }
        /* Runs on past the hero and fades out, so no edge shows when it scrolls. */
        .ss-hero::before { background: linear-gradient(180deg, rgba(23, 16, 15, 0) 30%, rgba(23, 16, 15, .5) 48%, rgba(23, 16, 15, .74) 78%, rgba(23, 16, 15, 0)); content: ''; inset: 0 0 -28vh; position: absolute; z-index: -1; }
        .ss-hero .ss-names { text-shadow: 0 6px 30px rgba(23, 16, 15, .55); }
        .ss-meta { align-items: baseline; display: flex; gap: 14px; justify-content: space-between; margin: 22px 0 18px; }
        .ss-meta p { margin: 0; }
        .ss-guest { color: var(--ss-soft); font-size: 13px; margin: 0 0 18px; }
        .ss-guest strong { color: var(--ss-ivory); display: block; font: 400 24px/1.25 var(--ss-display); overflow-wrap: anywhere; }

        /* The greeting lights up word by word as it is read. */
        .ss-greeting { justify-content: center; min-height: 128vh; }
        .ss-greeting blockquote { font: 400 clamp(29px, 8.400vw, 42px)/1.24 var(--ss-display); margin: 24px 0 0; }
        .ss-greeting blockquote span { transition: opacity .5s ease; }
        .js .ss-greeting blockquote span { opacity: .22; }
        .js .ss-greeting blockquote span.is-lit { opacity: 1; }

        /* Each of the couple has a screen to themselves. */
        .ss-person { min-height: 124vh; padding-bottom: 88px; }
        .ss-person h2 { font: 400 clamp(38px, 11.500vw, 60px)/1.02 var(--ss-display); margin: 12px 0 0; overflow-wrap: anywhere; text-shadow: 0 4px 24px rgba(23, 16, 15, .6); }
        .ss-person p:last-child { color: var(--ss-soft); margin: 16px 0 0; }
        .ss-person p strong { color: var(--ss-ivory); display: block; font-size: 17px; font-weight: 400; }
        .ss-person.is-bride { text-align: right; }
        .ss-letter { color: rgba(224, 171, 114, .26); font: 400 min(74vw, 380px)/.8 var(--ss-display); left: 0; margin: 0; position: absolute; right: 0; text-align: center; top: 18vh; }

        /* Their story: one screen per chapter, numbered very large. */
        .ss-story-head { justify-content: center; min-height: 72vh; }
        .ss-chapter { min-height: 118vh; padding-bottom: 96px; }
        .ss-chapter b { color: transparent; display: block; font: 400 min(38vw, 190px)/.86 var(--ss-figure); margin-left: -4px; -webkit-text-stroke: 1px var(--ss-copper); }
        .ss-chapter h3 { font: 400 36px/1.08 var(--ss-display); margin: 8px 0 0; }

        .ss-event { padding-bottom: 80px; padding-top: 110px; }
        .ss-when { margin: 30px 0 0; position: relative; }
        .ss-padma { left: 50%; margin-left: -190px; opacity: .5; position: absolute; top: calc(50% - 190px); width: 380px; }
        .ss-padma svg { animation: pm-spin 140s linear infinite; display: block; width: 100%; }
        .ss-when strong { display: block; font: 400 min(50vw, 250px)/1 var(--ss-figure); letter-spacing: -.03em; position: relative; text-align: center; }
        .ss-when p { display: flex; font: 400 19px/1.2 var(--ss-figure); justify-content: space-between; margin: 0; position: relative; }
        .ss-count { border-bottom: 1px solid rgba(224, 171, 114, .4); border-top: 1px solid rgba(224, 171, 114, .4); display: grid; grid-template-columns: repeat(4, 1fr); margin: 46px 0 0; padding: 18px 0; text-align: center; }
        .ss-count strong, .ss .ss-count strong.is-tick { display: block; font: 400 30px/1.1 var(--ss-figure); margin-bottom: 5px; }
        .ss-count span { color: var(--ss-soft); font-size: 11px; letter-spacing: .14em; text-transform: uppercase; }
        .ss-place { margin: 40px 0 0; }
        .ss-place h3 { font: 400 32px/1.1 var(--ss-display); margin: 8px 0 0; }
        .ss-place p:not(.ss-small) { color: var(--ss-soft); margin: 8px 0 0; }
        .ss-actions { display: flex; flex-wrap: wrap; gap: 12px; margin: 26px 0 0; }
        .ss-actions .ss-button { flex: 1 1 140px; letter-spacing: .08em; padding: 0 12px; white-space: nowrap; }

        /* Gallery: two columns that slide past each other. */
        .ss-gallery { justify-content: flex-start; padding-bottom: 130px; }
        .ss-columns { display: grid; gap: 12px; grid-template-columns: 1fr 1fr; margin: 44px 0 0; }
        .ss-columns > div { display: grid; gap: 12px; align-content: start; }
        .ss-columns > div + div { margin-top: 74px; }
        .ss-columns img { aspect-ratio: 2 / 3; object-fit: cover; width: 100%; }
        .ss-columns > div:first-child img:nth-child(even), .ss-columns > div:last-child img:nth-child(odd) { aspect-ratio: 4 / 5; }
        .ss-columns.is-single { grid-template-columns: 1fr; }

        .ss-rsvp { --rv-accent: #e0ab72; --rv-body: Jost, system-ui, sans-serif; --rv-card: rgba(44, 28, 28, .78); --rv-display: Italiana, 'Gilda Display', Georgia, serif; --rv-field: rgba(23, 16, 15, .55); --rv-ink: #f5ead8; --rv-line: rgba(224, 171, 114, .36); --rv-muted: #d8c8b3; --rv-on-accent: #24150f; --rv-radius: 4px; --rv-radius-small: 3px; --rv-soft: rgba(224, 171, 114, .16); }
        .ss-rsvp .rv-wishes h3 span { font-family: var(--ss-figure); }
        .ss-rsvp .rv { padding: 30px 20px 10px 34px; }
        .ss-gift .wg-section { padding: 40px 20px 70px 34px; }
        .ss-gift .wg-card { border-radius: 4px; }

        .ss-closing { min-height: 118vh; padding-bottom: 60px; }
        .ss-closing .ss-names { font-size: calc(var(--ss-name) * .62); margin-top: 26px; }
        .ss-closing .ss-names i { font-size: 26px; }
        .ss-closing .ss-button { align-self: flex-start; margin-top: 26px; }
        .ss-credit { color: #b7a48d; font-size: 12px; margin: 34px 0 0; }

        /* The opening cover in the same voice: names apart, low on the photo, and the dusk lifting when it opens. */
        .ss .invitation-opening__content { align-items: stretch; max-width: 520px; padding-left: 34px; padding-right: 26px; text-align: left; }
        .ss .invitation-opening__date { font: 400 12px/1.6 Jost, system-ui, sans-serif; letter-spacing: .24em; margin-top: 18px; }
        .ss .invitation-opening__center { margin-bottom: 26px; margin-top: auto; padding-block: 0; }
        .ss .invitation-opening__label { color: #f0c896; font: 500 11px/1.6 Jost, system-ui, sans-serif; letter-spacing: .3em; margin-bottom: 14px; }
        .ss .invitation-opening__eyebrow { font: 500 11px/1.6 Jost, system-ui, sans-serif; letter-spacing: .3em; }
        .ss .invitation-opening__names { font-size: var(--ss-name); line-height: .92; text-transform: uppercase; }
        .ss .invitation-opening__names span { display: block; overflow-wrap: anywhere; }
        .ss .invitation-opening__names span:last-child { text-align: right; }
        .ss .invitation-opening__names i { color: var(--opening-accent); display: block; font-size: .42em; font-style: normal; line-height: 1; text-align: center; }
        .ss .invitation-opening__guest-label, .ss .invitation-opening__guest, .ss .invitation-opening__hint { text-align: left; }
        .ss .invitation-opening__button { background: var(--ss-ivory); border-radius: 0; font: 500 13px/1 Jost, system-ui, sans-serif; letter-spacing: .12em; text-transform: uppercase; width: 100%; }
        .ss .invitation-opening__shade { background: linear-gradient(180deg, rgba(23, 16, 15, .55), rgba(23, 16, 15, .05) 30%, rgba(23, 16, 15, .58) 52%, rgba(23, 16, 15, .94) 88%), rgba(64, 30, 30, .22); transition: opacity .9s ease; }

        @media (max-height: 640px) {
            .ss-scene { padding-top: 70px; }
            .ss-hero .ss-names, .ss .invitation-opening__names { font-size: calc(var(--ss-name) * .8); }
        }
        @media (prefers-reduced-motion: reduce) {
            .ss-stage img, .ss-stage::after { transition: none; }
            .ss-stage img { transform: none; }
            .js .ss-greeting blockquote span { opacity: 1; }
        }
    </style>
</head>
<body class="ss">
    @include('invitations.partials.opening-cover', [
        'openingTheme' => 'Om Swastyastu',
        'openingImage' => $mediaUrl($heroPhoto ?: $demoPhoto),
        'openingAccent' => '#e0ab72',
        'openingText' => '#f5ead8',
        'openingFont' => "Italiana, 'Gilda Display', Georgia, serif",
        'openingHasMusic' => (bool) ($musicPath && ! $isPreview),
        'openingSplit' => $names,
    ])

    <div class="ss-stage" data-stage aria-hidden="true">
        @foreach ($scenes as $path)
            @if ($path)
                <img alt="" data-layer="{{ $loop->index }}" @if ($loop->first) class="is-on" src="{{ $mediaUrl($path) }}" @else data-src="{{ $mediaUrl($path) }}" @endif>
            @endif
        @endforeach
    </div>
    <div class="ss-thread" aria-hidden="true"><i></i><b></b></div>

    <main class="pm-page ss-page">
        @if ($isPreview)
            <p class="pm-demo">Preview {{ $invitation->template->name }} · Data contoh, bukan undangan asli</p>
        @endif

        <header class="ss-scene ss-hero" data-scene="{{ $hero }}" data-dim=".04">
            <div class="pm-motes" aria-hidden="true">
                @foreach ([[12, 62], [28, 48], [46, 70], [63, 54], [80, 66], [91, 44]] as [$left, $top])
                    <i style="left: {{ $left }}%; top: {{ $top }}%; animation-delay: {{ $loop->index * 0.7 }}s"></i>
                @endforeach
            </div>
            <h1 class="ss-names" aria-label="{{ $couple }}">
                <span data-enter style="--i: 1">{{ $names[0] }}</span><i data-enter style="--i: 2">&amp;</i><span data-enter style="--i: 3">{{ $names[1] }}</span>
            </h1>
            <div class="ss-meta" data-enter style="--i: 4">
                <p class="ss-small">{{ $invitation->event_type }}</p>
                <p class="ss-small">{{ $invitation->event_date->translatedFormat('d F Y') }}</p>
            </div>
            @if ($guest !== '')
                <p class="ss-guest" data-enter style="--i: 5">Kepada Yth.<strong>{{ $guest }}</strong></p>
            @endif
            <div class="ss-band" data-enter style="--i: 6" aria-hidden="true"></div>
        </header>

        <section class="ss-scene ss-greeting" data-scene="{{ $greeting }}" data-at=".6" data-dim=".66" aria-label="Pembuka">
            <p class="ss-small" data-reveal>Om Swastyastu</p>
            <blockquote data-words>
                @foreach (preg_split('/\s+/u', trim($invitation->opening_quote ?: 'Dengan restu keluarga, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dan memberikan doa restu pada hari bahagia kami.')) as $word)<span>{{ $word }}</span> @endforeach
            </blockquote>
        </section>

        @foreach ($people as $person)
            <section class="ss-scene ss-person is-{{ $person['who'] }}" data-scene="{{ $person['scene'] }}" data-dim=".02" aria-label="{{ $person['role'] }}">
                @unless ($scenes[$person['scene']])
                    <p class="ss-letter" aria-hidden="true">{{ mb_substr($invitation->{$person['who'].'_nickname'}, 0, 1) }}</p>
                @endunless
                <div class="ss-veil" data-reveal>
                    <p class="ss-small">{{ $person['role'] }}</p>
                    <h2>{{ $invitation->{$person['who'].'_full_name'} }}</h2>
                    @if ($parents = collect([$invitation->{$person['who'].'_father_name'}, $invitation->{$person['who'].'_mother_name'}])->filter()->implode(' & '))
                        <p>{{ $person['childOf'] }}<strong>{{ $parents }}</strong></p>
                    @endif
                </div>
            </section>
        @endforeach

        @if ($chapters)
            <section aria-label="Kisah kami">
                <div class="ss-scene ss-story-head" data-scene="{{ $chapters[0]['scene'] }}" data-dim=".62">
                    <h2 class="ss-title" data-reveal><span>Kisah</span><span>kami</span></h2>
                </div>
                @foreach ($chapters as $chapter)
                    <article class="ss-scene ss-chapter" data-scene="{{ $chapter['scene'] }}" data-dim=".3">
                        <div class="ss-veil" data-reveal>
                            <b aria-hidden="true">{{ $loop->iteration }}</b>
                            @if ($chapter['when'])<p class="ss-small" style="margin-top: 22px">{{ $chapter['when'] }}</p>@endif
                            <h3>{{ $chapter['title'] }}</h3>
                            @if ($chapter['body'])<p class="ss-copy" style="margin-top: 10px">{{ $chapter['body'] }}</p>@endif
                        </div>
                    </article>
                @endforeach
            </section>
        @endif

        <section class="ss-scene ss-event" data-scene="{{ $event }}" data-dim=".78" aria-label="Waktu dan tempat">
            <h2 class="ss-title" data-reveal>{{ $invitation->event_type }}</h2>
            <div class="ss-when" data-reveal>
                <div class="ss-padma" aria-hidden="true">
                    {{-- Padma asta dala: a lotus of eight petals, one for each direction. --}}
                    <svg viewBox="-100 -100 200 200" fill="none" stroke="#e0ab72" stroke-width=".5">
                        @foreach (range(0, 7) as $petal)
                            <g transform="rotate({{ $petal * 45 }})">
                                <path fill="rgba(224, 171, 114, .07)" d="M0-24C-25-46-22-74 0-95 22-74 25-46 0-24Z"/>
                                <path d="M0-32C-14-49-13-67 0-82 13-67 14-49 0-32ZM0-32V-82"/>
                                <path transform="rotate(22.5)" d="M0-40C-10-56-9-72 0-86 9-72 10-56 0-40Z"/>
                            </g>
                        @endforeach
                        <circle r="22"/><circle r="17"/><circle r="97" stroke-dasharray="1 3"/>
                    </svg>
                </div>
                <p><span>{{ $invitation->event_date->translatedFormat('l') }}</span><span>{{ $startTime }} WITA</span></p>
                <strong>{{ $invitation->event_date->translatedFormat('d') }}</strong>
                <p><span>{{ $invitation->event_date->translatedFormat('F') }}</span><span>{{ $invitation->event_date->translatedFormat('Y') }}</span></p>
            </div>
            <div class="ss-count" data-countdown="{{ $eventTarget }}" data-reveal>
                <div><strong data-days>0</strong><span>Hari</span></div>
                <div><strong data-hours>00</strong><span>Jam</span></div>
                <div><strong data-minutes>00</strong><span>Menit</span></div>
                <div><strong data-seconds>00</strong><span>Detik</span></div>
            </div>
            <div class="ss-place" data-reveal>
                <p class="ss-small">{{ $startTime }}@if ($endTime) - {{ $endTime }}@endif WITA</p>
                <h3>{{ $invitation->venue_name }}</h3>
                <p>{{ $invitation->venue_address }}</p>
                <div class="ss-actions">
                    @if ($invitation->google_maps_url)
                        <a class="ss-button is-full" href="{{ $invitation->google_maps_url }}" target="_blank" rel="noopener noreferrer">Buka peta</a>
                    @endif
                    <a class="ss-button" href="{{ $calendarUrl }}" target="_blank" rel="noopener noreferrer">Simpan tanggal</a>
                </div>
            </div>
        </section>

        @if (count($gallery))
            <section class="ss-scene ss-gallery" data-scene="{{ $event }}" data-at=".6" data-dim=".88" aria-label="Galeri">
                <h2 class="ss-title" data-reveal><span>Hari-hari</span><span>kami</span></h2>
                <div class="ss-columns {{ count($gallery) === 1 ? 'is-single' : '' }}" data-columns>
                    {{-- Odd photos on the left, even ones on the right; the viewer still goes through them column by column. --}}
                    @foreach (collect($gallery)->values()->partition(fn ($path, $index) => $index % 2 === 0)->filter->isNotEmpty() as $column)
                        <div>
                            @foreach ($column as $path)
                                <img src="{{ $mediaUrl($path) }}" alt="Foto {{ $couple }}" loading="lazy" decoding="async" data-gallery>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($invitation->showsRsvp($isPreview))
            <div class="ss-rsvp" data-scene="{{ $event }}" data-at=".6" data-dim=".88">
                @include('invitations.partials.rsvp')
            </div>
        @endif

        @if (($isPreview || $invitation->giftSetting?->is_active) && $invitation->giftSetting)
            <div class="ss-gift" data-scene="{{ $event }}" data-at=".6" data-dim=".88">
                @include('invitations.partials.wedding-gift')
            </div>
        @endif

        <footer class="ss-scene ss-closing" data-scene="{{ $closing }}" data-at=".6" data-dim=".16">
            <div class="ss-veil" data-reveal>
                <h2 class="ss-title"><span>Matur</span><span>suksma</span></h2>
                <p class="ss-copy">Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.</p>
            </div>
            <p class="ss-names" data-reveal aria-label="{{ $couple }}"><span>{{ $names[0] }}</span><i>&amp;</i><span>{{ $names[1] }}</span></p>
            <p class="ss-small" style="margin-top: 26px">Om Shanti, Shanti, Shanti Om</p>
            @unless ($isPreview)
                <button class="ss-button" type="button" data-share>Bagikan undangan</button>
            @endunless
            <p class="ss-credit">@include('invitations.partials.app-credit')</p>
        </footer>
    </main>
    @include('invitations.templates.premium.parts.behaviour')
    <script>
        (() => {
            const stage = document.querySelector('[data-stage]');
            const layers = new Map([...stage.querySelectorAll('[data-layer]')].map((layer) => [layer.dataset.layer, layer]));
            const sections = [...document.querySelectorAll('[data-scene]')];
            const words = [...document.querySelectorAll('[data-words] span')];
            const quote = document.querySelector('[data-words]');
            const columns = document.querySelector('[data-columns]');
            const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
            const load = (section) => {
                const layer = section && layers.get(section.dataset.scene);
                if (layer?.dataset.src) { layer.src = layer.dataset.src; layer.removeAttribute('data-src'); }
            };
            let active = null;
            const update = () => {
                const height = innerHeight;
                // A scene takes the stage once it has climbed high enough for the words of the one before to be gone,
                // so nobody's name is ever read over someone else's photo. The next photos are fetched ahead.
                const index = sections.reduce((last, section, position) => section.getBoundingClientRect().top <= height * (section.dataset.at || .2) ? position : last, 0);
                if (sections[index] !== active) {
                    active = sections[index];
                    [active, sections[index + 1], sections[index + 2]].forEach(load);
                    layers.forEach((layer, scene) => layer.classList.toggle('is-on', scene === active.dataset.scene));
                    stage.style.setProperty('--dim', active.dataset.dim);
                }
                document.documentElement.style.setProperty('--read', Math.min(1, scrollY / Math.max(1, document.documentElement.scrollHeight - height)).toFixed(4));
                const box = quote.getBoundingClientRect();
                const lit = (height * .82 - box.top) / (box.height + height * .22) * words.length;
                words.forEach((word, position) => word.classList.toggle('is-lit', position < lit));
                if (columns?.children[1] && !calm) {
                    const area = columns.getBoundingClientRect();
                    const passed = Math.max(-1, Math.min(1, (area.top + area.height / 2 - height / 2) / (area.height / 2 + height / 2)));
                    columns.children[0].style.transform = `translateY(${(passed * -26).toFixed(1)}px)`;
                    columns.children[1].style.transform = `translateY(${(passed * 44).toFixed(1)}px)`;
                }
            };
            let waiting = false;
            const request = () => {
                if (waiting) return;
                waiting = true;
                requestAnimationFrame(() => { waiting = false; update(); });
            };
            addEventListener('scroll', request, { passive: true });
            addEventListener('resize', request);
            update();
        })();
    </script>
</body>
</html>
