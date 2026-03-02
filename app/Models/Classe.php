<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classe extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'niveau'];

    public function etudiants()
    {
        return $this->hasMany(Etudiants::class);
    }
}
