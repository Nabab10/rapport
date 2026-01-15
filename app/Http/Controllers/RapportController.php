<?php

namespace App\Http\Controllers;

use App\Models\Rapport;
use App\Models\Arrondissement;
use App\Models\General;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function index($id)
    {
        $arrondissement = Arrondissement::with('commune.departement')->findOrFail($id);
        $general = General::where('arrondissement_id', $id)
            ->where('statut', '0')
            ->first();
        
        return view('arrondissement.details.index', compact('arrondissement', 'general'));
    }
}
