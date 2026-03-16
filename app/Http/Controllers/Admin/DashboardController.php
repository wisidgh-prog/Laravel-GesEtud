<?php
// app/Http/Controllers/Admin/DashboardController.php
// Affiche les statistiques globales pour l'administrateur
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Matiere;
use App\Models\Note;
class DashboardController extends Controller
{
    public function index()
    {
    // Compter les etudiants (pas les admins)
        // where('role', 'etudiant') filtre uniquement les etudiants
        $nbEtudiants = User::where('role', 'etudiant')->count();
        // Recuperer tous les etudiants avec leur nombres de notes
        // withCount('notes') ajoute une colonne notes_count a chaque user
        $etudiants = User::where('role', 'etudiant')
        ->withCount('notes')
        ->get();
        // Calculer la moyenne de chaque etudiant et l'ajouter a l'objet
        // map() transforme chaque element de la collection
        $etudiants = $etudiants->map(function ($etudiant) {
        $etudiant->moyenne_calc = $etudiant->moyenne()
        ? round($etudiant->moyenne(), 2)
        : 'Aucune note';
        return $etudiant;
        });
        // Moyenne generale de toutes les notes de la BDD
        $moyenneGenerale = Note::avg('note')
        ? round(Note::avg('note'), 2)
        : null;
        $nbMatieres = Matiere::count();
        return view('admin.dashboard', compact(
        'nbEtudiants', 'etudiants', 'moyenneGenerale', 'nbMatieres'
                ));
    }
}
