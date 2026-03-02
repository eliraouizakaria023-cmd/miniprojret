<?php

namespace App\Http\Controllers;

use App\Models\Etudiants;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReleveNotesController extends Controller
{
    /**
     * Générer le relevé de notes au format PDF
     */
    public function show($id)
    {
        // Récupérer l'étudiant avec ses matières
        $etudiant = Etudiants::with('matieres')->findOrFail($id);

        // Vérifier l'accès : seul l'étudiant lui-même, son enseignant ou l'admin peuvent voir
        if (auth()->check()) {
            $user = auth()->user();

            // Admin ou enseignant peuvent voir tous les relevés
            if (!($user->isAdmin() || $user->isEnseignant())) {
                // Les étudiants ne peuvent voir que leur propre relevé
                if ($user->id !== $etudiant->id) {
                    abort(403, 'Accès refusé.');
                }
            }
        } else {
            abort(403, 'Authentification requise.');
        }

        // Calculer la moyenne
        $moyenne = $etudiant->moyenne();

        // Déterminer la mention basée sur la moyenne
        $mention = $this->getMention($moyenne);

        // Préparer les données pour la vue
        $data = [
            'etudiant' => $etudiant,
            'moyenne' => $moyenne,
            'mention' => $mention,
        ];

        // Générer le PDF
        $pdf = Pdf::loadView('releve-notes-pdf', $data);

        return $pdf->download("releve-notes-{$etudiant->nom}.pdf");
    }

    /**
     * Déterminer la mention selon la moyenne
     */
    private function getMention($moyenne)
    {
        if ($moyenne >= 16) {
            return 'Très Bien';
        } elseif ($moyenne >= 14) {
            return 'Bien';
        } elseif ($moyenne >= 12) {
            return 'Assez Bien';
        } elseif ($moyenne >= 10) {
            return 'Passable';
        } else {
            return 'Non admis';
        }
    }

    /**
     * Afficher le relevé de notes en HTML (page web)
     */
    public function preview($id)
    {
        $etudiant = Etudiants::with('matieres')->findOrFail($id);

        // Vérifier l'accès
        if (auth()->check()) {
            $user = auth()->user();
            if (!($user->isAdmin() || $user->isEnseignant())) {
                if ($user->id !== $etudiant->id) {
                    abort(403, 'Accès refusé.');
                }
            }
        } else {
            abort(403, 'Authentification requise.');
        }

        $moyenne = $etudiant->moyenne();
        $mention = $this->getMention($moyenne);

        return view('releve-notes-preview', compact('etudiant', 'moyenne', 'mention'));
    }
}
