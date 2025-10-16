<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageMethodologieService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère la méthodologie
     */
    public function pageMethodologie($phpWord)
    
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

        // ===========================
        // PARTIE IV : MÉTHODOLOGIE DES MESURES
        // ===========================
        // Titre de la section
        $section->addText(
            '4.1 Protocole de mesures',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(1);

        // Texte introductif
        $section->addText(
            'Les mesures ont été réalisées en véhicule (IN CAR) conformément aux décisions suivantes de l’ARCEP BENIN :',
            ['size' => 13, 'name' => 'Arial'],
            ['alignment' => Jc::BOTH]
        );

        $section->addTextBreak(1);

        $decisions = [
            'La décision N°2020-207/ARCEP/PT/SE/DJPC/DCT/GU du 17 juillet 2020 fixant les indicateurs de qualité de service des réseaux de communications électroniques mobiles ouverts au public en République du Bénin ;',
            'La décision N°2020-350/ARCEP/PT/SE/DAF/DJPC/DAR/DCT/GU du 15 décembre 2020 portant approbation du protocole de réalisation des mesures de la couverture, de la qualité de service et de la qualité expérientielle des réseaux mobiles de communication électronique en République du BENIN.',
        ];

        $section->addListItem(
            $decisions[0],
            0,
            ['size' => 13, 'name' => 'Calibri'],
            ['spaceAfter' => 400]
        );

        // Petite ligne vide avant le deuxième
        $section->addTextBreak(1);

        // Deuxième item
        $section->addListItem(
            $decisions[1],
            0,
            ['size' => 13, 'name' => 'Calibri'],
            ['spaceAfter' => 200]
        );

        $section->addTextBreak(3);

        // ============================
        // Ajout du titre avant tableau
        // ============================
        $section->addText(
            'Les services suivants ont été évalués :',
            ['bold' => true, 'size' => 13, 'name' => 'Calibri'],
            ['alignment' => Jc::LEFT, 'spaceAfter' => 200]
        );

        $section->addTextBreak(1);

        // Tableau des services

        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'alignment' => Jc::CENTER,
        ];
        $cellStyle = ['valign' => 'center'];

        $table = $section->addTable($tableStyle);

        // ===== Ligne 1 ===== En-têtes
        $table->addRow(900);
        $table->addCell(2000)->addText('Tests / Services', ['bold' => true], ['alignment' => Jc::CENTER]);
        $table->addCell(1500)->addText('Réseau 2G', ['bold' => true], ['alignment' => Jc::CENTER]);
        $table->addCell(1500)->addText('Réseau 3G', ['bold' => true], ['alignment' => Jc::CENTER]);
        $table->addCell(1500)->addText('Réseau 4G', ['bold' => true], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Mode de mesures', ['bold' => true], ['alignment' => Jc::CENTER]);

        // ===== Ligne 2 ===== Couverture
        $table->addRow(600);
        $table->addCell(2000)->addText('Couverture', ['bold' => true], ['alignment' => Jc::LEFT]);
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]);
        $table->addCell(2000, ['vMerge' => 'restart', 'valign' => 'center'])->addText('Dynamique', [], ['alignment' => Jc::CENTER]);

        // ===== Ligne 3 ===== Voix
        $table->addRow(600);
        $table->addCell(2000)->addText('Voix', ['bold' => true], ['alignment' => Jc::LEFT]);
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]); // Tous cochés pour 3G
        $table->addCell(1500, $cellStyle)->addText('', [], ['alignment' => Jc::CENTER]);
        $table->addCell(2000, ['vMerge' => 'continue']);

        // ===== Ligne 4 ===== SMS
        $table->addRow(600);
        $table->addCell(2000)->addText('SMS', ['bold' => true], ['alignment' => Jc::LEFT]);
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]); // Tous cochés pour 3G
        $table->addCell(1500, $cellStyle)->addText('', [], ['alignment' => Jc::CENTER]);
        $table->addCell(2000, ['vMerge' => 'continue']);

        // ===== Ligne 5 ===== HTTP (Statique)
        $table->addRow(600);
        $table->addCell(2000)->addText('HTTP', ['bold' => true], ['alignment' => Jc::LEFT]);
        $table->addCell(1500, $cellStyle)->addText('', [], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]); // Tous cochés pour 3G
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]);
        $table->addCell(2000, ['vMerge' => 'restart', 'valign' => 'center'])->addText('Statique', [], ['alignment' => Jc::CENTER]);

        // ===== Ligne 6 ===== FTP (Statique)
        $table->addRow(600);
        $table->addCell(2000)->addText('FTP', ['bold' => true], ['alignment' => Jc::LEFT]);
        $table->addCell(1500, $cellStyle)->addText('', [], ['alignment' => Jc::CENTER]);
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]); // Tous cochés pour 3G
        $table->addCell(1500, $cellStyle)->addText('✔', [], ['alignment' => Jc::CENTER]);
        $table->addCell(2000, ['vMerge' => 'continue']);




        $section->addTextBreak(1);
        $texte2 = 'Le nombre minimum de mesures (Services Voix et SMS) est réparti proportionnellement à la densité de la population de chaque arrondissement (Zone 1, 2 ou 3) et est fourni dans le protocole de réalisation des mesures de l’ARCEP BENIN. Le TOGBA de ABOMEY-CALAVI étant une localité de type ZONE 1, le nombre minimum de mesures (Services Voix et SMS) est de 300 mesures.';
        $section->addText($texte2, ['size' => 13, 'name' => 'Calibri'], ['alignment' => Jc::BOTH]);

        // Footer
        $this->wordHelper->addFooter($section);
    }
}
