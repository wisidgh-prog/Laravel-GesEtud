<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MatiereController;

// Page d'acceuil (vue generale, pas de role requis)
Route::get('/', function () {
    return view('acceuil');
})->name('home');

// Routes etudiant 
// 'auth' DOIT etre en premier — verifie la connexion avant de verifier le role
// Sans 'auth', CheckRole essaie de lire auth()->user() sur un visiteur et plante
Route::middleware(['auth', 'role:etudiant'])->group(function () {
   // GET /dashboard — affiche les notes de l'etudiant
    Route::get('/dashboard', [NoteController::class, 'index'])
         ->name('dashboard');
    // GET /notes/create — formulaire de creation d'une note
    Route::get('/notes/create', [NoteController::class, 'create'])
         ->name('notes.create');
    // POST /notes — enregistrer la nouvelle note
    Route::post('/notes', [NoteController::class, 'store'])
         ->name('notes.store');
    // GET /notes/{note}/edit — formulaire de modification d'une note
    Route::get('/notes/{note}/edit', [NoteController::class, 'edit'])
         ->name('notes.edit');
    // PUT /notes/{note} — enregistrer la modification d'une note
    Route::put('/notes/{note}', [NoteController::class, 'update'])
         ->name('notes.update');
    // DELETE /notes/{note} — supprimer une note
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])
         ->name('notes.destroy');
});

//  Routes admin — prefixe 'admin' dans l'URL et nom de route commence par 'admin.'
Route::middleware(['auth', 'role:admin'])
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {
         Route::get('/dashboard', [DashboardController::class, 'index'])
              ->name('dashboard');
         Route::resource('matieres', MatiereController::class);
     });

// Routes profil Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
