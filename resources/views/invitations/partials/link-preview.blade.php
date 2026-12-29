{{-- What WhatsApp and other apps show when an invitation link is shared. No og:url: apps that open that address instead
     of the shared one would drop the guest name in ?to=. The picture belongs to the design, never to the family; a design's own
     sample shows the sample family, which a real invitation must not (birthdays have no sample photos yet). --}}
@php
    $previewOnly = $isPreview ?? false;
    $linkTitle = $previewOnly ? 'Contoh '.$invitation->occasion_title.' - '.$invitation->template->name : $invitation->share_title;
    $linkDescription = $previewOnly ? 'Lihat contoh undangan digital Bali dengan desain '.$invitation->template->name.'.' : $invitation->share_description;
    $samplePhoto = $previewOnly && $invitation->template->invitation_type !== 'birthday' ? 'contoh/' : '';
    $linkImage = App\Support\SiteLinks::canonical('images/pratinjau/'.$samplePhoto.$invitation->template->slug.'.jpg');
@endphp
    <meta name="description" content="{{ $linkDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Undangan Bali Santih">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $linkTitle }}">
    <meta property="og:description" content="{{ $linkDescription }}">
    <meta property="og:image" content="{{ $linkImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
