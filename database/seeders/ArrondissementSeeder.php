<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ArrondissementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer toutes les communes avec leur ID
        $communes = DB::table('communes')->pluck('id', 'nom')->toArray();

        if(empty($communes)) {
            $this->command->info('Pas de communes trouvées. Ajoute d\'abord des communes !');
            return;
        }

        // Vrais noms des arrondissements par commune (exemple pour certaines communes)
        $arrondissementsParCommune = [
            'Abomey-Calavi' => ['Abomey-Calavi I', 'Abomey-Calavi II', 'Abomey-Calavi III'],
            'Allada' => ['Allada', 'Dohouè', 'Kpéssi', 'Toffo'],
            'Ouidah' => ['Ouidah I', 'Ouidah II', 'Ouidah III'],
            'Porto-Novo' => ['1er arrondissement', '2e arrondissement', '3e arrondissement', '4e arrondissement'],
            'Cotonou' => ['Avenue', 'Agla', 'Cadjèhoun', 'Akpakpa'],
            'Parakou' => ['Parakou I', 'Parakou II', 'Parakou III'],
            'Natitingou' => ['Natitingou I', 'Natitingou II', 'Natitingou III'],
            'Djougou' => ['Djougou I', 'Djougou II', 'Djougou III'],
            'Dassa-Zoumé' => ['Dassa I', 'Dassa II', 'Dassa III'],
            'Lokossa' => ['Lokossa I', 'Lokossa II', 'Lokossa III'],
            // Ajoute ici d’autres communes et leurs arrondissements réels si tu veux
        ];

        foreach($communes as $communeNom => $communeId) {
            if(isset($arrondissementsParCommune[$communeNom])) {
                // Insérer les arrondissements réels
                foreach($arrondissementsParCommune[$communeNom] as $arrNom) {
                    DB::table('arrondissements')->insert([
                        'id' => (string) Str::uuid(),
                        'nom' => $arrNom,
                        'commune_id' => $communeId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            } else {
                // Si pas de liste définie, créer 1 à 2 arrondissements génériques
                $nombreArr = rand(1, 2);
                for($i = 1; $i <= $nombreArr; $i++) {
                    DB::table('arrondissements')->insert([
                        'id' => (string) Str::uuid(),
                        'nom' => "$communeNom - Arrondissement $i",
                        'commune_id' => $communeId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        $this->command->info('Seeders pour les arrondissements avec noms réalistes créés avec succès !');
    }
}
