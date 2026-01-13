<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CommuneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Départements existants dans la base
        $departements = DB::table('departements')->pluck('id', 'nom')->toArray();

        if(empty($departements)) {
            $this->command->info('Pas de départements trouvés. Ajoute d\'abord les départements !');
            return;
        }

        // Vrai nom des communes par département
        $communesParDepartement = [
            'Alibori' => ['Kandi', 'Banikoara', 'Gogounou', 'Segbana', 'Malanville', 'Gogounou'],
            'Atacora' => ['Natitingou', 'Tanguieta', 'Boukoumbé', 'Cobly', 'Kouandé', 'Matéri', 'Pehonko', 'Tanguiéta', 'Toucountouna'],
            'Atlantique' => ['Abomey-Calavi', 'Allada', 'Kpomassè', 'Ouidah', 'Sô-Ava', 'Toffo', 'Tori-Bossito', 'Zè'],
            'Borgou' => ['Parakou', 'Bembèrèkè', 'Kalalé', 'Nikki', 'Pèrèrè', 'Sinendé', 'Tchaourou', 'N’dali'],
            'Collines' => ['Dassa-Zoumé', 'Glazoué', 'Ouèssè', 'Savalou', 'Bantè', 'Savé'],
            'Donga' => ['Djougou', 'Copargo', 'Ouaké', 'Bassila'],
            'Couffo' => ['Aplahoué', 'Djakotomey', 'Lalo', 'Toviklin', 'Dogbo', 'Klouékanmè'],
            'Littoral' => ['Cotonou'],
            'Mono' => ['Lokossa', 'Bopa', 'Comè', 'Grand-Popo', 'Houéyogbé', 'Athiémé'],
            'Ouémé' => ['Porto-Novo', 'Adjarra', 'Adjohoun', 'Aguégués', 'Akpro-Missérété', 'Avrankou', 'Bonou', 'Dangbo', 'Sèmè-Kpodji'],
            'Plateau' => ['Ifangni', 'Adja-Ouèrè', 'Kétou', 'Pobè', 'Sakété', 'Togbota'],
            'Zou' => ['Abomey', 'Agbangnizoun', 'Bohicon', 'Covè', 'Djidja', 'Ouinhi']
        ];

        foreach($communesParDepartement as $deptNom => $communes) {
            if(!isset($departements[$deptNom])) {
                $this->command->warn("Département $deptNom non trouvé en base, impossible de créer ses communes !");
                continue;
            }

            $deptId = $departements[$deptNom];

            foreach($communes as $communeNom) {
                DB::table('communes')->insert([
                    'id' => (string) Str::uuid(),
                    'nom' => $communeNom,
                    'departement_id' => $deptId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Seeders pour les 77 communes du Bénin créés avec succès !');
    }
}
