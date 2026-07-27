<?php

use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DevisController;
use App\Http\Controllers\Admin\DossierController as AdminDossierController;
use App\Http\Controllers\Admin\FactureController;
use App\Http\Controllers\Auth\WebAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Espace Admin (Laravel Blade)
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/admin');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/dossiers', [AdminDossierController::class, 'index'])->name('dossiers.index');
        Route::get('/dossiers/creer', [AdminDossierController::class, 'create'])->name('dossiers.create');
        Route::post('/dossiers', [AdminDossierController::class, 'store'])->name('dossiers.store');
        Route::get('/dossiers/{dossier}', [AdminDossierController::class, 'show'])->name('dossiers.show');

        Route::get('/devis', [DevisController::class, 'index'])->name('devis.index');
        Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');

        Route::get('/dossiers/{dossier}/devis/creer', [DevisController::class, 'create'])->name('devis.create');
        Route::post('/dossiers/{dossier}/devis', [DevisController::class, 'store'])->name('devis.store');
        Route::get('/devis/{devis}', [DevisController::class, 'show'])->name('devis.show');
        Route::get('/devis/{devis}/pdf', [DevisController::class, 'pdf'])->name('devis.pdf');
        Route::patch('/devis/{devis}/statut', [DevisController::class, 'updateStatut'])->name('devis.statut');

        Route::get('/devis/{devis}/facturer', [FactureController::class, 'createFromDevis'])->name('factures.from-devis');
        Route::get('/dossiers/{dossier}/factures/creer', [FactureController::class, 'create'])->name('factures.create');
        Route::post('/factures', [FactureController::class, 'store'])->name('factures.store');
        Route::get('/factures/{facture}', [FactureController::class, 'show'])->name('factures.show');
        Route::get('/factures/{facture}/pdf', [FactureController::class, 'pdf'])->name('factures.pdf');
        Route::patch('/factures/{facture}/statut', [FactureController::class, 'updateStatut'])->name('factures.statut');
        Route::post('/factures/{facture}/paiements', [FactureController::class, 'enregistrerPaiement'])->name('factures.paiement');

        Route::get('/agents', [AgentController::class, 'index'])->name('agents.index');
        Route::get('/agents/creer', [AgentController::class, 'create'])->name('agents.create');
        Route::post('/agents', [AgentController::class, 'store'])->name('agents.store');
        Route::get('/agents/{agent}/modifier', [AgentController::class, 'edit'])->name('agents.edit');
        Route::put('/agents/{agent}', [AgentController::class, 'update'])->name('agents.update');
        Route::patch('/agents/{agent}/statut', [AgentController::class, 'toggleStatut'])->name('agents.toggle');
        Route::post('/agents/{agent}/reinitialiser-mot-de-passe', [AgentController::class, 'reinitialiserMotDePasse'])->name('agents.reset-password');
    });
});
