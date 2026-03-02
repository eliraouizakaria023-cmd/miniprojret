<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Etudiants;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // charger la classe pour chaque étudiant
        return Etudiants::with('classe')->get();
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Etudiants::with('classe')->findOrFail($id);
    }
}
