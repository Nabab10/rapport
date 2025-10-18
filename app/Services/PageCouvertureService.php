<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageCouvertureService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère les résultats de couverture
     */
    public function pageResultatsCouverture($phpWord, $imagePaths, $couvertureData)
    {
        // Nouvelle section
        $section = $phpWord->addSection([
            'orientation' => 'portrait',
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        $this->wordHelper->addStandardHeader($section);
        $section->addTextBreak(2);


        // Titre principal (Niveau 1) - Pas d'indentation
        $section->addText(
            'V. Présentation et analyse des résultats',
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 0, 'spaceAfter' => 200]
        );
        $section->addTextBreak(1);

        // Sous-titre (Niveau 2) - Indentation 360 twips (0.25 pouce)
        $section->addText(
            '5.1. Résultats des mesures de couverture',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 100, 'spaceAfter' => 100, 'indentation' => ['left' => 360]]
        );
        $section->addTextBreak(1);

        $index = 1;

        foreach ($couvertureData as $techno => $data) {
            // Sous-sous-titre (Niveau 3) - Indentation 720 twips (0.5 pouce)
            $section->addText(
                "5.1.$index. Niveau du champ $techno",
                ['bold' => true, 'size' => 12, 'name' => 'Arial'],
                ['alignment' => Jc::LEFT, 'spaceBefore' => 50, 'spaceAfter' => 50, 'indentation' => ['left' => 720]]
            );
            $section->addTextBreak(1);

            // Texte explicatif
            $section->addText(
                ' Carte de couverture avec légende du niveau de signal',
                ['name' => 'Arial', 'size' => 11, 'bold' => true],
                ['alignment' => Jc::BOTH]
            );
            $section->addTextBreak(1);

            $imageKey = match ($techno) {
                '2G' => 'niveau_champ_2g',
                '3G' => 'niveau_champ_3g',
                '4G' => 'niveau_champ_4g',
                '4G (800 MHz)' => 'niveau_champ_4g_800',
                default => null
            };

            if ($imageKey && !empty($imagePaths[$imageKey]) && file_exists($imagePaths[$imageKey])) {
                $section->addImage($imagePaths[$imageKey], [
                    'width' => 270,
                    'height' => 250,
                    'alignment' => Jc::CENTER,
                ]);
            }

            $section->addTextBreak(2);


            $section->addText(
                "Tableau du taux de couverture $techno",
                ['bold' => true, 'size' => 11, 'name' => 'Arial'],
                ['alignment' => Jc::LEFT]
            );
            $section->addTextBreak(1);

            // Tableau
            $table = $section->addTable([
                'borderSize' => 12,
                'borderColor' => '000000',
                'cellMargin' => 80,
            ]);

            // // En-têtes du tableau
            // $table->addRow();
            // $table->addCell(2500)->addText("Taux de couverture $techno", ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
            // $table->addCell(2500)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
            // $table->addCell(2500)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

            // // Ligne de données
            // $table->addRow();

            // $tauxTexte = is_numeric($data["Taux de couverture $techno"])
            //     ? round($data["Taux de couverture $techno"] * 100, 2) . ' %'
            //     : $data["Taux de couverture $techno"];
            // $tauxColor = ($data['Conformité'] === 'Conforme') ? '008000' : (($data['Conformité'] === 'Non conforme') ? 'FF0000' : '000000');
            // $table->addCell(2500)->addText($tauxTexte, ['size' => 10, 'color' => $tauxColor], ['alignment' => Jc::CENTER]);

            // $table->addCell(2500)->addText($data['Seuil ARCEP'] ?: '----', ['size' => 10], ['alignment' => Jc::CENTER]);

            // $conformiteColor = ($data['Conformité'] === 'Conforme') ? '008000' : (($data['Conformité'] === 'Non conforme') ? 'FF0000' : '000000');
            // $table->addCell(2500)->addText($data['Conformité'] ?: '----', ['size' => 10, 'color' => $conformiteColor], ['alignment' => Jc::CENTER]);


            $section->addTextBreak(3);
            $index++;
        }

        // Pied de page
        $this->wordHelper->addFooter($section);
    }
}
