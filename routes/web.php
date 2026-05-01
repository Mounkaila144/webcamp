<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CandidateController as AdminCandidateController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExportController as AdminExportController;
use App\Http\Controllers\Admin\ModerationController as AdminModerationController;
use App\Http\Controllers\Admin\VoteAuditController as AdminVoteAuditController;
use App\Http\Controllers\CandidateCounterController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileRecoveryController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/', [LandingController::class, 'show'])->name('landing');

    Route::get('/inscription', [RegistrationController::class, 'create'])->name('registration.create');
    Route::post('/inscription', [RegistrationController::class, 'store'])
        ->middleware('throttle:5,10')
        ->name('registration.store');
    Route::get('/inscription/confirmation/{candidate:slug}', [ProfileController::class, 'confirmation'])
        ->name('registration.confirmation');

    Route::get('/p/{candidate:slug}', [ProfileController::class, 'show'])->name('candidate.profile');

    Route::post('/p/{candidate:slug}/vote', [VoteController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('vote.store');

    Route::get('/classement', [RankingController::class, 'index'])->name('ranking');

    Route::get('/api/candidates/{candidate:slug}/vote-count', [CandidateCounterController::class, 'show'])
        ->name('candidate.counter');

    Route::get('/recuperer-profil', [ProfileRecoveryController::class, 'show'])->name('recovery.show');
    Route::post('/recuperer-profil', [ProfileRecoveryController::class, 'lookup'])
        ->middleware('throttle:10,10')
        ->name('recovery.lookup');

    Route::get('/formations', [PageController::class, 'formations'])->name('pages.formations');
    Route::get('/conditions', [PageController::class, 'conditions'])->name('pages.conditions');
    Route::get('/politique-confidentialite', [PageController::class, 'privacy'])->name('pages.privacy');
    Route::get('/mentions-legales', [PageController::class, 'legal'])->name('pages.legal');

    Route::get('/sitemap.xml', [SitemapController::class, 'show'])->name('sitemap');
});

if (app()->environment(['local', 'testing'])) {
    Route::view('/_dev/layout-public', '_dev.layout-public');
    Route::view('/_dev/layout-admin', '_dev.layout-admin');
}

// === Admin ===

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('login', [AdminAuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::middleware('admin')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'destroy'])->name('logout');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('toggle-registrations', [AdminDashboardController::class, 'toggleRegistrations'])
            ->name('dashboard.toggle-registrations');

        Route::get('candidats', [AdminCandidateController::class, 'index'])->name('candidates.index');
        Route::post('candidats/valider-en-lot', [AdminModerationController::class, 'bulkValidate'])->name('candidates.bulk-validate');
        Route::get('candidats/{candidate:slug}', [AdminCandidateController::class, 'show'])->name('candidates.show');

        Route::post('candidats/{candidate:slug}/valider', [AdminModerationController::class, 'validate'])->name('candidates.validate');
        Route::post('candidats/{candidate:slug}/rejeter', [AdminModerationController::class, 'reject'])->name('candidates.reject');
        Route::post('candidats/{candidate:slug}/redemander-photo', [AdminModerationController::class, 'requestPhoto'])->name('candidates.request-photo');

        Route::get('votes/audit', [AdminVoteAuditController::class, 'index'])->name('audit.votes');
        Route::post('votes/{vote}/supprimer', [AdminVoteAuditController::class, 'remove'])->name('audit.votes.remove');
        Route::post('votes/{vote}/restaurer', [AdminVoteAuditController::class, 'restore'])->name('audit.votes.restore');

        Route::get('export/csv', [AdminExportController::class, 'csv'])->name('export.csv');
    });
});
