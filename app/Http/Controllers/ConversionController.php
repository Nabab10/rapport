<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpWord\Style\Table;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpWord\SimpleType\JcTable;

class ConversionController extends Controller
{
    public function index()
    {
        return view('conversion.index');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xls,xlsx',
            'cartographie_zone' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'cartographie_points' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'excel_file.required' => 'Le fichier Excel est requis.',
            'excel_file.file' => 'Le fichier Excel doit être un fichier valide.',
            'excel_file.mimes' => 'Le fichier Excel doit être au format .xls ou .xlsx.',

            'cartographie_zone.image' => 'La cartographie de la zone doit être une image.',
            'cartographie_zone.mimes' => 'La cartographie de la zone doit être au format JPG, JPEG ou PNG.',
            'cartographie_zone.max' => "L'image de la cartographie de la zone ne doit pas dépasser 2 Mo.",

            'cartographie_points.image' => 'La cartographie avec points statiques doit être une image.',
            'cartographie_points.mimes' => 'La cartographie avec points statiques doit être au format JPG, JPEG ou PNG.',
            'cartographie_points.max' => 'La cartographie avec points statiques ne doit pas dépasser 2 Mo.',
        ]);

        $imagePaths = [];
        DB::beginTransaction();
        try {
            // Stockage des images
            if ($request->hasFile('cartographie_zone')) {
                $path = $request->file('cartographie_zone')->store('images', 'public');
                $imagePaths['cartographie_zone'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('cartographie_points')) {
                $path = $request->file('cartographie_points')->store('images', 'public');
                $imagePaths['cartographie_points'] = storage_path('app/public/' . $path);
            }

            // Lecture du fichier Excel
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $data = [];
            foreach ($sheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(true);
                $cells = [];
                foreach ($cellIterator as $cell) $cells[] = $cell->getValue();
                if (count($cells) >= 2) {
                    $key = trim(strtoupper($cells[0]));
                    $value = $cells[1];
                    $data[$key] = $value;
                }
            }

            // Conversion des dates Excel
            if (!empty($data['DATE DEBUT'])) {
                $data['DATE DEBUT'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($data['DATE DEBUT'])->format('d/m/Y');
            }
            if (!empty($data['DATE FIN'])) {
                $data['DATE FIN'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($data['DATE FIN'])->format('d/m/Y');
            }

            // Création du document Word
            $phpWord = new PhpWord();
            $this->pageGarde($phpWord, $data);
            $this->pagePlan($phpWord);
            $this->pageContexte($phpWord, $data);
            $this->pageMateriel($phpWord);
            $this->pageMethodologie($phpWord);
            $this->pageDescriptionMilieu($phpWord, $data, $imagePaths);

            // Génération du nom du fichier
            $client = strtoupper($data['CLIENT'] ?? 'Client');
            $arr = strtoupper($data['ARRONDISSEMENT'] ?? 'Arrondissement');
            $comm = strtoupper($data['COMMUNE'] ?? 'Commune');
            $dep = strtoupper($data['DEPARTEMENT'] ?? 'Département');
            $clean = fn($string) => preg_replace('/[\/\\\:\*\?"<>\|]/', '', $string);
            $fileName = "RAPPORT {$clean($client)} {$clean($arr)} {$clean($comm)} {$clean($dep)}.docx";
            $filePath = storage_path("app/public/$fileName");

            // Sauvegarde Word
            $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($filePath);

            DB::commit(); // Valide la transaction

            return response()->download($filePath);
        } catch (\Exception $e) {
            DB::rollBack(); // Annule la transaction

            // Supprimer les images enregistrées si erreur
            foreach ($imagePaths as $img) {
                if (file_exists($img)) unlink($img);
            }

            // Retourner l'erreur pour debug
            return response()->json([
                'message' => 'Une erreur est survenue lors de la génération du rapport.',
                'error' => $e->getMessage()
            ], 500);
        }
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
        // Header pour numéro de page
        $header = $section->addHeader();
        $header->addPreserveText(
            '{PAGE}',
            ['size' => 12, 'name' => 'Calibri'],
            ['alignment' => Jc::RIGHT] // en haut à droite
        );

        // Logo
        $section->addImage(storage_path('app/public/delcom.png'), [
            'width' => 120,
            'height' => 60,
            'alignment' => Jc::LEFT,
        ]);

        $section->addTextBreak(15);


        // Titre principal complet avec commune/département
        $arrondissement = $data['ARRONDISSEMENT'] ?? '';
        $commune = $data['COMMUNE'] ?? '';
        $departement = $data['DEPARTEMENT'] ?? '';

        $titre = "RAPPORT DE CAMPAGNE DE MESURES DE CONTRÔLES DE COUVERTURE " .
            "ET DE LA QUALITÉ DE SERVICE DE RÉSEAUX MOBILES POUR " .
            "$arrondissement - $commune ($departement)";

        $section->addText(
            strtoupper($titre),
            [
                'bold' => true,
                'size' => 18,
                'name' => 'Calibri',
            ],
            ['alignment' => Jc::CENTER]
        );

        $section->addTextBreak(8);

        // Client en bleu
        $client = $data['CLIENT'] ?? '';
        $section->addText(
            strtoupper($client),
            ['bold' => true, 'size' => 22, 'name' => 'Calibri', 'color' => '0000FF'],
            ['alignment' => Jc::CENTER]
        );

        $section->addTextBreak(15);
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
            ['bold' => true, 'size' => 16, 'name' => 'Calibri'],
            ['alignment' => Jc::CENTER]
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

        $header = $section->addHeader();
        $header->addPreserveText(
            '{PAGE}',
            ['size' => 12, 'name' => 'Calibri'],
            ['alignment' => Jc::RIGHT]
        );


        // Logo en haut à gauche
        $section->addImage(storage_path('app/public/delcom.png'), [
            'width' => 120,
            'height' => 60,
            'alignment' => Jc::LEFT,
        ]);

        $section->addTextBreak(5);
        // Titre centré avec fond bleu
        $table = $section->addTable();
        $table->addRow();
        $cell = $table->addCell(9000, ['bgColor' => '1F2C56']);
        $cell->addText(
            "Table des matières",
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
            'alignment' => Jc::LEFT,
        ]);

        $section->addTextBreak(3);

        // ===========================
        // PARTIE I : CONTEXTE
        // ===========================
        $section->addText(
            "I.   Contexte",
            ['bold' => true, 'size' => 14, 'name' => 'Calibri'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(3);

        $texte1 = "Le cabinet DELCOM GROUP réalise des mesures de qualité de service des réseaux mobiles. 
Il s’agit des mesures de la couverture du réseau, de la qualité des services Voix, SMS et Data, selon le protocole de mesure de la décision N°2020-350/ARCEP/PT/SE/DAF/DJPC/DAR/DCT/GU du 15 décembre 2020 de l’Autorité de Régulation des Communications Electroniques et de la Poste du Bénin (ARCEP BENIN). 
Cette décision décrit le protocole de réalisation des mesures de la couverture, de la qualité de service et de la qualité expérientielle des réseaux mobiles de communication électronique en République du Bénin.";

        $section->addText($texte1, ['size' => 13, 'name' => 'Calibri'], ['alignment' => Jc::BOTH]);
        $section->addTextBreak(1);

        $texte2 = "Ces mesures permettent d’évaluer la qualité de service des réseaux mobiles des opérateurs et de garantir le respect des indicateurs de qualité de service des réseaux de communications électroniques mobiles ouverts au public en République du Bénin tels que prévus par la décision N°2020-207/ARCEP/PT/SE/DJPC/DCT/GU du 17 juillet 2020 de l’ARCEP BENIN.";
        $section->addText($texte2, ['size' => 13, 'name' => 'Calibri'], ['alignment' => Jc::BOTH]);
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

        $section->addText($texte3, ['size' => 13, 'name' => 'Calibri'], ['alignment' => Jc::BOTH]);

        $section->addTextBreak(2);

        // ===========================
        // PARTIE II : PRÉSENTATION
        // ===========================
        $section->addText(
            "II.   Présentation de la campagne de mesures",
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

        // Ligne 1
        $table->addRow();
        $table->addCell(3000)->addText("Objet de la campagne", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(6000)->addText("Évaluation de la couverture et de la qualité de service des réseaux mobiles", ['name' => 'Arial']);

        // Ligne 2
        $table->addRow();
        $table->addCell(3000)->addText("Opérateur concerné", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(6000)->addText("MOOV AFRICA BENIN (MAB)", ['name' => 'Arial']);

        // Ligne 3
        $table->addRow();
        $table->addCell(3000)->addText("Date(s) des mesures", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(6000)->addText("Jeudi 03 juillet 2025 (1 jour)", ['name' => 'Arial']);

        // Ligne 4 avec plusieurs lignes
        $table->addRow();
        $table->addCell(3000)->addText("Tranches horaires de mesures", ['bold' => true, 'name' => 'Arial']);
        $cell = $table->addCell(6000);

        // Méthode pour conserver les sauts de ligne
        $cell->addText("Matinée : 07h00 à 12h00", ['name' => 'Arial']);
        $cell->addText("Après-midi : 13h00 à 21h00", ['name' => 'Arial']);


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
            'alignment' => Jc::LEFT,
        ]);

        $section->addTextBreak(4);

        // ===========================
        // PARTIE III : DESCRIPTION DU MATÉRIEL
        // ===========================
        $section->addText(
            "III.   Description du matériel",
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(1);

        // Style du tableau (plus espacé)
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 150, // espace interne plus grand
            'width' => 9500,
            'alignment' => JcTable::CENTER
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
            $table->addRow(1200);
            $table->addCell(3000, $cellStyle)->addText($m[0], ['name' => 'Arial']);
            $table->addCell(2000, $cellStyle)->addText($m[1], ['name' => 'Arial']);
            $table->addCell(4000, $cellStyle)->addImage(storage_path("app/public/" . $m[2]), [
                'width' => 100,
                'height' => 100,
                'alignment' => Jc::CENTER,
            ]);
        }
        // Footer
        $this->addFooter($section);
    }

    /**
     * Page Méthodologie des mesures
     */
    private function pageMethodologie($phpWord)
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
            'alignment' => Jc::LEFT,
        ]);

        $section->addTextBreak(2);

        // ===========================
        // PARTIE IV : MÉTHODOLOGIE DES MESURES
        // ===========================
        // Titre de la section
        $section->addText(
            "4.1 Protocole de mesures",
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(1);

        // Texte introductif
        $section->addText(
            "Les mesures ont été réalisées en véhicule (IN CAR) conformément aux décisions suivantes de l’ARCEP BENIN :",
            ['size' => 13, 'name' => 'Arial'],
            ['alignment' => Jc::BOTH]
        );

        $section->addTextBreak(1);

        $decisions = [
            "La décision N°2020-207/ARCEP/PT/SE/DJPC/DCT/GU du 17 juillet 2020 fixant les indicateurs de qualité de service des réseaux de communications électroniques mobiles ouverts au public en République du Bénin ;",
            "La décision N°2020-350/ARCEP/PT/SE/DAF/DJPC/DAR/DCT/GU du 15 décembre 2020 portant approbation du protocole de réalisation des mesures de la couverture, de la qualité de service et de la qualité expérientielle des réseaux mobiles de communication électronique en République du BENIN."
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
        // Tableau des services
        $services = [
            ["Tests / Services", "Couverture", "Dynamique Voix", "SMS", "Statique Data", "HTTP", "FTP"],
            ["Réseau 2G", "", "", "", "", "", ""],
            ["Réseau 3G", "", "", "", "", "", ""],
            ["Réseau 4G", "", "", "", "", "", ""],
        ];

        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'width' => 9500,
            'alignment' => JcTable::CENTER
        ];

        $cellStyle = ['valign' => 'center'];

        $table = $section->addTable($tableStyle);

        foreach ($services as $row) {
            $table->addRow(900);
            foreach ($row as $cellText) {
                $table->addCell(1400, $cellStyle)->addText($cellText, ['bold' => true, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
            }
        }

        $section->addTextBreak(1);
        $texte2 = "Le nombre minimum de mesures (Services Voix et SMS) est réparti proportionnellement à la densité de la population de chaque arrondissement (Zone 1, 2 ou 3) et est fourni dans le protocole de réalisation des mesures de l’ARCEP BENIN. Le TOGBA de ABOMEY-CALAVI étant une localité de type ZONE 1, le nombre minimum de mesures (Services Voix et SMS) est de 300 mesures.";
        $section->addText($texte2, ['size' => 13, 'name' => 'Calibri'], ['alignment' => Jc::BOTH]);

        // Footer
        $this->addFooter($section);
    }
    private function pageDescriptionMilieu($phpWord, $data, $imagePaths = [])
    {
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
            'alignment' => Jc::LEFT,
        ]);

        $section->addTextBreak(2);

        // Titre de section
        $section->addText(
            "4.2. Description du milieu objet des mesures",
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
        $table->addCell(3000, ['vMerge' => 'restart'])->addText("Description géographique", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText("Arrondissement", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText($data['ARRONDISSEMENT'] ?? 'TOGBA', ['name' => 'Arial']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']); // continue merge
        $table->addCell(3000)->addText("Commune", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText($data['COMMUNE'] ?? 'ABOMEY-CALAVI', ['name' => 'Arial']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText("Département", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText($data['DEPARTEMENT'] ?? 'ATLANTIQUE', ['name' => 'Arial']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText("Type de zone (ARCEP)", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText($data['TYPE_DE_ZONE'] ?? 'ZONE 1', ['name' => 'Arial']);

        // --- Cartographie de la zone ---
        $table->addRow();
        $table->addCell(3000)->addText("Cartographie de la zone", ['bold' => true, 'name' => 'Arial']);
        $cell = $table->addCell(6000, ['gridSpan' => 2]);
        if (!empty($imagePaths['cartographie_zone']) && file_exists($imagePaths['cartographie_zone'])) {
            $cell->addImage($imagePaths['cartographie_zone'], [
                'width' => 400,
                'height' => 300,
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $cell->addText("(Image manquante)", ['name' => 'Arial']);
        }

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'restart'])->addText("Coordonnées géographiques des points statiques", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText("Noms", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText("Latitude (°), Longitude (°)", ['bold' => true, 'name' => 'Arial']);

        $points = [
            ["Ecole Primaire Publique de Drabo", "6.505, 2.30734"],
            ["CSP Sainte Johana", "6.49131, 2.31869"],
            ["Complexe scolaire Notre Dame de Fatima", "6.49221, 2.29506"],
            ["Complexe Scolaire Jean Piaget 3", "6.47743, 2.29529"],
            ["Cocon du savoir", "6.46349, 2.29954"],
            ["Marché de Tokan", "6.45843, 2.31744"],
            ["Stade Omnisport de Houeto", "6.44606, 2.31134"],
            ["Pharmacie de Centrale de Maria Gleta2 - PHARMACIE CAMP GUEZO 2", "6.43047, 2.2999"],
            ["Complexe scolaire et parascolaire le potier divin", "6.42013, 2.29308"],
        ];

        foreach ($points as $index => $p) {
            $table->addRow();
            // première cellule fusionnée
            $table->addCell(3000, ['vMerge' => 'continue']);
            $table->addCell(3000)->addText($p[0], ['name' => 'Arial']);
            $table->addCell(3000)->addText($p[1], ['name' => 'Arial']);
        }
        $table->addRow();
        $table->addCell(3000)->addText("Cartographie de la zone avec les points statiques retenus", ['bold' => true, 'name' => 'Arial']);
        $cell = $table->addCell(6000, ['gridSpan' => 2]);
        if (!empty($imagePaths['cartographie_points']) && file_exists($imagePaths['cartographie_points'])) {
            $cell->addImage($imagePaths['cartographie_points'], [
                'width' => 400,
                'height' => 300,
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $cell->addText("(Image manquante)", ['name' => 'Arial']);
        }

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
            ['alignment' => Jc::CENTER]
        );

        // Ligne 2 : site web + email
        $footer->addText(
            "https://delcomgroup-tech.com / E-mail : infos@delcomgroup-tech.com",
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => Jc::CENTER]
        );

        // Ligne 3 : agrément
        $footer->addText(
            "AGREMENT N°2022-254/ARCEP/PT/SE/DJPC/DAR/DCT/GU",
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => Jc::CENTER]
        );
    }
}
