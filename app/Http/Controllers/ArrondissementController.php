<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Arrondissement;

class ArrondissementController extends Controller
{
    public function index()
    {
        $arrondissements = Arrondissement::paginate(10);
        return view('arrondissement.index', compact('arrondissements'));
    }
}
