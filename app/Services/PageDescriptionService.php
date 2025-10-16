<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageDescriptionService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère la description du milieu
     */
    public function pageDescriptionMilieu($phpWord, $data, $imagePaths = [])
    
    {
        // Nouvelle section
        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);


       $this->wordHelper->addStandardHeader($section);

        $section->addTextBreak(2);

        // Titre de section
        $section->addText(
            '4.2. Description du milieu objet des mesures',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(1);
        // ==============================
        // Tableau principal
        // ==============================
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'width' => 9000,
        ]);

        // --- Description géographique (fusion sur 4 lignes) ---
        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'restart'])->addText('Description géographique', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText('Arrondissement', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['data']['ARRONDISSEMENT'], ['name' => 'Calibri']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText('Commune', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['data']['COMMUNE'], ['name' => 'Calibri']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText('Département', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['data']['DEPARTEMENT'], ['name' => 'Calibri']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText('Type de zone (ARCEP)', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['data']['TYPE_DE_ZONE'] ?? ($data['data']['TYPE DE ZONE'] ?? ''), ['name' => 'Calibri']);

        // --- Cartographie de la zone ---
        $table->addRow();
        $table->addCell(3000)->addText('Cartographie de la zone', ['bold' => true, 'name' => 'Calibri']);
        $cell = $table->addCell(6000, ['gridSpan' => 2]);
        if (!empty($imagePaths['cartographie_zone']) && file_exists($imagePaths['cartographie_zone'])) {
            $cell->addImage($imagePaths['cartographie_zone'], [
                'width' => 270,
                'height' => 250,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $cell->addText('(Image manquante)', ['name' => 'Arial']);
        }

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'restart'])->addText('Coordonnées géographiques des points statiques', ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText('Noms', ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText('Latitude (°), Longitude (°)', ['bold' => true, 'name' => 'Arial']);

        $points = $data['POINTS_STATIQUES'] ?? [];

        if (!empty($points)) {
            foreach ($points as $p) {
                $table->addRow();
                $table->addCell(3000, ['vMerge' => 'continue']);
                $table->addCell(3000)->addText((string) ($p[0] ?? ''), ['name' => 'Arial']);
                $table->addCell(3000)->addText((string) ($p[1] ?? ''), ['name' => 'Arial']);
            }
        } else {
            $table->addRow();
            $table->addCell(3000, ['vMerge' => 'continue']);
            $table->addCell(3000)->addText('(Non renseigné)', ['name' => 'Arial']);
            $table->addCell(3000)->addText('', ['name' => 'Arial']);
        }

        $table->addRow();
        $table->addCell(3000)->addText('Cartographie de la zone avec les points statiques retenus', ['bold' => true, 'name' => 'Arial']);
        $cell = $table->addCell(6000, ['gridSpan' => 2]);
        if (!empty($imagePaths['cartographie_points']) && file_exists($imagePaths['cartographie_points'])) {
            $cell->addImage($imagePaths['cartographie_points'], [
                'width' => 270,
                'height' => 250,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $cell->addText('(Image manquante)', ['name' => 'Arial']);
        }
        $section->addTextBreak(4);
        $this->wordHelper->addFooter($section);
       
    }
}
