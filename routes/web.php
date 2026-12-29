<?php

use App\Http\Controllers\AccountDeletionRequestController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminPasswordController;
use App\Http\Controllers\Admin\ContentReportController;
use App\Http\Controllers\Admin\CustomInvitationController;
use App\Http\Controllers\Admin\CustomTransferController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GiftPayoutController;
use App\Http\Controllers\Admin\InvitationController as AdminInvitationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WeddingGiftController as AdminWeddingGiftController;
use App\Http\Controllers\GoogleMobileOAuthController;
use App\Http\Controllers\PublicInvitationController;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\RsvpMonitorController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'landing'])->name('landing');
Route::get('/template', [SiteController::class, 'catalogue'])->name('site.catalogue');
Route::get('/undangan/{page}', [SiteController::class, 'ceremony'])->name('site.ceremony');
Route::get('/contoh-undangan/{page}', [SiteController::class, 'wording'])->name('site.wording');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('site.sitemap');
Route::post('/kunjungan', [SiteController::class, 'event'])->middleware('throttle:60,1')->name('site.event');

Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');
Route::view('/terms-of-service', 'terms-of-service')->name('terms-of-service');
Route::view('/audio-copyright-terms', 'audio-copyright-terms')->name('audio-copyright-terms');
Route::get('/hapus-akun', [AccountDeletionRequestController::class, 'create'])->name('account-deletion');
Route::post('/hapus-akun', [AccountDeletionRequestController::class, 'store'])->middleware('throttle:3,10')->name('account-deletion.store');

Route::get('/auth/google/mobile', [GoogleMobileOAuthController::class, 'redirect'])
    ->middleware('throttle:10,1')
    ->name('auth.google.mobile.redirect');
Route::get('/auth/google/mobile/callback', [GoogleMobileOAuthController::class, 'callback'])
    ->middleware('throttle:30,1')
    ->name('auth.google.mobile.callback');

Route::get('/u/{slug}', [PublicInvitationController::class, 'show'])
    ->name('invitations.public');

Route::get('/u/{slug}/bagikan', [PublicInvitationController::class, 'share'])
    ->name('invitations.share');
Route::get('/u/{slug}/lapor', [PublicReportController::class, 'create'])
    ->name('invitations.report');
Route::post('/u/{slug}/lapor', [PublicReportController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('invitations.report.store');

Route::get('/pantau/{token}', [PublicInvitationController::class, 'giftMonitor'])
    ->middleware('throttle:30,1')
    ->name('gifts.monitor');
Route::middleware('throttle:rsvp-monitor')->prefix('/pantau/{token}/tamu')->group(function () {
    Route::get('/unduh', [RsvpMonitorController::class, 'export'])->name('rsvp.export');
    Route::put('/{rsvp}', [RsvpMonitorController::class, 'toggle'])->whereNumber('rsvp')->name('rsvp.toggle');
    Route::delete('/{rsvp}', [RsvpMonitorController::class, 'destroy'])->whereNumber('rsvp')->name('rsvp.destroy');
});

Route::get('/gift/{slug}', [PublicInvitationController::class, 'gift'])
    ->name('gifts.public');

Route::get('/demo/wedding-gift-xendit', [PublicInvitationController::class, 'paymentDemo'])
    ->name('demo.wedding-gift-xendit');

Route::get('/preview/templates/{template:slug}', [PublicInvitationController::class, 'preview'])
    ->name('templates.preview');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
Route::middleware('auth:web')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/dashboard', DashboardController::class)->name('dashboard.index');
    Route::get('/password', [AdminPasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [AdminPasswordController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    Route::get('/payout', [GiftPayoutController::class, 'index'])->name('payout.index');
    Route::get('/payouts', [GiftPayoutController::class, 'index'])->name('payouts.index');
    Route::put('/payouts/{payout}', [GiftPayoutController::class, 'update'])->name('payouts.update');
    Route::get('/gifts', [AdminWeddingGiftController::class, 'index'])->name('gifts.index');
    Route::get('/reports', [ContentReportController::class, 'index'])->name('reports.index');
    Route::put('/reports/{report}', [ContentReportController::class, 'update'])->name('reports.update');
    Route::get('/invitations', [AdminInvitationController::class, 'index'])->name('invitations.index');
    Route::put('/invitations/{invitation}/take-down', [AdminInvitationController::class, 'takeDown'])->name('invitations.take-down');
    Route::put('/invitations/{invitation}/restore', [AdminInvitationController::class, 'restore'])->name('invitations.restore');
    Route::delete('/invitations/{invitation}', [AdminInvitationController::class, 'destroy'])->name('invitations.destroy');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/email', [AdminUserController::class, 'updateEmail'])->name('users.email');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::put('/account-deletion-requests/{deletionRequest}', [AdminUserController::class, 'closeRequest'])->name('users.requests.close');
    Route::get('/custom', [CustomInvitationController::class, 'index'])->name('custom.index');
    Route::get('/custom/create', [CustomInvitationController::class, 'create'])->name('custom.create');
    Route::post('/custom', [CustomInvitationController::class, 'store'])->name('custom.store');
    Route::get('/custom/{invitation}/edit', [CustomInvitationController::class, 'edit'])->name('custom.edit');
    Route::put('/custom/{invitation}', [CustomInvitationController::class, 'update'])->name('custom.update');
    Route::post('/custom/{invitation}/transfers', [CustomTransferController::class, 'store'])->name('custom.transfers.store');
    Route::delete('/custom/{invitation}/transfers/{payout}', [CustomTransferController::class, 'destroy'])->name('custom.transfers.destroy');
});
