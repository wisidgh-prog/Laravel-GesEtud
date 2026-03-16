<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\User;
use App\Models\Matiere;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    //verif de la connection pour afficher le dashboard
   public function index()
{
    $etudiant = Auth::user();

    $notes = $etudiant->notes()
                      ->with('matiere')
                      ->orderBy('created_at', 'desc')
                      ->get();

    $moyenne = $etudiant->moyenne()
              ? round($etudiant->moyenne(), 2)
              : null;

    // Ajouter $matieres — necessaire pour les selects dans les modals
    $matieres = Matiere::orderBy('nom')->get();

    return view('etudiant.dashboard', compact('notes', 'moyenne', 'matieres'));
}

    // c'est la verif avant l'affichage du formulaire d'ajout de note
    public function create()
    {
        // On recupere toutes les matieres pour remplir le <select>
        $matieres = Matiere::orderBy('nom')->get();
        return view('etudiant.note_form', compact('matieres'));
    }

    // enregistrer la  note
        public function store(Request $request)
    {
    // validate() verifie les donnees du formulaire


        $validated = $request->validate([
        'matiere_id' => 'required|exists:matieres,id', // doit exister dans la table
        'note' => 'required|numeric|min:0|max:20', //marge pour la note entre 0 et 20
        ]);

        // Creer la note en ajoutant l'ID de l'etudiant connecte
        Note::create([
        'user_id' => Auth::id(), // ID de l'etudiant connecte
        'matiere_id' => $validated['matiere_id'],
        'note' => $validated['note'],
        ]);

        // Rediriger vers le dashboard avec un message de succes
        return redirect()->route('dashboard')
        ->with('succes', 'Note ajoutee avec succes !');
    }

    //  formulaire de modification
    public function edit(Note $note)
    {
        // on verifier que l'id de l'etudiant correspond a l'user_id de la note a modifier

        if ($note->user_id !== Auth::id()) {
        abort(403, 'Vous ne pouvez pas modifier cette note.');
        }
            // On recupere toutes les matieres pour remplir le <select>
        $matieres = Matiere::orderBy('nom')->get();

        // On passe aussi $note pour pre-remplir le formulaire
        return view('etudiant.note_form', compact('note', 'matieres'));
    }

    //  enregistre la modification
    public function update(Request $request, Note $note)
    {
        if ($note->user_id !== Auth::id()) {
        abort(403);
        }
         // Valider les nouvelles donnees du formulaire
        $validated = $request->validate([
        'matiere_id' => 'required|exists:matieres,id',// doit exister dans la table
        'note' => 'required|numeric|min:0|max:20',//marge pour la note entre 0 et 20
        ]);
        // Mettre a jour la note avec les nouvelles donnees
        $note->update($validated);
        return redirect()->route('dashboard')
        ->with('succes', 'Note modifiee avec succes !');
    }
    //  supprime la note
    public function destroy(Note $note)
    {
        // on verifier que l'id de l'etudiant correspond a l'user_id de la note a supprimer
        if ($note->user_id !== Auth::id()) {
        abort(403);
        }
        // Supprimer la note
        $note->delete();
        return redirect()->route('dashboard')
        ->with('succes', 'Note supprimee.');
    }
}
