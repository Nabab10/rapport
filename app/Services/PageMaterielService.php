<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageMaterielService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère la description du matériel
     */
    public function pageMateriel($phpWord)
    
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

        $section->addTextBreak(3);

        // ===========================
        // PARTIE III : DESCRIPTION DU MATÉRIEL
        // ===========================
        $section->addText(
            'III.   Description du matériel',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(2);

        // Style du tableau (plus espacé)
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 150,
            'width' => 9500,
            'alignment' => JcTable::CENTER,
        ];

        $cellStyle = [
            'valign' => 'center',
        ];

        $table = $section->addTable($tableStyle);

        // Ligne d'en-tête
        $table->addRow(900); // hauteur plus grande
        $table->addCell(3000, $cellStyle)->addText('DÉSIGNATION', ['bold' => true, 'name' => 'Arial']);
        $table->addCell(2000, $cellStyle)->addText('NOMBRE', ['bold' => true, 'name' => 'Arial']);
        $table->addCell(4000, $cellStyle)->addText('IMAGE', ['bold' => true, 'name' => 'Arial']);

        // Liste du matériel (désignation, nombre, image)
        $materiels = [
            ['Outil de mesure ACCUVER XCAL5', '2', 'materiel/1.png'],
            ['Outil d’analyse ACCUVER XCAP-M', '2', 'materiel/2.png'],
            ['Terminal ACCUVER XCAL-SMART (SAMSUNG A52 5G)', '8', 'materiel/3.jpg'],
            ['Terminal NEMO HANDY (XIAOMI 11T PRO 5G)', '24', 'materiel/4.jpg'],
            ['Outil d’analyse TEMS DISCOVERY', '2', 'materiel/5.png'],
            ['Terminal TEMS POCKET (XIAOMI 11T PRO 5G)', '24', 'materiel/6.jpg'],
            ['ORDINATEURS (THINKPAD LENOVO, 16 Go RAM, Core i7, 512 G SSD)', '6', 'materiel/7.jpg'],
            ['GPS professionnel externe (BU-353N5)', '3', 'materiel/8.jpg'],
        ];

        // Remplissage dynamique
        foreach ($materiels as $m) {
            $table->addRow(1200);
            $table->addCell(3000, $cellStyle)->addText($m[0], ['name' => 'Calibri', 'bold' => true]);
            $table->addCell(2000, $cellStyle)->addText($m[1], ['name' => 'Calibri', 'bold' => true]);
            $table->addCell(4000, $cellStyle)->addImage(storage_path('app/public/' . $m[2]), [
                'width' => 140,
                'height' => 100,
                'alignment' => Jc::CENTER,
                'wrappingStyle' => 'square',
            ]);
        }
        // Footer
        $this->wordHelper->addFooter($section);
    }
}
