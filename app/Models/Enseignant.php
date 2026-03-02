<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Enseignant extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'email', 'specialite'];

    public function matieres()
    {
        return $this->belongsToMany(Matiere::class, 'enseignant_matiere', 'enseignant_id', 'matiere_id');
    }

    public function getStudentCountPerMatiere()
    {
        return $this->matieres()
            ->withCount(['etudiants' => function($query) {

            }])
            ->get();
    }
}
