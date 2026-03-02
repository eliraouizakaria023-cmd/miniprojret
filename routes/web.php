<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EtudiantsController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReleveNotesController;
use App\Http\Controllers\AuthController;

// redirection de la racine vers la page de connexion (ou dashboard si connecté)
Route::get('/', function () {
    return auth()->check() ? redirect()->route('etudiants.index') : redirect()->route('login');
});

// Routes protégées par authentification
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
	// Routes CRUD pour les Etudiants
	Route::get('/etudiants', [EtudiantsController::class, 'index'])->name('etudiants.index');
	Route::get('/etudiants/create', [EtudiantsController::class, 'create'])->name('etudiants.create');
	Route::post('/etudiants', [EtudiantsController::class, 'store'])->name('etudiants.store');
	Route::get('/etudiants/{etudiant}', [EtudiantsController::class, 'show'])->name('etudiants.show');
	Route::get('/etudiants/{etudiant}/edit', [EtudiantsController::class, 'edit'])->name('etudiants.edit');
	Route::put('/etudiants/{etudiant}', [EtudiantsController::class, 'update'])->name('etudiants.update');
	Route::delete('/etudiants/{etudiant}', [EtudiantsController::class, 'destroy'])->name('etudiants.destroy');
	// soft‑delete restore route
	Route::post('/etudiants/{etudiant}/restore', [EtudiantsController::class, 'restore'])->name('etudiants.restore');

	// routes pour gérer les matières liées
	Route::post('/etudiants/{etudiant}/matieres/attach', [EtudiantsController::class, 'attachMatieres'])->name('etudiants.matieres.attach');
	Route::post('/etudiants/{etudiant}/matieres/sync', [EtudiantsController::class, 'syncMatieres'])->name('etudiants.matieres.sync');

	// Routes pour les relevés de notes
	Route::get('/etudiant/{id}/releve', [ReleveNotesController::class, 'preview'])->name('releve.preview');
	Route::get('/etudiant/{id}/releve/pdf', [ReleveNotesController::class, 'show'])->name('releve.pdf');

	// Routes CRUD pour les Enseignants
	Route::get('/enseignants', [EnseignantController::class, 'index'])->name('enseignants.index');
	Route::get('/enseignants/create', [EnseignantController::class, 'create'])->name('enseignants.create');
	Route::post('/enseignants', [EnseignantController::class, 'store'])->name('enseignants.store');
	Route::get('/enseignants/{enseignant}', [EnseignantController::class, 'show'])->name('enseignants.show');
	Route::get('/enseignants/{enseignant}/edit', [EnseignantController::class, 'edit'])->name('enseignants.edit');
	Route::put('/enseignants/{enseignant}', [EnseignantController::class, 'update'])->name('enseignants.update');
	Route::delete('/enseignants/{enseignant}', [EnseignantController::class, 'destroy'])->name('enseignants.destroy');

	// routes pour gérer les matières liées aux enseignants
	Route::post('/enseignants/{enseignant}/matieres/attach', [EnseignantController::class, 'attachMatieres'])->name('enseignants.matieres.attach');
	Route::post('/enseignants/{enseignant}/matieres/sync', [EnseignantController::class, 'syncMatieres'])->name('enseignants.matieres.sync');
});

// Auth routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// (doublons supprimés) — ces routes sont déjà déclarées plus haut dans le groupe protégé par auth.

