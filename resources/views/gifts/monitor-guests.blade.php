{{-- The guests' answers on the customer's private page: totals first, then every answer with what can be done to it. --}}
@php
    $coming = $answers->where('attendance', 'hadir');
    $labels = App\Models\InvitationRsvp::ATTENDANCE;
@endphp
<section id="tamu">
    <h2>Konfirmasi kehadiran</h2>
    @if (session('message'))
        <p class="note" role="status">{{ session('message') }}</p>
    @endif
    <div class="summary">
        <div><span>Akan hadir</span><strong>{{ $coming->sum('party_size') }} orang</strong><span>dari {{ $coming->count() }} tamu yang menjawab</span></div>
        <div><span>Berhalangan / belum pasti</span><strong>{{ $answers->where('attendance', 'tidak')->count() }} / {{ $answers->where('attendance', 'ragu')->count() }}</strong><span>tamu</span></div>
    </div>
    @if ($answers->isEmpty())
        <p class="note">Belum ada tamu yang menjawab.</p>
    @else
        <a class="button" href="{{ route('rsvp.export', $invitation->monitor_token) }}">Unduh daftar tamu (Excel)</a>
        <ul>
            @foreach ($answers as $answer)
                <li>
                    <div class="row"><strong>{{ $answer->guest_name }}</strong><span>{{ $labels[$answer->attendance] ?? '' }}{{ $answer->attendance === 'hadir' ? ', '.$answer->party_size.' orang' : '' }}</span></div>
                    <p class="when">{{ $answer->updated_at->timezone('Asia/Makassar')->translatedFormat('d F Y, H:i') }} WITA</p>
                    @if ($answer->message)
                        <p class="message">"{{ $answer->message }}"</p>
                        @if ($answer->hidden_at)<p class="when">Ucapan ini tidak tampil di undangan.</p>@endif
                    @endif
                    <div class="actions">
                        @if ($answer->message)
                            <form method="POST" action="{{ route('rsvp.toggle', [$invitation->monitor_token, $answer->id]) }}">
                                @csrf @method('PUT')
                                <button>{{ $answer->hidden_at ? 'Tampilkan ucapan' : 'Sembunyikan ucapan' }}</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('rsvp.destroy', [$invitation->monitor_token, $answer->id]) }}" onsubmit="return confirm('Hapus jawaban tamu ini? Tidak bisa dikembalikan.')">
                            @csrf @method('DELETE')
                            <button>Hapus</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>
