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

/** The public marketing pages: landing, template catalogue, one page per ceremony and example invitation wording. */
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
            'wording' => collect(config('kata_undangan'))->search(fn (array $wording) => $wording['ceremony'] === $page) ?: null,
        ]);
    }

    public function wording(string $page): View
    {
        $wording = config('kata_undangan')[$page] ?? abort(404);
        $ceremony = config('upacara')[$wording['ceremony']];
        $complete = ['title' => $wording['complete'], 'note' => 'Untuk halaman undangan digital atau kartu cetak.', 'text' => $ceremony['sample']];

        return view('site.wording', [
            'page' => $page,
            'wording' => $wording,
            'ceremony' => $ceremony,
            'texts' => [$complete, ...$wording['texts']],
            'templates' => $this->templates()->where('invitation_type', $ceremony['type'])->take(4)->values(),
            'others' => collect(config('kata_undangan'))->except($page),
        ]);
    }

    /** Every public page, with the design pictures each ceremony page shows so they can turn up in picture search. */
    public function sitemap(): Response
    {
        $templates = $this->templates()->groupBy('invitation_type');
        $paths = collect(['' => [], 'template' => []]);

        foreach (config('upacara') as $page => $ceremony) {
            $paths['undangan/'.$page] = $templates->get($ceremony['type'], collect())
                ->map(fn (InvitationTemplate $template) => 'images/katalog/'.$template->slug.'.webp')
                ->filter(fn (string $image) => is_file(public_path($image)));
        }
        foreach (array_keys(config('kata_undangan')) as $page) {
            $paths['contoh-undangan/'.$page] = [];
        }

        return response()->view('site.sitemap', ['paths' => $paths])->header('Content-Type', 'application/xml');
    }

    /** Counts page opens and button clicks per day. Nothing about the visitor is stored. */
    public function event(Request $request): Response
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(SiteEvent::ACTIONS)],
            'page' => ['required', Rule::in(['beranda', 'template', ...array_keys(config('upacara')), ...array_map(fn ($page) => 'kata-'.$page, array_keys(config('kata_undangan')))])],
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
