<?php

namespace App\Http\Controllers;

use App\Models\Rapport;
use Illuminate\Http\Request;

class RapportController extends Controller
{
   public function index()
{
    // Récupérer tous les rapports
    $rapports = Rapport::all(); 

    // Passer les rapports à la vue
    return view('pages.rapport', compact('rapports'));
}
}
