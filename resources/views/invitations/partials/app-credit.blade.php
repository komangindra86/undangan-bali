{{-- Guests who like the invitation land on the page of the same ceremony, which also serves iPhones; ?dari=undangan counts them. --}}
@php
    $creditPage = collect(config('upacara'))->search(fn (array $ceremony) => $ceremony['type'] === $invitation->invitation_type) ?: 'pernikahan';
@endphp
<a href="{{ route('site.ceremony', [$creditPage] + (($isPreview ?? false) ? [] : ['dari' => 'undangan'])) }}" target="_blank" rel="noopener" style="color: inherit; text-decoration: underline; text-underline-offset: 3px;">Dibuat dengan Bali Santih. Buat undanganmu di sini</a>
@if ($invitation->exists && $invitation->status === 'published' && ! ($isPreview ?? false) && ! $invitation->isRetentionExempt())
&middot; <a href="{{ route('invitations.report', $invitation->slug) }}" rel="nofollow" style="color: inherit; text-decoration: underline; text-underline-offset: 3px;">laporkan undangan ini</a>
@endif
@include('invitations.partials.music-credit')
