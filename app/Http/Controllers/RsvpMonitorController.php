<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationRsvp;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** What the couple can do with the answers, from the private link the admin hands them. */
class RsvpMonitorController extends Controller
{
    /** Takes a wish off the invitation, or puts it back. The answer keeps counting. */
    public function toggle(string $token, int $rsvp): RedirectResponse
    {
        $answer = $this->answer($token, $rsvp);
        $answer->forceFill(['hidden_at' => $answer->hidden_at ? null : now()])->save();

        return $this->back($token, $answer->hidden_at ? 'Ucapan disembunyikan dari undangan.' : 'Ucapan tampil lagi di undangan.');
    }

    public function destroy(string $token, int $rsvp): RedirectResponse
    {
        $this->answer($token, $rsvp)->delete();

        return $this->back($token, 'Jawaban tamu dihapus.');
    }

    public function export(string $token): StreamedResponse
    {
        $invitation = $this->invitation($token);

        return response()->streamDownload(function () use ($invitation) {
            $out = fopen('php://output', 'w');
            // The byte order mark and semicolons let Excel in Indonesia open the file with its columns apart.
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nama', 'Kehadiran', 'Jumlah orang', 'Ucapan', 'Waktu (WITA)'], ';', '"', '');
            foreach ($invitation->rsvps()->orderBy('guest_name')->cursor() as $answer) {
                fputcsv($out, array_map($this->cell(...), [
                    $answer->guest_name,
                    InvitationRsvp::ATTENDANCE[$answer->attendance] ?? $answer->attendance,
                    (string) $answer->party_size,
                    (string) $answer->message,
                    $answer->updated_at->timezone('Asia/Makassar')->format('Y-m-d H:i'),
                ]), ';', '"', '');
            }
            fclose($out);
        }, 'daftar-tamu-'.$invitation->slug.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Guests type these texts, so nothing may start a formula when the file is opened in a spreadsheet. */
    private function cell(string $text): string
    {
        return preg_match('/^[=+\-@\t\r]/', $text) ? "'".$text : $text;
    }

    private function invitation(string $token): Invitation
    {
        return Invitation::where('monitor_token', $token)->firstOrFail();
    }

    private function answer(string $token, int $rsvp): InvitationRsvp
    {
        return $this->invitation($token)->rsvps()->findOrFail($rsvp);
    }

    private function back(string $token, string $message): RedirectResponse
    {
        return redirect()->to(route('gifts.monitor', $token).'#tamu')->with('message', $message);
    }
}
