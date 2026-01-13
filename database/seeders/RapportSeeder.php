<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RapportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les 12 premiers arrondissements
        $arrondissementIds = DB::table('arrondissements')->orderBy('id')->limit(12)->pluck('id')->toArray();

        if(empty($arrondissementIds)) {
            $this->command->info('Pas d\'arrondissement trouvé. Ajoute d\'abord des arrondissements !');
            return;
        }

        foreach($arrondissementIds as $index => $arrId) {
            // Générer entre 2 et 3 rapports pour chaque arrondissement
            $nombreRapports = rand(2, 3);

            for($i = 1; $i <= $nombreRapports; $i++) {
                DB::table('rapports')->insert([
                    'id' => (string) Str::uuid(),
                    'original_name' => "Rapport Arrondissement ".($index + 1)." - #$i",
                    'file_word' => "rapport_arrondissement_".($index + 1)."_".$i.".docx",
                    'download_url_word' => "https://example.com/rapport_arrondissement_".($index + 1)."_".$i.".docx",
                    'statut' => rand(0, 1),
                    'date' => Carbon::now()->subDays(rand(0, 30))->format('Y-m-d'),
                    'description' => "Description du rapport #$i pour l'arrondissement ".($index + 1),
                    'arrondissement_id' => $arrId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Seeders pour 2 à 3 rapports par arrondissement (12 premiers) créés avec succès !');
    }
}
