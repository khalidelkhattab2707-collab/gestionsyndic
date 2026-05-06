<?php

use App\Http\Controllers\ResidenceController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\CoproprietaireController;
use App\Http\Controllers\ChargeController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\ReclamationController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\SyndicController;
use App\Http\Controllers\RapportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/login'));

Route::middleware(['auth', 'role:syndic'])
    ->prefix('syndic')
    ->name('syndic.')
    ->group(function () {

        Route::get('/dashboard', [SyndicController::class, 'dashboard'])->name('dashboard');

        Route::resource('residences', ResidenceController::class);
        Route::resource('residences.apartments', ApartmentController::class)->shallow();

        Route::resource('coproprietaires', CoproprietaireController::class);

        Route::resource('charges', ChargeController::class);
        Route::post('charges/{charge}/distribute', [ChargeController::class, 'distribute'])
            ->name('charges.distribute');

        Route::resource('paiements', PaiementController::class);

        Route::resource('reclamations', ReclamationController::class)->only(['index','show','update']);
        Route::post('reclamations/{reclamation}/in-progress', [ReclamationController::class, 'markInProgress'])
            ->name('reclamations.in-progress');
        Route::post('reclamations/{reclamation}/resolve', [ReclamationController::class, 'resolve'])
            ->name('reclamations.resolve');
        Route::post('reclamations/{reclamation}/close', [ReclamationController::class, 'close'])
            ->name('reclamations.close');

        Route::resource('annonces', AnnonceController::class);
        Route::post('annonces/{annonce}/publish', [AnnonceController::class, 'publish'])
            ->name('annonces.publish');
        Route::post('annonces/{annonce}/unpublish', [AnnonceController::class, 'unpublish'])
            ->name('annonces.unpublish');

        Route::get('rapports', [RapportController::class, 'index'])->name('rapports.index');
    });

Route::middleware(['auth', 'role:coproprietaire'])
    ->prefix('coproprietaire')
    ->name('coproprietaire.')
    ->group(function () {
        Route::get('/dashboard', [CoproprietaireController::class, 'dashboard'])->name('dashboard');
    });

require __DIR__.'/auth.php';