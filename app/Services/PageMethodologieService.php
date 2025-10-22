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
    public function pageMethodologie($phpWord, $data)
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
            'cellMargin' => 100, // réduit un peu l'espace intérieur
            'alignment' => Jc::CENTER,
        ];
        $cellStyle = ['valign' => 'center'];

        // Création du tableau
        $table = $section->addTable($tableStyle);

        // ===== Ligne 1 ===== En-têtes (hauteur réduite, texte légèrement plus grand)
        $table->addRow(700); // hauteur réduite
        $table->addCell(2000)->addText('Tests / Services', ['bold' => true, 'size' => 12], ['alignment' => Jc::CENTER]);
        $table->addCell(1500)->addText('Réseau 2G', ['bold' => true, 'size' => 12], ['alignment' => Jc::CENTER]);
        $table->addCell(1500)->addText('Réseau 3G', ['bold' => true, 'size' => 12], ['alignment' => Jc::CENTER]);
        $table->addCell(1500)->addText('Réseau 4G', ['bold' => true, 'size' => 12], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Mode de mesures', ['bold' => true, 'size' => 12], ['alignment' => Jc::CENTER]);

        // ===== Lignes suivantes ===== Contenu (hauteur réduite, texte légèrement plus grand)
        $rows = [
            ['Couverture', ['✔', '✔', '✔'], 'Dynamique'],
            ['Voix', ['✔', '✔', ''], ''],
            ['SMS', ['✔', '✔', ''], ''],
            ['HTTP', ['', '✔', '✔'], 'Statique'],
            ['FTP', ['', '✔', '✔'], ''],
        ];
        $arrondissement = $data['data']['ARRONDISSEMENT'];
        $commune = $data['data']['COMMUNE'];
        $type = $data['data']['TYPE DE ZONE'];

        // Extraire le chiffre de la chaîne (ex : "ZONE 2" → 2)
        preg_match('/\d+/', $type, $matches);
        $zoneNum = isset($matches[0]) ? (int) $matches[0] : 0;

        // Déterminer le nombre minimum de mesures selon le numéro de zone
        $nombreMesures = match ($zoneNum) {
            1 => 300,
            2 => 150,
            3 => 100,
            default => 0,
        };


        foreach ($rows as $index => $rowData) {
            $table->addRow(500); // hauteur réduite pour toutes les lignes
            $vMerge = ($rowData[2] !== '') ? 'restart' : 'continue'; // fusion verticale pour la colonne Mode de mesures
            $table->addCell(2000)->addText($rowData[0], ['bold' => true, 'size' => 11], ['alignment' => Jc::LEFT]);
            for ($i = 0; $i < 3; $i++) {
                $table->addCell(1500, $cellStyle)->addText($rowData[1][$i], ['size' => 11], ['alignment' => Jc::CENTER]);
            }
            $table->addCell(2000, ['vMerge' => $vMerge, 'valign' => 'center'])
                ->addText($rowData[2], ['size' => 11], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(1);
        $texte2 = "Le nombre minimum de mesures (Services Voix et SMS) est réparti proportionnellement à la densité de la population de chaque arrondissement (Zone 1, 2 ou 3) et est fourni dans le protocole de réalisation des mesures de l’ARCEP BENIN. L'arrondissement de {$arrondissement} dans la commune de {$commune} étant une localité de type {$type}, 
        le nombre minimum de mesures (Services Voix et SMS) est de {$nombreMesures} mesures.";
        
        $section->addText($texte2, ['size' => 13, 'name' => 'Calibri'], ['alignment' => Jc::BOTH]);


        // Footer
        $this->wordHelper->addFooter($section);
    }
}
