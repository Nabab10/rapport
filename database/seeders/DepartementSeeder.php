<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Departement; // Assurez-vous que le modèle est dans app/Models

class DepartementSeeder extends Seeder
{
    public function run(): void
    {
        $departements = [
            'Alibori',
            'Atacora',
            'Atlantique',
            'Borgou',
            'Collines',
            'Couffo',
            'Donga',
            'Littoral',
            'Mono',
            'Ouémé',
            'Plateau',
            'Zou'
        ];

        foreach ($departements as $nom) {
            Departement::create([
                'id' => (string) Str::uuid(), // Génère un UUID
                'nom' => $nom
            ]);
        }
    }
}
