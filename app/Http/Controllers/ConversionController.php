<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Style\Table;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ConversionController extends Controller
{
    public function index()
    {
        return view('conversion.index');
    }

    public function upload(Request $request)
    {
        // Validation du fichier Excel
        $request->validate([
            'excel_file' => 'required|file|mimes:xls,xlsx',
        ]);

        $file = $request->file('excel_file');


        // Lire le fichier Excel
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $data = [];

        // Parcours des lignes du fichier Excel
        foreach ($sheet->getRowIterator() as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(true);

            $cells = [];
            foreach ($cellIterator as $cell) {
                $cells[] = $cell->getValue();
            }

            // Vérifie qu’on a au moins 2 colonnes
            if (count($cells) >= 2) {
                $key = trim(strtoupper($cells[0]));
                $value = $cells[1];
                $data[$key] = $value;
            }
        }
        // dd($data);

        // Conversion des dates Excel
        if (!empty($data['DATE DEBUT'])) {
            $data['DATE DEBUT'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($data['DATE DEBUT'])->format('d/m/Y');
        }
        if (!empty($data['DATE FIN'])) {
            $data['DATE FIN'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($data['DATE FIN'])->format('d/m/Y');
        }

        // Créer le document Word
        $phpWord = new PhpWord();
        $this->pageGarde($phpWord, $data);
        $this->pagePlan($phpWord);
        $this->pageContexte($phpWord, $data);
        $this->pageMateriel($phpWord);


        // Générer nom de fichier dynamique
        $client = strtoupper($data['CLIENT'] ?? 'Client');
        $arr = strtoupper($data['ARRONDISSEMENT'] ?? 'Arrondissement');
        $comm = strtoupper($data['COMMUNE'] ?? 'Commune');
        $dep = strtoupper($data['DEPARTEMENT'] ?? 'Département');

        // Supprimer caractères interdits dans un nom de fichier
        $clean = fn($string) => preg_replace('/[\/\\\:\*\?"<>\|]/', '', $string);
        $fileName = "RAPPORT {$clean($client)} {$clean($arr)} {$clean($comm)} {$clean($dep)}.docx";
        $filePath = storage_path("app/public/$fileName");

        // Sauvegarde du fichier Word
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filePath);

        return response()->download($filePath);
    }
    /**
     * Page de garde
     */
    private function pageGarde($phpWord, $data)
    {
        // Section pleine page
        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        // Logo
        $section->addImage(storage_path('app/public/delcom.png'), [
            'width' => 120,
            'height' => 60,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT,
        ]);

        $section->addTextBreak(10);

        // Titre principal
        $titre = "RAPPORT DE CAMPAGNE DE MESURES DE CONTRÔLES DE COUVERTURE 
ET DE LA QUALITÉ DE SERVICE DE RÉSEAUX MOBILES POUR";
        $section->addText(
            strtoupper($titre),
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(2);

        // Arrondissement, Commune et Département
        $arrondissement = $data['ARRONDISSEMENT'] ?? '';
        $commune = $data['COMMUNE'] ?? '';
        $departement = $data['DEPARTEMENT'] ?? '';
        $section->addText(
            strtoupper("$arrondissement - $commune ($departement)"),
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(8);

        // Client en bleu
        $client = $data['CLIENT'] ?? '';
        $section->addText(
            strtoupper($client),
            ['bold' => true, 'size' => 18, 'name' => 'Arial', 'color' => '0000FF'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(10);

        $dateDebut = $data['DATE DEBUT'] ?? date('d/m/Y');

        // Créer un objet DateTime en précisant le format
        $dateObj = \DateTime::createFromFormat('d/m/Y', $dateDebut);
        if ($dateObj) {
            setlocale(LC_TIME, 'fr_FR.UTF-8', 'fra');
            $moisAnnee = strftime('%B %Y', $dateObj->getTimestamp()); // "juillet 2025"
        } else {
            $moisAnnee = '';
        }


        $section->addText(
            strtoupper($moisAnnee),
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        // Footer fixe
        $this->addFooter($section);
    }
    /**
     * Page du plan (table des matières fixe)
     */
    private function pagePlan($phpWord)
    {
        // Nouvelle section
        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        // Logo en haut à gauche
        $section->addImage(storage_path('app/public/delcom.png'), [
            'width' => 120,
            'height' => 60,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT,
        ]);

        $section->addTextBreak(2);

        // Titre centré avec fond bleu
        $table = $section->addTable();
        $table->addRow();
        $cell = $table->addCell(9000, ['bgColor' => '1F2C56']); // bleu foncé
        $cell->addText(
            "Table des matières",
            ['bold' => true, 'size' => 14, 'name' => 'Arial', 'color' => 'FFD700'], // jaune
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(2);

        // Contenu fixe du plan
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
                ['bold' => true, 'size' => 12, 'name' => 'Arial'],
                ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT]
            );
            $section->addTextBreak(1);
        }

        // Pied de page fixe
        $this->addFooter($section);
    }

    /**
     * Page Contexte + Présentation de la campagne de mesures
     */
    private function pageContexte($phpWord, $data)
    {
        // Nouvelle section
        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        // Logo
        $section->addImage(storage_path('app/public/delcom.png'), [
            'width' => 120,
            'height' => 60,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT,
        ]);

        $section->addTextBreak(2);

        // ===========================
        // PARTIE I : CONTEXTE
        // ===========================
        $section->addText(
            "I.   Contexte",
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT]
        );

        $section->addTextBreak(1);

        $texte1 = "Le cabinet DELCOM GROUP réalise des mesures de qualité de service des réseaux mobiles. 
Il s’agit des mesures de la couverture du réseau, de la qualité des services Voix, SMS et Data, selon le protocole de mesure de la décision N°2020-350/ARCEP/PT/SE/DAF/DJPC/DAR/DCT/GU du 15 décembre 2020 de l’Autorité de Régulation des Communications Electroniques et de la Poste du Bénin (ARCEP BENIN). 
Cette décision décrit le protocole de réalisation des mesures de la couverture, de la qualité de service et de la qualité expérientielle des réseaux mobiles de communication électronique en République du Bénin.";

        $section->addText($texte1, ['size' => 11, 'name' => 'Arial'], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH]);
        $section->addTextBreak(1);

        $texte2 = "Ces mesures permettent d’évaluer la qualité de service des réseaux mobiles des opérateurs et de garantir le respect des indicateurs de qualité de service des réseaux de communications électroniques mobiles ouverts au public en République du Bénin tels que prévus par la décision N°2020-207/ARCEP/PT/SE/DJPC/DCT/GU du 17 juillet 2020 de l’ARCEP BENIN.";
        $section->addText($texte2, ['size' => 11, 'name' => 'Arial'], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH]);
        $section->addTextBreak(1);

        // Paragraphe dynamique
        $client = $data['CLIENT'] ?? 'Client';
        $arrondissement = $data['ARRONDISSEMENT'] ?? 'Arrondissement';
        $commune = $data['COMMUNE'] ?? 'Commune';
        $departement = $data['DEPARTEMENT'] ?? 'Département';

        $texte3 = "L’objectif de ce document est de présenter les résultats des mesures de qualité de service du réseau mobile de " . strtoupper($client) .
            ", effectuées dans l’arrondissement de " . strtoupper($arrondissement) .
            ", dans la commune de " . strtoupper($commune) .
            ", dans le département de " . strtoupper($departement) .
            ", en République du BENIN.";

        $section->addText($texte3, ['size' => 11, 'name' => 'Arial'], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH]);

        $section->addTextBreak(2);

        // ===========================
        // PARTIE II : PRÉSENTATION
        // ===========================
        $section->addText(
            "II.   Présentation de la campagne de mesures",
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT]
        );

        $section->addTextBreak(1);

        // Tableau de présentation (en dur pour le moment)
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'width' => 9000,
        ]);

        $table->addRow();
        $table->addCell(3000)->addText("Objet de la campagne", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(6000)->addText("Évaluation de la couverture et de la qualité de service des réseaux mobiles", ['name' => 'Arial']);

        $table->addRow();
        $table->addCell(3000)->addText("Opérateur concerné", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(6000)->addText("MOOV AFRICA BENIN (MAB)", ['name' => 'Arial']);

        $table->addRow();
        $table->addCell(3000)->addText("Date(s) des mesures", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(6000)->addText("Jeudi 03 juillet 2025 (1 jour)", ['name' => 'Arial']);

        $table->addRow();
        $table->addCell(3000)->addText("Tranches horaires de mesures", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(6000)->addText("Matinée : 07h00 à 12h00\nAprès-midi : 13h00 à 21h00", ['name' => 'Arial']);

        // Footer
        $this->addFooter($section);
    }

    private function pageMateriel($phpWord)
    {
        // Nouvelle section
        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        // Logo
        $section->addImage(storage_path('app/public/delcom.png'), [
            'width' => 120,
            'height' => 60,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT,
        ]);

        $section->addTextBreak(2);

        // ===========================
        // PARTIE III : DESCRIPTION DU MATÉRIEL
        // ===========================
        $section->addText(
            "III.   Description du matériel",
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT]
        );

        $section->addTextBreak(1);

        // Style du tableau (plus espacé)
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 150, // espace interne plus grand
            'width' => 9500,
            'alignment' => \PhpOffice\PhpWord\SimpleType\JcTable::CENTER
        ];

        $cellStyle = [
            'valign' => 'center', // centre vertical
        ];

        $table = $section->addTable($tableStyle);

        // Ligne d'en-tête
        $table->addRow(900); // hauteur plus grande
        $table->addCell(3000, $cellStyle)->addText("DÉSIGNATION", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(2000, $cellStyle)->addText("NOMBRE", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(4000, $cellStyle)->addText("IMAGE", ['bold' => true, 'name' => 'Arial']);

        // Liste du matériel (désignation, nombre, image)
        $materiels = [
            ["Outil de mesure ACCUVER XCAL5", "2", "materiel/1.png"],
            ["Outil d’analyse ACCUVER XCAP-M", "2", "materiel/2.png"],
            ["Terminal ACCUVER XCAL-SMART (SAMSUNG A52 5G)", "8", "materiel/3.jpg"],
            ["Terminal NEMO HANDY (XIAOMI 11T PRO 5G)", "24", "materiel/4.jpg"],
            ["Outil d’analyse TEMS DISCOVERY", "2", "materiel/5.png"],
            ["Terminal TEMS POCKET (XIAOMI 11T PRO 5G)", "24", "materiel/6.jpg"],
            ["ORDINATEURS (THINKPAD LENOVO, 16 Go RAM, Core i7, 512 G SSD)", "6", "materiel/7.jpg"],
            ["GPS professionnel externe (BU-353N5)", "3", "materiel/8.jpg"],
        ];

        // Remplissage dynamique
        foreach ($materiels as $m) {
            $table->addRow(1200); // hauteur de ligne augmentée
            $table->addCell(3000, $cellStyle)->addText($m[0], ['name' => 'Arial']);
            $table->addCell(2000, $cellStyle)->addText($m[1], ['name' => 'Arial']);
            $table->addCell(4000, $cellStyle)->addImage(storage_path("app/public/" . $m[2]), [
                'width' => 100,
                'height' => 100,
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
            ]);
        }

        // Footer
        $this->addFooter($section);
    }



    /**
     * Pied de page
     */
    private function addFooter($section)
    {
        $footer = $section->addFooter();

        // Ligne 1 : adresse
        $footer->addText(
            "Ouèdo, Cité Béthel, Villa 24K – Abomey-Calavi / Tél. : (00229) 01 94 69 45 55",
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        // Ligne 2 : site web + email
        $footer->addText(
            "https://delcomgroup-tech.com / E-mail : infos@delcomgroup-tech.com",
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        // Ligne 3 : agrément
        $footer->addText(
            "AGREMENT N°2022-254/ARCEP/PT/SE/DJPC/DAR/DCT/GU",
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );
    }
}
