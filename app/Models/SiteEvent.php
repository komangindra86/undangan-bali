<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/** Daily counts of what visitors do on the public site; one row per day, action, page and template. */
class SiteEvent extends Model
{
    /** lihat: the page was opened; aplikasi: went to Google Play; whatsapp: started an order; contoh: opened a preview; tamu: came from the
     *  line at the bottom of an invitation. */
    public const ACTIONS = ['lihat', 'aplikasi', 'whatsapp', 'contoh', 'tamu', 'wariga'];

    public $timestamps = false;

    protected $fillable = ['date', 'action', 'page', 'template', 'total'];

    public static function record(string $action, string $page, string $template = ''): void
    {
        static::query()->upsert(
            [['date' => today()->toDateString(), 'action' => $action, 'page' => $page, 'template' => $template, 'total' => 1]],
            ['date', 'action', 'page', 'template'],
            ['total' => DB::raw('total + 1')],
        );
    }

    /** Totals per page since a date, busiest page first: [page => [action => total]]. */
    public static function perPage(\DateTimeInterface $since)
    {
        return static::query()
            ->whereDate('date', '>=', $since)
            ->groupBy('page', 'action')
            ->selectRaw('page, action, sum(total) as total')
            ->get()
            ->groupBy('page')
            ->map(fn ($rows) => $rows->pluck('total', 'action')->map(fn ($total) => (int) $total))
            ->sortByDesc(fn ($actions) => $actions->get('lihat', 0));
    }
}
