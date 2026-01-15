<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\General;
use Illuminate\Http\Request;
use App\Models\Arrondissement;
use Illuminate\Support\Facades\Log;

class GeneralController extends Controller
{
    public function store(Request $request)
    {
         dd($request->all());
       
        $request->validate([
            'arrondissement_id' => 'required|exists:arrondissements,id',
            'commune' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'client' => 'required|string|max:255',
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
        ], [
            'arrondissement_id.required' => 'L\'arrondissement est requis.',
            'arrondissement_id.exists' => 'L\'arrondissement sélectionné est invalide.',
            'commune.required' => 'La commune est requise.',
            'departement.required' => 'Le département est requis.',
            'client.required' => 'Le client est requis.',
            'pays.required' => 'Le pays est requis.',
            'type_zone.required' => 'Le type de zone est requis.',
            'date_debut.required' => 'La date de début est requise.',
            'date_fin.required' => 'La date de fin est requise.',
            'heure_debut_matine.required' => 'L\'heure de début matinée est requise.',
            'heure_fin_matine.required' => 'L\'heure de fin matinée est requise.',
            'heure_debut_soiree.required' => 'L\'heure de début soirée est requise.',
            'heure_fin_soiree.required' => 'L\'heure de fin soirée est requise.',
            'objet_campagne.required' => 'L\'objet de la campagne est requis.',
            'operateur_concerne.required' => 'L\'opérateur concerné est requis.',
            'date_mesures.required' => 'La date des mesures est requise.',
            'tranche_horaire_mesures.required' => 'La tranche horaire des mesures est requise.',
        ]);

        try {
           
            $existingGeneral = General::where('arrondissement_id', $request->arrondissement_id)
                ->where('statut', '0')
                ->first();

            if ($existingGeneral) {
                $existingGeneral->update([
                    'commune' => $request->commune,
                    'departement' => $request->departement,
                    'client' => $request->client,
                    'pays' => $request->pays,
                    'type_zone' => $request->type_zone,
                    'date_debut' => $request->date_debut,
                    'date_fin' => $request->date_fin,
                    'heure_debut_matine' => $request->heure_debut_matine,
                    'heure_fin_matine' => $request->heure_fin_matine,
                    'heure_debut_soiree' => $request->heure_debut_soiree,
                    'heure_fin_soiree' => $request->heure_fin_soiree,
                    'objet_campagne' => $request->objet_campagne,
                    'operateur_concerne' => $request->operateur_concerne,
                    'date_mesures' => $request->date_mesures,
                    'tranche_horaire_mesures' => $request->tranche_horaire_mesures,
                    'statut' => '0',
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Section générale mise à jour avec succès',
                    'data' => $existingGeneral
                ]);
            } else {
                $general = General::create([
                    'arrondissement_id' => $request->arrondissement_id,
                    'commune' => $request->commune,
                    'departement' => $request->departement,
                    'client' => $request->client,
                    'pays' => $request->pays,
                    'type_zone' => $request->type_zone,
                    'date_debut' => $request->date_debut,
                    'date_fin' => $request->date_fin,
                    'heure_debut_matine' => $request->heure_debut_matine,
                    'heure_fin_matine' => $request->heure_fin_matine,
                    'heure_debut_soiree' => $request->heure_debut_soiree,
                    'heure_fin_soiree' => $request->heure_fin_soiree,
                    'objet_campagne' => $request->objet_campagne,
                    'operateur_concerne' => $request->operateur_concerne,
                    'date_mesures' => $request->date_mesures,
                    'tranche_horaire_mesures' => $request->tranche_horaire_mesures,
                    'statut' => '0',
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Section générale enregistrée avec succès',
                    'data' => $general
                ]);
            }
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'enregistrement de la section générale', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'enregistrement.',
            ], 500);
        }
    }
}
