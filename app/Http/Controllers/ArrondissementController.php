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
        ], [
            'departement_id.required' => 'Le département est requis.',
            'departement_id.exists' => 'Le département sélectionné est invalide.',

            'commune.required' => 'La commune est requise.',
            'commune.string' => 'La commune doit être une chaîne de caractères.',
            'commune.max' => 'La commune ne doit pas dépasser :max caractères.',

            'arrondissement.required' => "L'arrondissement est requis.",
            'arrondissement.string' => "L'arrondissement doit être une chaîne de caractères.",
            'arrondissement.max' => "L'arrondissement ne doit pas dépasser :max caractères.",
        ]);

        $commune = Commune::firstOrCreateByName($request->commune, $request->departement_id);

     
        if (Arrondissement::existsByName($request->arrondissement, $commune->id)) {
            $message = 'Cet arrondissement existe déjà pour cette commune.';
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 409);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['arrondissement' => $message]);
        }

        $arrondissement = Arrondissement::create([
            'nom' => $request->arrondissement,
            'commune_id' => $commune->id,
        ]);
     
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' =>'Arrondissement ajouté avec succès !',
                'data' => $arrondissement
            ], 201);
        }
        return redirect()->back();
    }
   
    public function getArrondissements(Request $request)
    {
        $communeName = $request->query('commune');
        $departementId = $request->query('departement_id');

        $commune = Commune::where('nom', $communeName)
            ->where('departement_id', $departementId)
            ->first();

        $arrondissements = $commune
            ? Arrondissement::where('commune_id', $commune->id)->get(['id', 'nom'])
            : [];

        return response()->json($arrondissements);
    }

    public function search(Request $request)
    {
        $search = strtolower($request->input('query'));

        $arrondissements = Arrondissement::with('commune.departement')
            ->withCount('rapports')
            ->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
            ->orWhereHas('commune', function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"]);
            })
            ->orWhereHas('commune.departement', function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"]);
            })
            ->orderBy('nom')
            ->get();


        return response()->json($arrondissements);
    }

    public function getDatapart(Request $request)
    {
        $search = $request->input('search');
        
        $query = Arrondissement::with('commune.departement')
            ->withCount('rapports');

        if ($search) {
            $searchLower = strtolower($search);
            $query->where(function($q) use ($searchLower) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$searchLower}%"])
                  ->orWhereHas('commune', function ($q) use ($searchLower) {
                      $q->whereRaw('LOWER(nom) LIKE ?', ["%{$searchLower}%"]);
                  })
                  ->orWhereHas('commune.departement', function ($q) use ($searchLower) {
                      $q->whereRaw('LOWER(nom) LIKE ?', ["%{$searchLower}%"]);
                  });
            });
        }

        $arrondissements = $query->orderBy('nom')->paginate(12);

        $html = view('arrondissement.datapart.index', compact('arrondissements'))->render();
        
     
        if ($arrondissements->hasPages()) {
            $pagination = '<div class="d-flex justify-content-end mt-5">' . 
                         $arrondissements->links('pagination.custom')->render() . 
                         '</div>';
            $html .= $pagination;
        }
        
        return $html;
    }

    public function details($id)
{
    // Récupérer l'arrondissement avec ses rapports
    $arrondissement = Arrondissement::with('rapports')->findOrFail($id);

    return view('arrondissement.datapart.details', compact('arrondissement'));
}

}
