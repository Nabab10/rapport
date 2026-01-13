<?php
namespace App\Http\Controllers;

use App\Models\Arrondissement;
use App\Models\Commune;
 use App\Models\Rapport;
use App\Models\Departement;
use Illuminate\Http\Request;

class ArrondissementController extends Controller
{

public function index()
{
    // Arrondissements avec commune et département + nombre de rapports par arrondissement
    $arrondissements = Arrondissement::with('commune.departement')
        ->withCount('rapports')
        ->orderBy('nom')
        ->paginate(12);

    $departements = Departement::all();

    // Nombre total de rapports
    $totalRapports = Rapport::count();

    return view('arrondissement.index', compact('arrondissements', 'departements', 'totalRapports'));
}





    public function store(Request $request)
{
    $request->validate([
        'departement_id' => 'required|exists:departements,id',
        'commune' => 'required|string|max:255',
        'arrondissement' => 'required|string|max:255',
    ]);

    // Créer ou récupérer la commune
    $commune = Commune::firstOrCreateByName($request->commune, $request->departement_id);

    // Vérifier si l'arrondissement existe déjà
    if (Arrondissement::existsByName($request->arrondissement, $commune->id)) {
        return redirect()->back()
            ->withInput()
            ->with('alert', [
                'type' => 'error',
                'message' => 'Cet arrondissement existe déjà pour cette commune.'
            ])
            ->with('showAddModal', true); // ouvre le modal automatiquement
    }

    // Créer l'arrondissement
    Arrondissement::create([
        'nom' => $request->arrondissement,
        'commune_id' => $commune->id,
    ]);

    return redirect()->back()->with('alert', [
        'type' => 'success',
        'message' => 'Arrondissement ajouté avec succès !'
    ]);
}



    // AJAX pour communes existantes
    public function getCommunes($departementId) {
        $communes = Commune::where('departement_id', $departementId)->get(['id','nom']);
        return response()->json($communes);
    }

    // AJAX pour arrondissements existants
    public function getArrondissements(Request $request) {
        $communeName = $request->query('commune');
        $departementId = $request->query('departement_id');

        $commune = Commune::where('nom', $communeName)
                          ->where('departement_id', $departementId)
                          ->first();

        $arrondissements = $commune 
            ? Arrondissement::where('commune_id', $commune->id)->get(['id','nom'])
            : [];

        return response()->json($arrondissements);
    }

   public function search(Request $request)
{
    $search = strtolower($request->input('query')); 

    $arrondissements = Arrondissement::with('commune.departement')
    ->withCount('rapports')
    ->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
    ->orWhereHas('commune', function($q) use ($search) {
        $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"]);
    })
    ->orWhereHas('commune.departement', function($q) use ($search) {
        $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"]);
    })
    ->orderBy('nom')
    ->get();


    return response()->json($arrondissements);
}

}
