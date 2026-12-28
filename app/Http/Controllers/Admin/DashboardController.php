<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GiftPayoutRequest;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\InvitationView;
use App\Models\SiteEvent;
use App\Models\User;
use App\Models\WeddingGift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless($request->user('web')?->isAdmin(), 403);

        $published = Invitation::query()->where('status', 'published');
        $today = today();
        $payoutFeeQuery = GiftPayoutRequest::query();

        return view('admin.dashboard', [
            'summary' => [
                'users' => User::where('role', 'user')->count(),
                'admins' => User::where('role', 'admin')->count(),
                'invitations' => Invitation::count(),
                'drafts' => Invitation::where('status', 'draft')->count(),
                'published' => (clone $published)->count(),
                'live' => (clone $published)->whereDate('event_date', '>=', $today)->count(),
                'expired' => (clone $published)->whereDate('event_date', '<', $today)->count(),
                'archived' => Invitation::where('status', 'archived')->count(),
                'media_deleted' => Invitation::whereNotNull('media_deleted_at')->count(),
                'views' => InvitationView::count(),
                'gift_paid' => WeddingGift::where('transaction_status', 'paid')->sum('gift_amount'),
                'payout_pending' => GiftPayoutRequest::whereIn('status', ['pending', 'approved', 'processing'])->sum('net_amount'),
                'platform_fee_earned' => (clone $payoutFeeQuery)->where('status', 'paid')->sum('platform_fee'),
                'platform_fee_pending' => (clone $payoutFeeQuery)
                    ->whereIn('status', ['pending', 'approved', 'processing'])
                    ->sum('platform_fee'),
                'platform_fee_rejected' => (clone $payoutFeeQuery)->where('status', 'rejected')->sum('platform_fee'),
                'platform_fee_earned_this_month' => (clone $payoutFeeQuery)
                    ->where('status', 'paid')
                    ->whereMonth('paid_at', now()->month)
                    ->whereYear('paid_at', now()->year)
                    ->sum('platform_fee'),
                'platform_fee_transactions' => (clone $payoutFeeQuery)->where('status', 'paid')->count(),
            ],
            'latestInvitations' => Invitation::with(['user', 'template'])
                ->latest()
                ->limit(8)
                ->get(),
            'latestUsers' => User::where('role', 'user')
                ->latest()
                ->limit(8)
                ->get(),
            'templateVisits' => InvitationView::onlyHuman(DB::table('invitation_views'), 'invitation_views.user_agent')
                ->join('invitations', 'invitations.id', '=', 'invitation_views.invitation_id')
                ->join('invitation_templates', 'invitation_templates.id', '=', 'invitations.template_id')
                ->where('invitations.slug', 'not like', 'preview-%')
                ->where('invitations.slug', 'not like', 'demo-%')
                ->groupBy('invitation_templates.id', 'invitation_templates.name', 'invitation_templates.is_premium')
                ->selectRaw('invitation_templates.name, invitation_templates.is_premium, count(distinct invitations.id) as invitations, count(distinct invitation_views.invitation_id, invitation_views.ip_address) as visitors')
                ->orderByDesc('visitors')
                ->limit(8)
                ->get(),
            'siteVisits' => SiteEvent::perPage(today()->subDays(29)),
            'popularTemplates' => InvitationTemplate::orderByDesc('usage_count')
                ->limit(6)
                ->get(),
            'payoutQueue' => GiftPayoutRequest::with(['user', 'invitation'])
                ->whereIn('status', ['pending', 'approved', 'processing'])
                ->latest('requested_at')
                ->limit(5)
                ->get(),
            'recentPayoutFees' => GiftPayoutRequest::with(['user', 'invitation'])
                ->where('status', 'paid')
                ->latest('paid_at')
                ->limit(6)
                ->get(),
        ]);
    }
}
