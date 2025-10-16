<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageContexteService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère le contexte et présentation
     */
    public function pageContexte($phpWord, $data)
    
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
        // PARTIE I : CONTEXTE
        // ===========================
        $section->addText(
            'I.   Contexte',
            ['bold' => true, 'size' => 14, 'name' => 'Calibri'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(3);

        $texte1 = 'Le cabinet DELCOM GROUP réalise des mesures de qualité de service des réseaux mobiles. 
            Il s’agit des mesures de la couverture du réseau, de la qualité des services Voix, SMS et Data, selon le protocole de mesure de la décision N°2020-350/ARCEP/PT/SE/DAF/DJPC/DAR/DCT/GU du 15 décembre 2020 de l’Autorité de Régulation des Communications Electroniques et de la Poste du Bénin (ARCEP BENIN). 
                Cette décision décrit le protocole de réalisation des mesures de la couverture, de la qualité de service et de la qualité expérientielle des réseaux mobiles de communication électronique en République du Bénin.';

        $section->addText($texte1, ['size' => 13, 'name' => 'Calibri'], ['alignment' => Jc::BOTH]);
        $section->addTextBreak(1);

        $texte2 = 'Ces mesures permettent d’évaluer la qualité de service des réseaux mobiles des opérateurs et de garantir le respect des indicateurs de qualité de service des réseaux de communications électroniques mobiles ouverts au public en République du Bénin tels que prévus par la décision N°2020-207/ARCEP/PT/SE/DJPC/DCT/GU du 17 juillet 2020 de l’ARCEP BENIN.';
        $section->addText($texte2, ['size' => 13, 'name' => 'Calibri'], ['alignment' => Jc::BOTH]);
        $section->addTextBreak(1);

        // Paragraphe dynamique
        $client = $data['CLIENT'] ?? 'Client';
        $arrondissement = $data['ARRONDISSEMENT'] ?? 'Arrondissement';
        $commune = $data['COMMUNE'] ?? 'Commune';
        $departement = $data['DEPARTEMENT'] ?? 'Département';

        $texte3 = 'L’objectif de ce document est de présenter les résultats des mesures de qualité de service du réseau mobile de ' . strtoupper($client) .
            ', effectuées dans l’arrondissement de ' . strtoupper($arrondissement) .
            ', dans la commune de ' . strtoupper($commune) .
            ', dans le département de ' . strtoupper($departement) .
            ', en République du BENIN.';

        $section->addText($texte3, ['size' => 13, 'name' => 'Calibri'], ['alignment' => Jc::BOTH]);

        $section->addTextBreak(2);

        // ===========================
        // PARTIE II : PRÉSENTATION
        // ===========================
        $section->addText(
            'II.   Présentation de la campagne de mesures',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(2);

        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'width' => 9000,
        ]);

        // Récupération des données dynamiques
        $objetCampagne = $data['OBJET DE LA CAMPAGNE'] ?? 'Objet non défini';
        $operateur = $data['OPERATEUR CONCERNE'] ?? 'Opérateur non défini';
        $dateMesures = $data['DATE DES MESURES'] ?? 'Date non définie';
        $trancheHoraires = $data['TRANCHE HORAIRE DES MESURES'] ?? [];

        // Ligne 1 - Objet de la campagne
        $table->addRow();
        $table->addCell(3000)->addText('Objet de la campagne', ['bold' => true, 'name' => 'Arial', 'size' => 12]);
        $table->addCell(6000)->addText($objetCampagne, ['name' => 'Arial', 'size' => 12]);

        // Ligne 2 - Opérateur concerné
        $table->addRow();
        $table->addCell(3000)->addText('Opérateur concerné', ['bold' => true, 'name' => 'Arial', 'size' => 12]);
        $table->addCell(6000)->addText($operateur, ['name' => 'Arial', 'size' => 12]);

        // Ligne 3 - Date(s) des mesures
        $table->addRow();
        $table->addCell(3000)->addText('Date(s) des mesures', ['bold' => true, 'name' => 'Arial', 'size' => 12]);
        $table->addCell(6000)->addText($dateMesures, ['name' => 'Arial', 'size' => 12]);

        // Ligne 4 - Tranches horaires
        $table->addRow();
        $table->addCell(3000)->addText('Tranches horaires de mesures', ['bold' => true, 'name' => 'Arial', 'size' => 12]);
        $cell = $table->addCell(6000);

        // Si la valeur est un tableau, on boucle dessus
        if (is_array($trancheHoraires)) {
            foreach ($trancheHoraires as $tranche) {
                $cell->addText($tranche, ['name' => 'Arial', 'size' => 12]);
            }
        } else {
            // Sinon on affiche tel quel (cas où c’est une simple chaîne)
            $cell->addText($trancheHoraires, ['name' => 'Arial', 'size' => 12]);
        }

        // Footer
        $this->wordHelper->addFooter($section);
    }
}
