<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Etudiants;
use App\Models\Enseignant;

class Matiere extends Model
{
    use HasFactory;

    protected $fillable=['id','nom','coefficient'];

    public function etudiants()
    {
        // pivot table and keys explicit to match migration 'etudiant_matiere'
        return $this->belongsToMany(Etudiants::class, 'etudiant_matiere', 'matiere_id', 'etudiant_id');
    }

    public function enseignants()
    {
        return $this->belongsToMany(Enseignant::class, 'enseignant_matiere', 'matiere_id', 'enseignant_id');
    }

    public function getEtudiantCount()
    {
        return $this->etudiants()->count();
    }
}
