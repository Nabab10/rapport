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

        $this->wordHelper->addStandardHeader($section);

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

        $section->addTextBreak(4);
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
