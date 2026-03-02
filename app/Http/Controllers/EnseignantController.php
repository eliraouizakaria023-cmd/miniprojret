<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Matiere;
use Illuminate\Http\Request;

class EnseignantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enseignants = Enseignant::with('matieres')->get();
        return view('enseignants.index', compact('enseignants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matieres = Matiere::all();
        return view('enseignants.create', compact('matieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:enseignants',
            'specialite' => 'nullable|string|max:255',
            'matieres' => 'nullable|array',
        ]);

        $enseignant = Enseignant::create($validated);

        if ($request->has('matieres') && is_array($request->matieres)) {
            $enseignant->matieres()->sync($request->matieres);
        }

        return redirect()->route('enseignants.show', $enseignant)->with('success', 'Enseignant créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Enseignant $enseignant)
    {
        $enseignant->load('matieres');
        $matieres = $enseignant->matieres()->with('etudiants')->get();

        return view('enseignants.show', compact('enseignant', 'matieres'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enseignant $enseignant)
    {
        $matieres = Matiere::all();
        $enseignant->load('matieres');
        $matieresIds = $enseignant->matieres->pluck('id')->toArray();

        return view('enseignants.edit', compact('enseignant', 'matieres', 'matieresIds'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enseignant $enseignant)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:enseignants,email,' . $enseignant->id,
            'specialite' => 'nullable|string|max:255',
            'matieres' => 'nullable|array',
        ]);

        $enseignant->update($validated);

        if ($request->has('matieres') && is_array($request->matieres)) {
            $enseignant->matieres()->sync($request->matieres);
        }

        return redirect()->route('enseignants.show', $enseignant)->with('success', 'Enseignant mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enseignant $enseignant)
    {
        $enseignant->delete();
        return redirect()->route('enseignants.index')->with('success', 'Enseignant supprimé avec succès');
    }

    /**
     * Attach matieres to enseignant
     */
    public function attachMatieres(Request $request, Enseignant $enseignant)
    {
        $validated = $request->validate([
            'matieres' => 'required|array',
            'matieres.*' => 'exists:matieres,id'
        ]);

        $enseignant->matieres()->attach($validated['matieres']);

        return redirect()->route('enseignants.show', $enseignant)->with('success', 'Matières ajoutées avec succès');
    }

    /**
     * Sync matieres for enseignant
     */
    public function syncMatieres(Request $request, Enseignant $enseignant)
    {
        $validated = $request->validate([
            'matieres' => 'nullable|array',
            'matieres.*' => 'exists:matieres,id'
        ]);

        $enseignant->matieres()->sync($validated['matieres'] ?? []);

        return redirect()->route('enseignants.show', $enseignant)->with('success', 'Matières mises à jour avec succès');
    }
}
