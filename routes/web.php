<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Etudiant\DemandeController as EtudiantDemandeController;
use App\Http\Controllers\Scolarite\DemandeController as ScolariteDemandeController;
use App\Http\Controllers\Enseignant\DemandeController as EnseignantDemandeController;
use App\Http\Controllers\Admin\DemandeController as AdminDemandeController;
use App\Http\Controllers\DashboardController;

// Routes publiques
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes d'authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Routes protégées
Route::middleware(['auth'])->group(function () {
    
    // Dashboard général
    Route::get('/dashboard', function () {
        $user = auth()->user();
        switch ($user->type) {
            case 'etudiant':
                return redirect()->route('etudiant.dashboard');
            case 'enseignant':
                return redirect()->route('enseignant.dashboard');
            case 'scolarite':
                return redirect()->route('scolarite.dashboard');
            case 'directeur_academique':
                return redirect()->route('admin.dashboard');
            default:
                return view('dashboard');
        }
    })->name('dashboard');

    // Routes Étudiant
    Route::middleware(['check.user.type:etudiant'])->prefix('etudiant')->name('etudiant.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'etudiant'])->name('dashboard');
        
        Route::resource('demandes', EtudiantDemandeController::class);
        Route::post('/demandes/{demande}/deposer', [EtudiantDemandeController::class, 'deposer'])->name('demandes.deposer');
    });

    // Routes Scolarité
    Route::middleware(['check.user.type:scolarite'])->prefix('scolarite')->name('scolarite.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'scolarite'])->name('dashboard');
        
        Route::get('/demandes', [ScolariteDemandeController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demande}', [ScolariteDemandeController::class, 'show'])->name('demandes.show');
        Route::post('/demandes/{demande}/verifier', [ScolariteDemandeController::class, 'verifier'])->name('demandes.verifier');
        Route::post('/demandes/{demande}/rejeter', [ScolariteDemandeController::class, 'rejeter'])->name('demandes.rejeter');
        Route::post('/demandes/{demande}/transmettre', [ScolariteDemandeController::class, 'transmettre'])->name('demandes.transmettre');
        Route::post('/demandes/{demande}/corriger-note', [ScolariteDemandeController::class, 'corrigerNote'])->name('demandes.corriger-note');
        Route::post('/demandes/{demande}/informer', [ScolariteDemandeController::class, 'informer'])->name('demandes.informer');
    });

    // Routes Enseignant
    Route::middleware(['check.user.type:enseignant'])->prefix('enseignant')->name('enseignant.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'enseignant'])->name('dashboard');
        
        Route::get('/demandes', [EnseignantDemandeController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demande}', [EnseignantDemandeController::class, 'show'])->name('demandes.show');
        Route::post('/demandes/{demande}/traiter', [EnseignantDemandeController::class, 'traiter'])->name('demandes.traiter');
    });

    // Routes Directeur Académique (Admin)
    Route::middleware(['check.user.type:directeur_academique'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        
        Route::get('/demandes', [AdminDemandeController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demande}', [AdminDemandeController::class, 'show'])->name('demandes.show');
        Route::post('/demandes/{demande}/imputer', [AdminDemandeController::class, 'imputer'])->name('demandes.imputer');
        Route::post('/demandes/{demande}/valider', [AdminDemandeController::class, 'valider'])->name('demandes.valider');
        
        // Gestion des utilisateurs
        Route::get('/utilisateurs', [AdminDemandeController::class, 'utilisateurs'])->name('utilisateurs.index');
        Route::get('/statistiques', [AdminDemandeController::class, 'statistiques'])->name('statistiques');
    });
});