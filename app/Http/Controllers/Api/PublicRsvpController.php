<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationRsvp;
use App\Services\TestLabRequestDetector;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Guests answer an invitation and read each other's wishes. */
class PublicRsvpController extends Controller
{
    public function index(string $slug): JsonResponse
    {
        return response()->json($this->invitation($slug)->rsvpWishes());
    }

    public function store(Request $request, string $slug, TestLabRequestDetector $testLab): JsonResponse
    {
        $invitation = $this->invitation($slug);
        abort_unless($invitation->acceptsRsvp(), 422, 'Acara sudah berlangsung, konfirmasi kehadiran telah ditutup.');

        // Wishes appear at once for every guest, so links are refused: they are what spam is made of.
        $plain = ['not_regex:/[<>]/', 'not_regex:~https?:|www\.|\b[a-z0-9-]+\.(com|net|org|id|xyz|info|site|online|club|shop|vip)\b~i'];
        $data = $request->validate([
            'guest_key' => ['required', 'string', 'regex:/^[A-Za-z0-9-]{16,40}$/'],
            'guest_name' => ['required', 'string', 'min:2', 'max:60', ...$plain],
            'attendance' => ['required', Rule::in(array_keys(InvitationRsvp::ATTENDANCE))],
            'party_size' => ['nullable', 'required_if:attendance,hadir', 'integer', 'min:1', 'max:'.InvitationRsvp::MAX_PARTY],
            'message' => ['nullable', 'string', 'max:500', ...$plain],
        ], [
            '*.not_regex' => ':attribute tidak boleh berisi link atau karakter < >.',
            'attendance.required' => 'Pilih dulu apakah Anda akan hadir.',
        ], [
            'guest_name' => 'nama',
            'attendance' => 'kehadiran',
            'party_size' => 'jumlah orang',
            'message' => 'ucapan',
        ]);

        // The "website" field is hidden from people; only scripts fill it in.
        if (! $request->filled('website') && ! $testLab->matches($request)) {
            $invitation->rsvps()->updateOrCreate(['guest_key' => $data['guest_key']], [
                'guest_name' => $data['guest_name'],
                'attendance' => $data['attendance'],
                'party_size' => $data['attendance'] === 'hadir' ? $data['party_size'] : 0,
                'message' => $data['message'] ?? null,
            ]);
        }

        return response()->json($invitation->rsvpWishes());
    }

    private function invitation(string $slug): Invitation
    {
        $invitation = Invitation::where('slug', $slug)->where('status', 'published')->firstOrFail();
        abort_if($invitation->isTakenDown() || ! $invitation->rsvp_enabled, 404);

        return $invitation;
    }
}
