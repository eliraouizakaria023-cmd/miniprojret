<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Matiere;

class Etudiants extends Model
{
    use HasFactory;

    protected $fillable=['nom','age','email','classe_id'];

    public function matieres()
    {
        return $this->belongsToMany(Matiere::class, 'etudiant_matiere', 'etudiant_id', 'matiere_id')
                    ->withPivot('note')
                    ->withTimestamps();
    }

    public function moyenne()
    {
        return $this->matieres()->avg('note');
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    /**
     * Scope pour étudiants ayant au moins une note >= 10
     */
    public function scopeAdmis($query)
    {
        return $query->whereHas('matieres', function($q) {
            $q->where('note', '>=', 10);
        });
    }

}

