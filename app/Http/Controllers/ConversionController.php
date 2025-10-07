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
                    $key = trim(strtoupper((string) $cells[0]));
                    $value = $cells[1];
                    if ($key !== '') {
                        $data[$key] = $value;
                    }
                }
            }

            // Extraction des points statiques: colonne A = libellé, B = Noms, C = Latitude/Longitude
            $pointsStatiques = [];
            $highestRow = $sheet->getHighestRow();
            for ($r = 1; $r <= $highestRow; $r++) {
                $colA = trim((string) $sheet->getCell('A' . $r)->getValue());
                $normalizedA = strtoupper($colA);
                if ($normalizedA === strtoupper('Coordonnées géographiques des points statiques')) {
                    $r++;
                    while ($r <= $highestRow) {
                        $name = trim((string) $sheet->getCell('B' . $r)->getValue());
                        $coords = trim((string) $sheet->getCell('D' . $r)->getValue());
                        $stopA = trim((string) $sheet->getCell('A' . $r)->getValue());
                        // Arrêt si la colonne B (nom) est vide et qu'on rencontre une nouvelle section en A
                        if ($name === '' && $coords === '' && $stopA !== '') {
                            break;
                        }
                        if ($name === '' && $coords === '') {
                            // ligne vide => fin de la liste
                            break;
                        }
                        $pointsStatiques[] = [$name, $coords];
                        $r++;
                    }
                    break;
                }
            }
            if (!empty($pointsStatiques)) {
                $data['POINTS_STATIQUES'] = $pointsStatiques;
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
            $this->pageIndicateursPerformance($phpWord, $data);

            // Génération du nom du fichier
            $client = strtoupper($data['CLIENT'] ?? 'Client');
            $arr = strtoupper($data['ARRONDISSEMENT'] ?? 'Arrondissement');
            $comm = strtoupper($data['COMMUNE'] ?? 'Commune');
            $dep = strtoupper($data['DEPARTEMENT'] ?? 'Département');
            $clean = fn($string) => preg_replace('/[\/\\\:\*\?"<>\|]/', '', $string);
            $fileName = "RAPPORT {$clean($client)} {$clean($arr)} {$clean($comm)} {$clean($dep)}.docx";
            $filePath = storage_path("app/public/$fileName");


            $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($filePath);

            DB::commit();

            $downloadUrl = asset("storage/" . rawurlencode($fileName));

            return response()->json([
                'download_url' => $downloadUrl,
                'file_name' => $fileName
            ]);
        } catch (\Exception $e) {
            DB::rollBack();


            foreach ($imagePaths as $img) {
                if (file_exists($img)) unlink($img);
            }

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
        // Section pour la page de garde uniquement
        $section = $phpWord->addSection([
            'marginTop' => 0,
            'marginBottom' => 0,
            'marginLeft' => 0,
            'marginRight' => 0,
            'differentFirstPageHeaderFooter' => true,
        ]);

        // IMAGE DE FOND
        $section->addImage(
            storage_path('app/public/garde.png'),
            [
                'width' => 595,
                'height' => 842,
                'positioning' => 'absolute',
                'posHorizontal' => \PhpOffice\PhpWord\Style\Image::POSITION_HORIZONTAL_LEFT,
                'posVertical'   => \PhpOffice\PhpWord\Style\Image::POSITION_VERTICAL_TOP,
                'wrappingStyle' => 'behind',
                'keepAspectRatio' => true,
            ]
        );

        // Contenu
        $section->addTextBreak(20);
        $arrondissement = $data['ARRONDISSEMENT'] ?? '';
        $commune = $data['COMMUNE'] ?? '';
        $departement = $data['DEPARTEMENT'] ?? '';
        $client = $data['CLIENT'] ?? '';
        $dateDebut = $data['DATE DEBUT'] ?? date('d/m/Y');

        $titre = "RAPPORT DE CAMPAGNE DE MESURES DE CONTRÔLES DE COUVERTURE " .
            "ET DE LA QUALITÉ DE SERVICE DE RÉSEAUX MOBILES POUR " .
            "$arrondissement - $commune ($departement)";


        $titleTable = $section->addTable(['width' => 9500, 'alignment' => JcTable::CENTER]);
        $titleTable->addRow(1200);
        $titleCell = $titleTable->addCell(9500, ['bgColor' => '1F2C56', 'valign' => 'center']);
        $titleCell->addText(
            strtoupper($titre),
            ['bold' => true, 'size' => 18, 'name' => 'Calibri', 'color' => 'FFD700'],
            ['alignment' => Jc::CENTER]
        );

        $section->addTextBreak(8);
        $section->addText(
            strtoupper($client),
            ['bold' => true, 'size' => 22, 'name' => 'Calibri', 'color' => '0000FF'],
            ['alignment' => Jc::CENTER]
        );
        $section->addTextBreak(15);

        $dateObj = \DateTime::createFromFormat('d/m/Y', $dateDebut);
        setlocale(LC_TIME, 'fr_FR.UTF-8', 'fra');
        $moisAnnee = $dateObj ? strftime('%B %Y', $dateObj->getTimestamp()) : '';
        $section->addText(
            strtoupper($moisAnnee),
            ['bold' => true, 'size' => 16, 'name' => 'Calibri'],
            ['alignment' => Jc::CENTER]
        );

        // Footer uniquement sur la page de garde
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
        $table = $section->addTable(['width' => 9500, 'alignment' => JcTable::CENTER]);
        $table->addRow(1200);
        $cell = $table->addCell(9500, ['bgColor' => '1F2C56', 'valign' => 'center']);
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
            'cellMargin' => 150,
            'width' => 9500,
            'alignment' => JcTable::CENTER
        ];

        $cellStyle = [
            'valign' => 'center',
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
            $table->addCell(3000, $cellStyle)->addText($m[0], ['name' => 'Calibri', 'bold' => true]);
            $table->addCell(2000, $cellStyle)->addText($m[1], ['name' => 'Calibri', 'bold' => true]);
            $table->addCell(4000, $cellStyle)->addImage(storage_path("app/public/" . $m[2]), [
                'width' => 140,
                'height' => 100,
                'alignment' => Jc::CENTER,
                'wrappingStyle' => 'square',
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
        $table->addCell(3000, ['vMerge' => 'restart'])->addText("Description géographique", ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText("Arrondissement", ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['ARRONDISSEMENT'], ['name' => 'Calibri']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText("Commune", ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['COMMUNE'], ['name' => 'Calibri']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText("Département", ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['DEPARTEMENT'], ['name' => 'Calibri']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText("Type de zone (ARCEP)", ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['TYPE_DE_ZONE'] ?? ($data['TYPE DE ZONE'] ?? ''), ['name' => 'Calibri']);

        // --- Cartographie de la zone ---
        $table->addRow();
        $table->addCell(3000)->addText("Cartographie de la zone", ['bold' => true, 'name' => 'Calibri']);
        $cell = $table->addCell(6000, ['gridSpan' => 2]);
        if (!empty($imagePaths['cartographie_zone']) && file_exists($imagePaths['cartographie_zone'])) {
            $cell->addImage($imagePaths['cartographie_zone'], [
                'width' => 270,
                'height' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER
            ]);
        } else {
            $cell->addText("(Image manquante)", ['name' => 'Arial']);
        }

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'restart'])->addText("Coordonnées géographiques des points statiques", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText("Noms", ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText("Latitude (°), Longitude (°)", ['bold' => true, 'name' => 'Arial']);

        $points = $data['POINTS_STATIQUES'] ?? [];

        if (!empty($points)) {
            foreach ($points as $p) {
                $table->addRow();
                $table->addCell(3000, ['vMerge' => 'continue']);
                $table->addCell(3000)->addText((string) ($p[0] ?? ''), ['name' => 'Arial']);
                $table->addCell(3000)->addText((string) ($p[1] ?? ''), ['name' => 'Arial']);
            }
        } else {
            $table->addRow();
            $table->addCell(3000, ['vMerge' => 'continue']);
            $table->addCell(3000)->addText('(Non renseigné)', ['name' => 'Arial']);
            $table->addCell(3000)->addText('', ['name' => 'Arial']);
        }

        $table->addRow();
        $table->addCell(3000)->addText("Cartographie de la zone avec les points statiques retenus", ['bold' => true, 'name' => 'Arial']);
        $cell = $table->addCell(6000, ['gridSpan' => 2]);
        if (!empty($imagePaths['cartographie_points']) && file_exists($imagePaths['cartographie_points'])) {
            $cell->addImage($imagePaths['cartographie_points'], [
                'width' => 270,
                'height' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER
            ]);
        } else {
            $cell->addText("(Image manquante)", ['name' => 'Arial']);
        }
        $section->addTextBreak(4);
        $this->addFooter($section);
    }

    /**
     * Indicateur de performance
     */
    private function pageIndicateursPerformance($phpWord, $data)
    {
        // Section unique pour titre + paragraphe + tableau
        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        // Titre
        $section->addText(
            "4.3. Rappel des indicateurs de performance et des seuils",
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(1);

        // Zone choisie
        $zone = strtoupper((string) ($data['TYPE_DE_ZONE'] ?? ($data['TYPE DE ZONE'] ?? 'ZONE 1')));
        if (!in_array($zone, ['ZONE 1', 'ZONE 2', 'ZONE 3'])) {
            $zone = 'ZONE 1';
        }

        // Paragraphe explicatif
        $section->addText(
            "Les indicateurs de performance et les seuils d’une localité de type $zone définis par la décision N°2020-207/ARCEP/PT/SE/DJPC/DCT/GU du 17 juillet 2020 de l’ARCEP BENIN sont récapitulés dans le tableau suivant (UL : Upload / DL : Download) :",
            ['size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::BOTH]
        );

        $section->addTextBreak(4);

        // Tableau dans la même section
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'width' => 9000,
        ]);

        // En-têtes avec libellé zone
        $table->addRow(900);
        $headers = [
            'N°',
            'Services',
            'Indicateurs',
            'Définition',
            "Seuils (2022), $zone\nTcg : Taux de couverture géographique"
        ];
        foreach ($headers as $h) {
            $cell = $table->addCell(2000, ['valign' => 'center']);
            $cell->addText($h, ['bold' => true, 'name' => 'Calibri'], [
                'breakWord' => true,
                'spaceAfter' => 0,
                'lineHeight' => 1
            ]);
        }

        // Définition des services et indicateurs
        $rowsFixed = [
            ['Couverture Radio 2G', [
                ['RxLev', 'Niveau du signal reçu en 2G'],
            ]],
            ['Couverture Radio 3G', [
                ['RSCP', 'Niveau du signal reçu en 3G'],
            ]],
            ['Couverture Radio 4G', [
                ['RSRP', 'Niveau du signal reçu en 4G'],
            ]],
            ['Voix', [
                ['Taux de communications réussies', 'Rapport du nombre d’appels établis et maintenus pendant 2 minutes sur le nombre total de tentatives d’appels'],
                ['Taux de blocage des appels', 'Rapport du nombre de tentatives d’appels bloqués sur le nombre total de tentatives d’appels'],
                ['Taux de coupure des appels', 'Rapport du nombre d’appels interrompus sur le nombre total d’appels établis'],
                ['MOS : Note requise', 'Note moyenne d’appréciation de la qualité d’écoute'],
            ]],
            ['SMS', [
                ['Taux de succès d’envoi et de réception des SMS dans un délai < 6 s', 'Rapport du nombre de SMS envoyés et reçus avec succès en moins de 6 secondes sur le nombre total de SMS envoyés'],
            ]],
            ['Service Data 3G HTTP', [
                ['Taux de connexion réussie à internet', 'Rapport du nombre de pages web affichées sur le nombre total de tentatives'],
                ['Durée moyenne d’établissement d’une connexion internet', 'Rapport de la somme des délais de connexions établies sur le nombre total de tentatives de connexion de données'],
                ['Taux d’échec de connexion à internet', 'Rapport du nombre d’échecs de demandes d’affichage d’une page web sur le nombre total de tentatives'],
                ['Débit moyen de transmission de données sur internet', 'Volume de données écoulé par unité de temps pour un nombre de sessions'],
            ]],
            ['Service Data 3G FTP', [
                ['Débit de téléchargement de données DL-3G', 'Volume de données écoulé par unité de temps pour un nombre de sessions en Downlink'],
                ['Débit de chargement de données UL-3G', 'Volume de données écoulé par unité de temps pour un nombre de sessions en Uplink'],
                ['Taux d’échec de connexion FTP', 'Rapport du nombre d’échecs de chargement ou de téléchargement d’un fichier FTP sur le nombre total de tentatives'],
            ]],
            ['Service Data 4G', [
                ['Taux d’échec de connexion à internet', 'Rapport du nombre d’échecs de demandes d’affichage d’une page web sur le nombre total de tentatives'],
                ['Taux de coupure de connexion internet', 'Rapport du nombre de connexions coupées sur le nombre total de connexions établies'],
                ['Débit de téléchargement de données DL-4G', 'Volume de données écoulé par unité de temps pour un nombre de sessions en Downlink'],
                ['Débit de chargement de données UL-4G', 'Volume de données écoulé par unité de temps pour un nombre de sessions en Uplink'],
            ]],
        ];

        // Seuils dynamiques (par zone)
        // Seuils dynamiques
        $seuils = [
            'ZONE 1' => [
                '> - 87 dBm, Tcg ≥ 90%',
                '> - 85 dBm, Tcg ≥ 90%',
                '> - 90 dBm, Tcg ≥ 90%',
                '≥ 99%',
                '< 1%',
                '< 1%',
                '≥ 2,8',
                '≥ 96%',
                '< 10 s',
                '< 3%',
                '≥ 2 Mbps',
                '≥ 1 Mbps',
                '≥ 2 Mbps',
                '< 3%',
                '< 3%',
                '< 3%',
                '≤ 3%',
                '≥ 5 Mbps',
                '≥ 2 Mbps'
            ],

            'ZONE 2' => [
                '> - 87 dBm, Tcg ≥ 90%',
                '> - 85 dBm, Tcg ≥ 90%',
                '> - 90 dBm, Tcg ≥ 90%',
                '≥ 95%',
                '< 1%',
                '< 1%',
                '≥ 2,8',
                '≥ 95%',
                '< 15 s',
                '< 3%',
                '≥ 384 kbps',
                '≥ 384 kbps',
                '≥ 144 kbps',
                '< 3%',
                '< 3%',
                '< 3%',
                '≤ 3%',
                '≥ 5 Mbps',
                '≥ 2 Mbps'
            ],

            'ZONE 3' => [
                '> - 87 dBm, Tcg ≥ 90%',
                '> - 85 dBm, Tcg ≥ 90%',
                '> - 90 dBm, Tcg ≥ 90%',
                '≥ 95%',
                '< 5%',
                '< 5%',
                '≥ 2,8',
                '≥ 95%',
                '< 20 s',
                '< 5%',
                '≥ 384 kbps',
                '≥ 384 kbps',
                '≥ 100 kbps',
                '< 3%',
                '< 3%',
                '< 3%',
                '≤ 3%',
                '≥ 5 Mbps',
                '≥ 2 Mbps'
            ],
        ];

        $col5 = $seuils[$zone];

        $numero = 1;
        $seuilIndex = 0;

        foreach ($rowsFixed as $block) {
            $service = $block[0];
            $indicateurs = $block[1];
            $rowCount = count($indicateurs);

            foreach ($indicateurs as $i => $indicateur) {
                $row = $table->addRow(900);

                // Colonne N°
                if ($i === 0) {
                    $row->addCell(800, ['vMerge' => 'restart'])->addText($numero, ['name' => 'Arial', 'size' => 10]);
                } else {
                    $row->addCell(800, ['vMerge' => 'continue']);
                }

                // Colonne Services
                if ($i === 0) {
                    $row->addCell(2500, ['vMerge' => 'restart'])->addText($service, ['name' => 'Arial', 'size' => 10]);
                } else {
                    $row->addCell(2500, ['vMerge' => 'continue']);
                }

                // Colonne Indicateurs
                $row->addCell(3000)->addText($indicateur[0], ['name' => 'Arial', 'size' => 10]);

                // Colonne Définition
                $row->addCell(3500)->addText($indicateur[1], ['name' => 'Arial', 'size' => 10]);

                // Colonne Seuil (dynamique selon zone)
                $row->addCell(2500)->addText($col5[$seuilIndex], ['name' => 'Arial', 'size' => 10]);

                $seuilIndex++;
            }

            $numero++;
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
