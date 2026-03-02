<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiants; // ← IMPORTANT

class EtudiantsController extends Controller
{

    public function index(Request $request)
    {
        // base query avec eager loading
        $query = Etudiants::with(['classe','matieres']);

        // recherche par nom
        if ($request->search) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        // filtre par classe (optionnel)
        if ($request->classe_id) {
            $query->where('classe_id', $request->classe_id);
        }

        // tri dynamique
        if ($request->sort) {
            $allowed = ['nom', 'email', 'age'];
            if (in_array($request->sort, $allowed)) {
                $query->orderBy($request->sort);
            }
        }

        $etudiants = $query->paginate(5)->withQueryString();

        $classes = \App\Models\Classe::withCount('etudiants')->get();
        $matieres = \App\Models\Matiere::withCount('etudiants')->get();

        return view('etudiants.index', compact('etudiants','classes','matieres'));
    }

    public function create()
    {
        $classes = \App\Models\Classe::all();
        // récupérer la liste des matières pour pouvoir les cocher/notes
        $matieres = \App\Models\Matiere::all();
        return view('etudiants.create', compact('classes','matieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'email' => 'required|email|unique:etudiants,email',
            'classe_id' => 'nullable|exists:classes,id',
            'matiere_ids' => 'array',
            'matiere_ids.*' => 'exists:matieres,id',
            'notes' => 'array',
            'notes.*' => 'nullable|numeric|min:0|max:20',
        ]);

        $etudiant = Etudiants::create([
            'nom' => $request->nom,
            'age' => $request->age,
            'email' => $request->email,
            'classe_id' => $request->classe_id,
        ]);

        // si des matières ont été sélectionnées, on attache avec la note
        if ($request->has('matiere_ids')) {
            $attach = [];
            foreach ($request->matiere_ids as $matiereId) {
                $note = $request->input('notes.' . $matiereId);
                $attach[$matiereId] = ['note' => $note];
            }
            $etudiant->matieres()->attach($attach);
        }

        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant ajouté avec succès !');
    }

    public function show(Etudiants $etudiant)
    {
        return view('etudiants.show', compact('etudiant'));
    }

    public function edit(Etudiants $etudiant)
    {
        $classes = \App\Models\Classe::all();
        return view('etudiants.edit', compact('etudiant','classes'));
    }



    public function update(Request $request, Etudiants $etudiant)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'email' => 'required|email|unique:etudiants,email,' . $etudiant->id,
            'classe_id' => 'nullable|exists:classes,id',
        ]);

        $etudiant->update([
            'nom' => $request->nom,
            'age' => $request->age,
            'email' => $request->email,
            'classe_id' => $request->classe_id,
        ]);

        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant mis à jour avec succès !');
    }

    public function destroy(Etudiants $etudiant)
    {
        // si le modèle utilise SoftDeletes, cela fera un soft delete
        $etudiant->delete();

        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant supprimé avec succès !');
    }

    /**
     * Restaurer un étudiant supprimé (soft delete)
     */
    public function restore($id)
    {
        $etudiant = Etudiants::withTrashed()->findOrFail($id);
        $etudiant->restore();
        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant restauré !');
    }

    // exemples d'opérations de liaison many-to-many :
    // $etudiant->matieres()->attach([1,2]);        // ajouter
    // $etudiant->matieres()->detach(1);            // supprimer une matière
    // $etudiant->matieres()->sync([1,3,4]);        // synchroniser la liste

    public function attachMatieres(Request $request, Etudiants $etudiant)
    {
        $etudiant->matieres()->attach($request->input('matiere_ids', []));
        return back()->with('success', 'Matières ajoutées.');
    }

    public function syncMatieres(Request $request, Etudiants $etudiant)
    {
        $etudiant->matieres()->sync($request->input('matiere_ids', []));
        return back()->with('success', 'Matières synchronisées.');
    }
}
