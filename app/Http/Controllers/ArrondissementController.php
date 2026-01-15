<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\View;

use App\Models\Arrondissement;
use App\Models\Commune;
use App\Models\Rapport;
use App\Models\Departement;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RapportsExport;
use PDF;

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
                'message' => 'Arrondissement ajouté avec succès !',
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
            $query->where(function ($q) use ($searchLower) {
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
        $arrondissement = Arrondissement::with('rapports')->findOrFail($id);
        return view('arrondissement.datapart.details', compact('arrondissement'));
    }
    
    public function searchRapports(Request $request, $id)
{
    $query = strtolower($request->input('query'));
    $date = $request->input('date'); // <-- la date du filtre

    $arrondissement = Arrondissement::with(['rapports' => function($q) use ($query, $date) {
        if ($query) {
            $q->whereRaw('LOWER(original_name) LIKE ?', ["%{$query}%"])
              ->orWhereRaw('LOWER(file_word) LIKE ?', ["%{$query}%"]);
        }

        if ($date) {
            $q->whereDate('created_at', $date); // Filtre par date de création
        }

        $q->orderBy('created_at', 'desc'); // optionnel : ordre par date
    }])->findOrFail($id);

    $html = view('arrondissement.datapart.partials.rapports_table', compact('arrondissement'))->render();

    return response()->json(['html' => $html]);
}

    public function exportRapports(Request $request, $id)
{
    $arrondissement = Arrondissement::findOrFail($id);
    $querySearch = strtolower($request->input('search'));
    $date = $request->input('date');
    $format = $request->input('format');

    $rapportsQuery = $arrondissement->rapports()->when($querySearch, function($q) use ($querySearch) {
        $q->whereRaw('LOWER(original_name) LIKE ?', ["%{$querySearch}%"])
          ->orWhereRaw('LOWER(file_word) LIKE ?', ["%{$querySearch}%"]);
    })->when($date, function($q) use ($date) {
        $q->whereDate('created_at', $date);
    })->orderBy('created_at', 'desc')->get();

    if ($format === 'excel') {
        return Excel::download(new RapportsExport($rapportsQuery), 'rapports.xlsx');
    } elseif ($format === 'pdf') {
        $pdf = PDF::loadView('arrondissement.datapart.exports.rapports_pdf', compact('rapportsQuery', 'arrondissement'));
        return $pdf->download('rapports.pdf');
    }

    return redirect()->back()->with('error', 'Format non supporté.');
}





}
