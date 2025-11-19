<?php

namespace App\Http\Controllers;

use Exception;

use App\Models\PointStatique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ConversionController extends Controller
{
    
    public function index()
    {
        $sessionId = Session::getId();
        
        // Récupérer les points statiques de la session depuis la base de données
        $pointsStatiques = PointStatique::where('session_id', $sessionId)->get();
        $pointsData = $pointsStatiques->map(function($point) {
            return [
                'nom' => $point->nom,
                'latitude' => $point->latitude,
                'longitude' => $point->longitude,
            ];
        })->toArray();
       
        $savedSections = [
            'infos_generales' => Session::get('rapport_draft_infos_generales', []),
            'points_statique' => !empty($pointsData) ? ['points_statique' => $pointsData] : [],
        ];
        
        return view('arrondissement.index', compact('savedSections'));
    }

    public function upload(Request $request)
    {
       
        $request->validate([
            'client' => 'required|string|max:255',
            'arrondissement' => 'required|string|max:255',
            'commune' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'type_zone' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'heure_debut_matine' => 'required|string',
            'heure_fin_matine' => 'required|string',
            'heure_debut_soiree' => 'required|string',
            'heure_fin_soiree' => 'required|string',
            'objet_campagne' => 'required|string',
            'operateur_concerne' => 'required|string|max:255',
            'date_mesures' => 'required|date',
            'tranche_horaire_mesures' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $infosGenerales = Session::get('rapport_draft_infos_generales', []);
            
         
            $data = array_merge($infosGenerales, [
                'client' => $request->input('client'),
                'arrondissement' => $request->input('arrondissement'),
                'commune' => $request->input('commune'),
                'departement' => $request->input('departement'),
                'pays' => $request->input('pays'),
                'type_zone' => $request->input('type_zone'),
                'date_debut' => $request->input('date_debut'),
                'date_fin' => $request->input('date_fin'),
                'heure_debut_matine' => $request->input('heure_debut_matine'),
                'heure_fin_matine' => $request->input('heure_fin_matine'),
                'heure_debut_soiree' => $request->input('heure_debut_soiree'),
                'heure_fin_soiree' => $request->input('heure_fin_soiree'),
                'objet_campagne' => $request->input('objet_campagne'),
                'operateur_concerne' => $request->input('operateur_concerne'),
                'date_mesures' => $request->input('date_mesures'),
                'tranche_horaire_mesures' => $request->input('tranche_horaire_mesures'),
            ]);
    
            $pdf = PDF::loadView('pdf.page-garde', compact('data'));
            $clean = fn($string) => preg_replace('/[\/\\\:\*\?"<>\|]/', '', $string);
            $client = strtoupper($data['client']);
            $arr = strtoupper($data['arrondissement']);
            $comm = strtoupper($data['commune']);
            $dep = strtoupper($data['departement']);
            $fileName = "RAPPORT_{$clean($client)}_{$clean($arr)}_{$clean($comm)}_{$clean($dep)}.pdf";
            
            // Sauvegarder le PDF
            $filePath = storage_path("app/public/{$fileName}");
            $pdf->save($filePath);

            DB::commit();

            $downloadUrl = asset('storage/' . rawurlencode($fileName));

            return response()->json([
                'download_url' => $downloadUrl,
                'file_name' => $fileName,
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la génération du rapport PDF', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(), 
            ]);

            return response()->json([
                'message' => 'Une erreur est survenue lors de la génération du rapport PDF.',
            ], 500);
        }
    }

    public function saveSection(Request $request)
    {
        try {
            $section = $request->input('section');
            $sessionKey = 'rapport_draft_' . $section;
            
            // Récupérer les données existantes de la session
            $existingData = Session::get($sessionKey, []);
            
            // Préparer les données de la section
            $sectionData = [];
            
            switch ($section) {
                case 'infos_generales':
                    $sectionData = [
                        'client' => $request->input('client'),
                        'arrondissement' => $request->input('arrondissement'),
                        'commune' => $request->input('commune'),
                        'departement' => $request->input('departement'),
                        'pays' => $request->input('pays'),
                        'type_zone' => $request->input('type_zone'),
                        'date_debut' => $request->input('date_debut'),
                        'date_fin' => $request->input('date_fin'),
                        'heure_debut_matine' => $request->input('heure_debut_matine'),
                        'heure_fin_matine' => $request->input('heure_fin_matine'),
                        'heure_debut_soiree' => $request->input('heure_debut_soiree'),
                        'heure_fin_soiree' => $request->input('heure_fin_soiree'),
                        'objet_campagne' => $request->input('objet_campagne'),
                        'operateur_concerne' => $request->input('operateur_concerne'),
                        'date_mesures' => $request->input('date_mesures'),
                        'tranche_horaire_mesures' => $request->input('tranche_horaire_mesures'),
                    ];
                    break;
                    
                case 'points_statique':
                    // Valider les données
                    $pointsData = json_decode($request->input('points_statique'), true);
                    
                    if (!is_array($pointsData) || empty($pointsData)) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Aucun point statique à enregistrer.',
                        ], 400);
                    }
                    
                    // Valider chaque point
                    $noms = [];
                    foreach ($pointsData as $point) {
                        if (empty($point['nom']) || empty($point['latitude']) || empty($point['longitude'])) {
                            return response()->json([
                                'status' => 'error',
                                'message' => 'Tous les champs (Nom, Latitude, Longitude) sont requis pour chaque point.',
                            ], 400);
                        }
                        
                        // Vérifier les doublons de noms
                        $nomLower = strtolower(trim($point['nom']));
                        if (in_array($nomLower, $noms)) {
                            return response()->json([
                                'status' => 'error',
                                'message' => 'Le nom "' . $point['nom'] . '" existe déjà. Veuillez choisir un nom différent.',
                            ], 400);
                        }
                        $noms[] = $nomLower;
                    }
                    
                    DB::beginTransaction();
                    try {
                        $sessionId = Session::getId();
                        
                        // Supprimer les anciens points statiques de cette session
                        PointStatique::where('session_id', $sessionId)->delete();
                        
                        // Créer les nouveaux points statiques
                        foreach ($pointsData as $point) {
                            PointStatique::create([
                                'nom' => trim($point['nom']),
                                'latitude' => trim($point['latitude']),
                                'longitude' => trim($point['longitude']),
                                'session_id' => $sessionId,
                            ]);
                        }
                        
                        DB::commit();
                        
                        // Sauvegarder aussi dans la session pour compatibilité
                        $sectionData = ['points_statique' => $pointsData];
                        
                    } catch (\Exception $e) {
                        DB::rollBack();
                        Log::error('Erreur lors de l\'enregistrement des points statiques en base', [
                            'message' => $e->getMessage(),
                            'trace' => $e->getTraceAsString(),
                        ]);
                        
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Une erreur est survenue lors de l\'enregistrement des points statiques.',
                        ], 500);
                    }
                    break;
                    
                case 'cartographie':
                    // Gérer les fichiers d'images
                    $imagePaths = [];
                    if ($request->hasFile('cartographie_zone')) {
                        $path = $request->file('cartographie_zone')->store('temp/cartographie', 'public');
                        $imagePaths['cartographie_zone'] = $path;
                    }
                    if ($request->hasFile('cartographie_points')) {
                        $path = $request->file('cartographie_points')->store('temp/cartographie', 'public');
                        $imagePaths['cartographie_points'] = $path;
                    }
                    $sectionData = array_merge($existingData, $imagePaths);
                    break;
                    
                case 'niveaux_champ':
                    // Gérer les fichiers d'images et les notes
                    $imagePaths = [];
                    $notes = [];
                    
                    $fields = ['niveau_champ_2g', 'niveau_champ_3g', 'niveau_champ_4g', 'niveau_champ_4g_800'];
                    foreach ($fields as $field) {
                        if ($request->hasFile($field)) {
                            $path = $request->file($field)->store('temp/niveaux_champ', 'public');
                            $imagePaths[$field] = $path;
                        }
                        $noteField = 'note_' . $field;
                        if ($request->has($noteField)) {
                            $notes[$noteField] = $request->input($noteField);
                        }
                    }
                    $sectionData = array_merge($existingData, $imagePaths, $notes);
                    break;
                    
                case 'notes_tableaux':
                    $sectionData = [
                        'note_tableau_voix' => $request->input('note_tableau_voix'),
                        'note_tableau_sms' => $request->input('note_tableau_sms'),
                        'note_tableau_http_web_3g' => $request->input('note_tableau_http_web_3g'),
                        'note_tableau_ftp_3g' => $request->input('note_tableau_ftp_3g'),
                        'note_tableau_http_web_4g' => $request->input('note_tableau_http_web_4g'),
                        'note_tableau_ftp_4g' => $request->input('note_tableau_ftp_4g'),
                    ];
                    break;
            }
            
            // Fusionner avec les données existantes
            $mergedData = array_merge($existingData, $sectionData);
            
            // Sauvegarder dans la session
            Session::put($sessionKey, $mergedData);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Section enregistrée avec succès',
                'section' => $section,
                'data' => $mergedData
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'enregistrement de la section', [
                'message' => $e->getMessage(),
                'section' => $request->input('section'),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Une erreur est survenue lors de l\'enregistrement de la section.',
            ], 500);
        }
    }
}
