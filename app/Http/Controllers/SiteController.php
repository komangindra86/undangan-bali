<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\InvitationView;
use App\Models\SiteEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** The public marketing pages: landing, template catalogue and one page per ceremony. */
class SiteController extends Controller
{
    public function landing(): View
    {
        return view('landing', ['ceremonies' => config('upacara')]);
    }

    public function catalogue(): View
    {
        $templates = $this->templates()->groupBy('invitation_type');

        return view('site.catalogue', [
            'ceremonies' => collect(config('upacara'))
                ->map(fn (array $ceremony) => $ceremony + ['templates' => $templates->get($ceremony['type'], collect())]),
        ]);
    }

    public function ceremony(string $page): View
    {
        $ceremony = config('upacara')[$page] ?? abort(404);
        $type = $ceremony['type'];

        return view('site.ceremony', [
            'page' => $page,
            'ceremony' => $ceremony,
            'meaning' => $type === 'mepandes'
                ? Invitation::MEPANDES['meaning']
                : (Invitation::CHILD_CEREMONIES[$type]['meaning'] ?? null),
            'templates' => $this->templates()->where('invitation_type', $type)->values(),
            'others' => collect(config('upacara'))->except($page),
        ]);
    }

    public function sitemap(): Response
    {
        $paths = ['', 'template', ...array_map(fn ($page) => 'undangan/'.$page, array_keys(config('upacara')))];

        return response()->view('site.sitemap', ['paths' => $paths])->header('Content-Type', 'application/xml');
    }

    /** Counts page opens and button clicks per day. Nothing about the visitor is stored. */
    public function event(Request $request): Response
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(SiteEvent::ACTIONS)],
            'page' => ['required', Rule::in(['beranda', 'template', ...array_keys(config('upacara'))])],
            'template' => ['nullable', 'string', 'max:80', Rule::exists('invitation_templates', 'slug')],
        ]);

        if (! InvitationView::looksAutomated($request->userAgent()) && ! $request->user('web')?->isAdmin()) {
            SiteEvent::record($data['action'], $data['page'], $data['template'] ?? '');
        }

        return response()->noContent();
    }

    /** Free designs first, led by the ones a ceremony puts forward; paid designs close the list. */
    private function templates(): Collection
    {
        $first = collect(config('upacara'))->pluck('first')->flatten()->filter()->values()->flip();

        return InvitationTemplate::where('is_active', true)->orderBy('id')->get()
            ->sortBy(fn (InvitationTemplate $template) => [(int) $template->is_premium, $first->get($template->slug, PHP_INT_MAX), $template->id])
            ->values();
    }
}
