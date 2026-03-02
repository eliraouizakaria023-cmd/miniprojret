<?php

namespace App\Http\Controllers;

use App\Models\Etudiants;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Enseignant;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard
     */
    public function index()
    {
        // Vérifier que l'utilisateur est administrateur
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        // Total counts
        $totalEtudiants = Etudiants::count();
        $totalClasses = Classe::count();
        $totalMatieres = Matiere::count();
        $totalEnseignants = Enseignant::count();

        // General average of the establishment
        $moyenneGenerale = DB::table('etudiant_matiere')
            ->avg('note');

        // Class with the best average
        $classesMoyennes = Classe::with('etudiants')
            ->get()
            ->map(function($classe) {
                $moyenneClasse = $classe->etudiants()
                    ->join('etudiant_matiere', 'etudiants.id', '=', 'etudiant_matiere.etudiant_id')
                    ->avg('etudiant_matiere.note');

                return [
                    'classe' => $classe,
                    'moyenne' => $moyenneClasse ?? 0,
                    'nombre_etudiants' => $classe->etudiants->count()
                ];
            })
            ->sortByDesc('moyenne')
            ->first();

        $meilleureClasse = $classesMoyennes['classe'] ?? null;
        $meilleureMoyenne = $classesMoyennes['moyenne'] ?? 0;
        $nombreEtudiantsTop = $classesMoyennes['nombre_etudiants'] ?? 0;

        // Additional statistics
        $etudiantsParClasse = Classe::with('etudiants')
            ->get()
            ->map(function($classe) {
                return [
                    'nom' => $classe->nom,
                    'nombre' => $classe->etudiants->count()
                ];
            });

        return view('dashboard.index', compact(
            'totalEtudiants',
            'totalClasses',
            'totalMatieres',
            'totalEnseignants',
            'moyenneGenerale',
            'meilleureClasse',
            'meilleureMoyenne',
            'nombreEtudiantsTop',
            'etudiantsParClasse'
        ));
    }
}
