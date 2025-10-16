<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageRecommandationsService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère les recommandations
     */
    public function pageRecommandations($phpWord, $recommandationsData)
    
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

        $section->addTextBreak(2);

        // Titre principal
        $section->addText(
            "VI. Recommandations",
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(2);

        // Création du tableau
        $table = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // En-têtes
        $table->addRow();
        $table->addCell(1500, ['valign' => 'center'])->addText("Services", ['bold' => true], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, ['valign' => 'center'])->addText("Nombre de KPIs ARCEP", ['bold' => true], ['alignment' => Jc::CENTER]);
        $table->addCell(2000, ['valign' => 'center'])->addText("Nombre de KPIs conformes", ['bold' => true], ['alignment' => Jc::CENTER]);
        $table->addCell(5000, ['valign' => 'top', 'width' => 5000])->addText("Recommandations", ['bold' => true], ['alignment' => Jc::CENTER]);

        // Contenu
        foreach ($recommandationsData as $row) {
            $table->addRow();
            $table->addCell(1500)->addText($row['service'], [], ['alignment' => Jc::LEFT]);
            $table->addCell(1500, ['valign' => 'center'])->addText($row['kpis_arcep'], [], ['alignment' => Jc::CENTER]);
            $table->addCell(2000, ['valign' => 'center'])->addText($row['kpis_conformes'], [], ['alignment' => Jc::CENTER]);
            $table->addCell(5000, ['valign' => 'top', 'width' => 5000])->addText(
                $row['recommandations'],
                [],
                ['alignment' => Jc::LEFT, 'spaceAfter' => 0, 'spaceBefore' => 0]
            );
        }
        $this->wordHelper->addFooter($section);
    }
}
