<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationView extends Model
{
    /**
     * Link previews (WhatsApp, Telegram, social sites), crawlers and scripts open invitations too; they are not
     * guests, so they are neither recorded nor counted.
     */
    public const AUTOMATED_AGENTS = [
        'bot', 'crawl', 'spider', 'preview', 'facebookexternalhit', 'whatsapp', 'telegram', 'slack', 'discord',
        'headless', 'lighthouse', 'curl', 'wget', 'python-requests', 'okhttp', 'go-http-client',
    ];

    public $timestamps = false;

    protected $fillable = ['invitation_id', 'ip_address', 'user_agent', 'viewed_at'];

    protected function casts(): array
    {
        return ['viewed_at' => 'datetime'];
    }

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public static function looksAutomated(?string $userAgent): bool
    {
        $agent = strtolower((string) $userAgent);

        return $agent === '' || collect(self::AUTOMATED_AGENTS)->contains(fn ($pattern) => str_contains($agent, $pattern));
    }

    /** Leaves out views recorded before automated agents were skipped. Works on Eloquent and plain query builders. */
    public static function onlyHuman($query, string $column = 'user_agent')
    {
        $query->whereNotNull($column)->where($column, '!=', '');
        foreach (self::AUTOMATED_AGENTS as $pattern) {
            $query->where($column, 'not like', '%'.$pattern.'%');
        }

        return $query;
    }

    public function scopeHuman($query)
    {
        return self::onlyHuman($query);
    }
}
