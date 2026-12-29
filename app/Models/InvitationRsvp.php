<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A guest's answer on a custom order's invitation: coming or not, with how many, and a wish for the couple. */
class InvitationRsvp extends Model
{
    public const ATTENDANCE = ['hadir' => 'Hadir', 'tidak' => 'Berhalangan', 'ragu' => 'Belum pasti'];

    public const MAX_PARTY = 10;

    protected $fillable = ['guest_key', 'guest_name', 'attendance', 'party_size', 'message'];

    protected function casts(): array
    {
        return ['party_size' => 'integer', 'hidden_at' => 'datetime'];
    }

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    /** Wishes any guest may read on the invitation, newest first. */
    public function scopeReadable(Builder $query): Builder
    {
        return $query->whereNotNull('message')->whereNull('hidden_at')->latest()->latest('id');
    }

    /** What other guests see. Who is not coming, and the party size, stay with the couple. */
    public function forGuests(): array
    {
        return [
            'name' => $this->guest_name,
            'coming' => $this->attendance === 'hadir',
            'message' => $this->message,
            'when' => $this->created_at?->timezone('Asia/Makassar')->translatedFormat('d F Y'),
        ];
    }
}
