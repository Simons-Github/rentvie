<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ApplicationDocumentController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\CommunityEventRsvpController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaseCheckoutController;
use App\Http\Controllers\LeaseContractController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Support\PortfolioDemo;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');
Route::get('/community', [CommunityController::class, 'index'])->name('community.index');
Route::view('/imprint', 'legal.imprint')->name('legal.imprint');
Route::view('/privacy', 'legal.privacy')->name('legal.privacy');
Route::get('/robots.txt', fn () => response(PortfolioDemo::robotsContent(), 200, [
    'Content-Type' => 'text/plain; charset=UTF-8',
]))->name('robots');
Route::get('/lang/{locale}', LocaleController::class)->name('locale.switch');
Route::get('/rooms/{room:slug}', [RoomController::class, 'show'])->name('rooms.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/rooms/{room:slug}/apply', [RoomController::class, 'apply'])
        ->middleware('throttle:applications')
        ->name('rooms.apply');
    Route::post('/applications/{application}/withdraw', [ApplicationController::class, 'withdraw'])
        ->middleware('throttle:applications')
        ->name('applications.withdraw');
    Route::get('/documents/{application_document}', [ApplicationDocumentController::class, 'show'])
        ->name('application-documents.show');
    Route::get('/leases/{lease}/contract', [LeaseContractController::class, 'show'])
        ->middleware('throttle:leases')
        ->name('leases.contract');
    Route::post('/leases/{lease}/checkout', [LeaseCheckoutController::class, 'store'])
        ->middleware('throttle:leases')
        ->name('leases.checkout');
    Route::post('/community/events/{community_event}/rsvp', [CommunityEventRsvpController::class, 'store'])
        ->middleware('throttle:community')
        ->name('community.rsvp.store');
    Route::delete('/community/events/{community_event}/rsvp', [CommunityEventRsvpController::class, 'destroy'])
        ->middleware('throttle:community')
        ->name('community.rsvp.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
