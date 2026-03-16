<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Matiere;
class MatiereController extends Controller
{
    // GET /admin/matieres — liste toutes les matieres
    public function index()
    {
        // withCount('notes') ajoute combien de notes utilise chaque matiere
        $matieres = Matiere::withCount('notes')->orderBy('nom')->get();
        return view('admin.matieres.index', compact('matieres'));
    }
    // GET /admin/matieres/create — formulaire de creation
    public function create()
    {
        return view('admin.matieres.form');
        
    }
    // POST /admin/matieres — enregistrer la nouvelle matiere
    public function store(Request $request)
    {
        $validated = $request->validate([
        'nom' => 'required|string|max:100|unique:matieres,nom',
        // unique:matieres,nom : le nom doit etre unique dans la table matieres
    ]);

        Matiere::create($validated);
        return redirect()->route('admin.matieres.index')
        ->with('succes', 'Matiere creee !');

    }
    // GET /admin/matieres/{matiere}/edit — formulaire de modification
    public function edit(Matiere $matiere)
    {
        return view('admin.matieres.form', compact('matiere'));
    }
    // PUT /admin/matieres/{matiere} — enregistrer la modification
    public function update(Request $request, Matiere $matiere)
    {
        $validated = $request->validate([
        // ignore:matieres,nom,{id} : unique sauf pour elle-meme
        'nom' => 'required|string|max:100|unique:matieres,nom,' . $matiere->id,
    ]);
        $matiere->update($validated);
        return redirect()->route('admin.matieres.index')
        ->with('succes', 'Matiere modifiee !');
    }
    // DELETE /admin/matieres/{matiere} — supprimer
    public function destroy(Matiere $matiere)
    {
        // cascadeOnDelete dans la migration supprime aussi toutes les notes liees
        $matiere->delete();
        return redirect()->route('admin.matieres.index')
        ->with('succes', 'Matiere supprimee.');
    }
}
