<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PagePlanService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère la table des matières
     */
    public function pagePlan($phpWord)
    
    {
        // Nouvelle section
        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);


        $header = $section->addHeader();
        $headerTable = $header->addTable([
            'width' => 9500,
            'unit' => TblWidth::TWIP,
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
        ]);
        $headerTable->addRow();

        // Cellule gauche : logo
        $cellLogo = $headerTable->addCell(7000, [
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
        ]);
        if (file_exists(storage_path('app/public/delcom.png'))) {
            $cellLogo->addImage(
                storage_path('app/public/delcom.png'),
                [
                    'width' => 110,
                    'alignment' => Jc::LEFT,
                    'wrappingStyle' => 'inline',
                    'ratio' => true,
                ]
            );
        } else {
            $cellLogo->addText('(Logo manquant)', ['italic' => true, 'size' => 10]);
        }


        // Cellule droite : pagination
        $cellPage = $headerTable->addCell(2500, [
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
        ]);
        $cellPage->addPreserveText(
            '{PAGE}',
            ['size' => 12, 'name' => 'Calibri'],
            ['alignment' => Jc::RIGHT]
        );


        $section->addTextBreak(5);
        // Titre centré avec fond bleu
        $table = $section->addTable(['width' => 9500, 'alignment' => JcTable::CENTER]);
        $table->addRow(1200);
        $cell = $table->addCell(9500, ['bgColor' => '1F2C56', 'valign' => 'center']);
        $cell->addText(
            'Table des matières',
            ['bold' => true, 'size' => 14, 'name' => 'Calibri', 'color' => 'FFD700'],
            ['alignment' => Jc::CENTER]
        );

        $section->addTextBreak(7);
        $plan = [
            "I.\tContexte",
            "II.\tPrésentation de la campagne de mesures",
            "III.\tDescription du matériel",
            "IV.\tMéthodologie des mesures",
            "V.\tPrésentation et analyse des résultats",
            "VI.\tRecommandations",
            "VII.\tConclusion",
        ];

        foreach ($plan as $item) {
            $section->addText(
                $item,
                ['bold' => true, 'size' => 14, 'name' => 'Calibri'],
                ['alignment' => Jc::LEFT]
            );
            $section->addTextBreak(2);
        }

        // Pied de page fixe
        $this->wordHelper->addFooter($section);
    }
}
