<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpWord\Style\Table;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use PhpOffice\PhpSpreadsheet\Calculation\Calculation;

class ConversionController extends Controller
{
    public function index()
    {
        return view('arrondissement.index');
    }

    public function upload(Request $request)
    {


        $request->validate([
            'excel_file' => 'required|file|mimes:xls,xlsx',
            'cartographie_zone' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'cartographie_points' => 'required|image|mimes:jpg,jpeg,png|max:10240',

            'niveau_champ_2g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'niveau_champ_3g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'niveau_champ_4g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'niveau_champ_4g_800' => 'required|image|mimes:jpg,jpeg,png|max:10240',

            "graphique_2g" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "graphique_3g" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "graphique_4g" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "graphique_4g_800" => "required|image|mimes:jpg,jpeg,png|max:10240",

            // Histogrammes Service Voix
            "histo_voix_reussi" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "histo_voix_blocage" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "histo_voix_coupure" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "histo_voix_mos" => "required|image|mimes:jpg,jpeg,png|max:10240",

            // Histogramme Service SMS
            "histo_sms_succes" => "required|image|mimes:jpg,jpeg,png|max:10240",

            // Histogrammes HTTP WEB 3G
            "histo_3g_reussi" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "histo_3g_echec" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "histo_3g_ftp_dl" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "histo_3g_ftp_ul" => "required|image|mimes:jpg,jpeg,png|max:10240",

            // Histogrammes HTTP WEB 4G
            "histo_4g_echec" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "histo_4g_reussi" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "histo_4g_ftp_dl" => "required|image|mimes:jpg,jpeg,png|max:10240",
            "histo_4g_ftp_ul" => "required|image|mimes:jpg,jpeg,png|max:10240",
        ], [
            'excel_file.required' => 'Le fichier Excel est requis.',
            'excel_file.file' => 'Le fichier Excel doit être un fichier valide.',
            'excel_file.mimes' => 'Le fichier Excel doit être au format .xls ou .xlsx.',

            'cartographie_zone.image' => 'La cartographie de la zone doit être une image.',
            'cartographie_zone.required' => "L'image de cartographie de la zone est obligatoire.",
            'cartographie_zone.mimes' => 'La cartographie de la zone doit être au format JPG, JPEG ou PNG.',
            'cartographie_zone.max' => "L'image de la cartographie de la zone ne doit pas dépasser 10 Mo.",

            'cartographie_points.required' => "L'image de cartographie avec les points est obligatoire",
            'cartographie_points.image' => 'La cartographie avec points statiques doit être une image.',
            'cartographie_points.mimes' => 'La cartographie avec points statiques doit être au format JPG, JPEG ou PNG.',
            'cartographie_points.max' => 'La cartographie avec points statiques ne doit pas dépasser 10 Mo.',

            'niveau_champ_2g.image' => 'Le niveau de champ 2G doit être une image.',
            'niveau_champ_2g.mimes' => 'Le niveau de champ 2G doit être au format JPG, JPEG ou PNG.',
            'niveau_champ_2g.max' => 'Le niveau de champ 2G ne doit pas dépasser 10 Mo.',
            'niveau_champ_2g.required' => "L'image du niveau de champ 2G est obligatoire.",

            'niveau_champ_3g.image' => 'Le niveau de champ 3G doit être une image.',
            'niveau_champ_3g.mimes' => 'Le niveau de champ 3G doit être au format JPG, JPEG ou PNG.',
            'niveau_champ_3g.max' => 'Le niveau de champ 3G ne doit pas dépasser 10 Mo.',
            'niveau_champ_3g.required' => "L'image du niveau de champ 3G est obligatoire.",

            'niveau_champ_4g.image' => 'Le niveau de champ 4G doit être une image.',
            'niveau_champ_4g.mimes' => 'Le niveau de champ 4G doit être au format JPG, JPEG ou PNG.',
            'niveau_champ_4g.max' => 'Le niveau de champ 4G ne doit pas dépasser 10 Mo.',
            'niveau_champ_4g.required' => "L'image du niveau de champ 4G est obligatoire.",

            'niveau_champ_4g_800.image' => 'Le niveau de champ 4G (800 MHz) doit être une image.',
            'niveau_champ_4g_800.mimes' => 'Le niveau de champ 4G (800 MHz) doit être au format JPG, JPEG ou PNG.',
            'niveau_champ_4g_800.max' => 'Le niveau de champ 4G (800 MHz) ne doit pas dépasser 10 Mo.',
            'niveau_champ_4g_800.required' => "L'image du niveau de champ 4G (800 MHz) est obligatoire.",

            'graphique_2g.image' => 'Le graphique 2G doit être une image.',
            'graphique_2g.mimes' => 'Le graphique 2G doit être au format JPG, JPEG ou PNG.',
            'graphique_2g.max' => 'Le graphique 2G ne doit pas dépasser 10 Mo.',
            'graphique_2g.required' => "L'image du graphique 2G est obligatoire.",

            'graphique_3g.image' => 'Le graphique 3G doit être une image.',
            'graphique_3g.mimes' => 'Le graphique 3G doit être au format JPG, JPEG ou PNG.',
            'graphique_3g.max' => 'Le graphique 3G ne doit pas dépasser 10 Mo.',
            'graphique_3g.required' => "L'image du graphique 3G est obligatoire.",

            'graphique_4g.image' => 'Le graphique 4G doit être une image.',
            'graphique_4g.mimes' => 'Le graphique 4G doit être au format JPG, JPEG ou PNG.',
            'graphique_4g.max' => 'Le graphique 4G ne doit pas dépasser 10 Mo.',
            'graphique_4g.required' => "L'image du graphique 4G est obligatoire.",

            'graphique_4g_800.image' => 'Le graphique 4G (800 MHz) doit être une image.',
            'graphique_4g_800.mimes' => 'Le graphique 4G (800 MHz) doit être au format JPG, JPEG ou PNG.',
            'graphique_4g_800.max' => 'Le graphique 4G (800 MHz) ne doit pas dépasser 10 Mo.',
            'graphique_4g_800.required' => "L'image du graphique 4G (800 MHz) est obligatoire.",

            // Messages pour histogrammes Service Voix
            'histo_voix_reussi.required' => "L'histogramme des communications réussies est obligatoire.",
            'histo_voix_reussi.image' => "L'histogramme des communications réussies doit être une image.",
            'histo_voix_reussi.mimes' => "L'histogramme doit être au format JPG, JPEG ou PNG.",
            'histo_voix_reussi.max' => "L'histogramme ne doit pas dépasser 10 Mo.",

            'histo_voix_blocage.required' => "L'histogramme du taux de blocage est obligatoire.",
            'histo_voix_coupure.required' => "L'histogramme du taux de coupure est obligatoire.",
            'histo_voix_mos.required' => "L'histogramme de la note MOS est obligatoire.",

            // Messages pour histogramme Service SMS
            'histo_sms_succes.required' => "L'histogramme du service SMS est obligatoire.",

            // Messages pour histogrammes HTTP WEB 3G
            'histo_3g_reussi.required' => "L'histogramme des connexions réussies 3G est obligatoire.",
            'histo_3g_echec.required' => "L'histogramme des connexions échouées 3G est obligatoire.",
            'histo_3g_ftp_dl.required' => "L'histogramme FTP DL-3G est obligatoire.",
            'histo_3g_ftp_ul.required' => "L'histogramme FTP UL-3G est obligatoire.",

            // Messages pour histogrammes HTTP WEB 4G
            'histo_4g_echec.required' => "L'histogramme des connexions échouées 4G est obligatoire.",
            'histo_4g_reussi.required' => "L'histogramme des connexions réussies 4G est obligatoire.",
            'histo_4g_ftp_dl.required' => "L'histogramme FTP DL-4G est obligatoire.",
            'histo_4g_ftp_ul.required' => "L'histogramme FTP UL-4G est obligatoire.",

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
            if ($request->hasFile('niveau_champ_2g')) {
                $path = $request->file('niveau_champ_2g')->store('images', 'public');
                $imagePaths['niveau_champ_2g'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('niveau_champ_3g')) {
                $path = $request->file('niveau_champ_3g')->store('images', 'public');
                $imagePaths['niveau_champ_3g'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('niveau_champ_4g')) {
                $path = $request->file('niveau_champ_4g')->store('images', 'public');
                $imagePaths['niveau_champ_4g'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('niveau_champ_4g_800')) {
                $path = $request->file('niveau_champ_4g_800')->store('images', 'public');
                $imagePaths['niveau_champ_4g_800'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('graphique_2g')) {
                $path = $request->file('graphique_2g')->store('images', 'public');
                $imagePaths['graphique_2g'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('graphique_3g')) {
                $path = $request->file('graphique_3g')->store('images', 'public');
                $imagePaths['graphique_3g'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('graphique_4g')) {
                $path = $request->file('graphique_4g')->store('images', 'public');
                $imagePaths['graphique_4g'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('graphique_4g_800')) {
                $path = $request->file('graphique_4g_800')->store('images', 'public');
                $imagePaths['graphique_4g_800'] = storage_path('app/public/' . $path);
            }

            // Stockage des histogrammes Service Voix
            if ($request->hasFile('histo_voix_reussi')) {
                $path = $request->file('histo_voix_reussi')->store('images', 'public');
                $imagePaths['histo_voix_reussi'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('histo_voix_blocage')) {
                $path = $request->file('histo_voix_blocage')->store('images', 'public');
                $imagePaths['histo_voix_blocage'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('histo_voix_coupure')) {
                $path = $request->file('histo_voix_coupure')->store('images', 'public');
                $imagePaths['histo_voix_coupure'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('histo_voix_mos')) {
                $path = $request->file('histo_voix_mos')->store('images', 'public');
                $imagePaths['histo_voix_mos'] = storage_path('app/public/' . $path);
            }

            // Stockage de l'histogramme Service SMS
            if ($request->hasFile('histo_sms_succes')) {
                $path = $request->file('histo_sms_succes')->store('images', 'public');
                $imagePaths['histo_sms_succes'] = storage_path('app/public/' . $path);
            }

            // Stockage des histogrammes HTTP WEB 3G
            if ($request->hasFile('histo_3g_reussi')) {
                $path = $request->file('histo_3g_reussi')->store('images', 'public');
                $imagePaths['histo_3g_reussi'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('histo_3g_echec')) {
                $path = $request->file('histo_3g_echec')->store('images', 'public');
                $imagePaths['histo_3g_echec'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('histo_3g_ftp_dl')) {
                $path = $request->file('histo_3g_ftp_dl')->store('images', 'public');
                $imagePaths['histo_3g_ftp_dl'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('histo_3g_ftp_ul')) {
                $path = $request->file('histo_3g_ftp_ul')->store('images', 'public');
                $imagePaths['histo_3g_ftp_ul'] = storage_path('app/public/' . $path);
            }

            // Stockage des histogrammes HTTP WEB 4G
            if ($request->hasFile('histo_4g_echec')) {
                $path = $request->file('histo_4g_echec')->store('images', 'public');
                $imagePaths['histo_4g_echec'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('histo_4g_reussi')) {
                $path = $request->file('histo_4g_reussi')->store('images', 'public');
                $imagePaths['histo_4g_reussi'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('histo_4g_ftp_dl')) {
                $path = $request->file('histo_4g_ftp_dl')->store('images', 'public');
                $imagePaths['histo_4g_ftp_dl'] = storage_path('app/public/' . $path);
            }
            if ($request->hasFile('histo_4g_ftp_ul')) {
                $path = $request->file('histo_4g_ftp_ul')->store('images', 'public');
                $imagePaths['histo_4g_ftp_ul'] = storage_path('app/public/' . $path);
            }

            // Lecture du fichier Excel
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getActiveSheet();

            // RECUPERATION DES RESULTAS DE MESURE

            $couvertureRows = [
                '2G' => 68,
                '3G' => 74,
                '4G' => 79,
                '4G (800 MHz)' => 85,
            ];
            $couvertureData = [];
            foreach ($couvertureRows as $techno => $row) {
                $niveauSignal = $sheet->getCell("A$row")->getCalculatedValue();
                $tauxCouverture = $sheet->getCell("B$row")->getCalculatedValue();
                $seuilArcep = $sheet->getCell("C$row")->getCalculatedValue();
                $conformite = $sheet->getCell("D$row")->getCalculatedValue();

                $couvertureData[$techno] = [
                    'Niveau de signal' => $niveauSignal,
                    "Taux de couverture $techno" => $tauxCouverture,
                    'Seuil ARCEP' => $seuilArcep,
                    'Conformité' => $conformite,
                ];
            }
            $data = [];
            foreach ($sheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(true);
                $cells = [];

                foreach ($cellIterator as $cell) {
                    try {
                        $cells[] = $cell->getCalculatedValue();
                    } catch (\PhpOffice\PhpSpreadsheet\Calculation\Exception $e) {
                        $cells[] = $cell->getValue() ?? $cell->getFormattedValue();
                    }
                }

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

            // Extrait les données pour les recommandations
            $recommandationsData = [];
            $startRow = 194;
            $highestRow = $sheet->getHighestRow();

            // Lire l'entête pour vérifier si on est bien sur la bonne ligne
            $headerA = trim((string) $sheet->getCell("A$startRow")->getValue());
            $headerB = trim((string) $sheet->getCell("B$startRow")->getValue());
            $headerC = trim((string) $sheet->getCell("C$startRow")->getValue());
            $headerD = trim((string) $sheet->getCell("D$startRow")->getValue());

            if (
                strcasecmp($headerA, 'Services') === 0 &&
                strcasecmp($headerB, 'Nombre de KPIs ARCEP') === 0 &&
                strcasecmp($headerC, 'Nombre de KPIs conformes') === 0 &&
                strcasecmp($headerD, 'Recommandations') === 0
            ) {
                // Parcours des lignes après l'entête
                for ($r = $startRow + 1; $r <= $highestRow; $r++) {
                    $service = trim((string) $sheet->getCell("A$r")->getValue());
                    $nbKpisArcep = trim((string) $sheet->getCell("B$r")->getValue());

                    // Pour 'Nombre de KPIs conformes', on récupère la dernière valeur connue si c'est une formule
                    $cellConformes = $sheet->getCell("C$r");
                    if ($cellConformes->isFormula()) {
                        $nbKpisConformes = $cellConformes->getOldCalculatedValue(); // valeur directe sans la formule
                    } else {
                        $nbKpisConformes = trim((string) $cellConformes->getValue());
                    }

                    $recommandations = trim((string) $sheet->getCell("D$r")->getValue());

                    // Arrêt si service vide = fin du tableau
                    if ($service === '') {
                        break;
                    }

                    $recommandationsData[] = [
                        'service' => $service,
                        'kpis_arcep' => $nbKpisArcep,
                        'kpis_conformes' => $nbKpisConformes,
                        'recommandations' => $recommandations,
                    ];
                }
            }

            //SERVICE VOIX
            $voixData = [];
            $startRow = 95;
            $highestRow = $sheet->getHighestRow();

            // Lire l'en-tête si nécessaire
            $headerA = trim((string) $sheet->getCell("A$startRow")->getCalculatedValue());
            $headerB = trim((string) $sheet->getCell("B$startRow")->getCalculatedValue());
            $headerC = trim((string) $sheet->getCell("C$startRow")->getCalculatedValue());
            $headerD = trim((string) $sheet->getCell("D$startRow")->getCalculatedValue());
            $headerE = trim((string) $sheet->getCell("E$startRow")->getCalculatedValue());

            for ($r = $startRow + 1; $r <= $highestRow; $r++) {
                $service = trim((string) $sheet->getCell("A$r")->getCalculatedValue());
                if ($service === '')
                    break; // fin du tableau

                $voixData[] = [
                    'Service Voix' => $service,
                    'Nombre' => $sheet->getCell("B$r")->getCalculatedValue(),
                    'Taux/Valeur' => $sheet->getCell("C$r")->getFormattedValue(), // <-- valeur en % telle qu'affichée
                    'Seuil ARCEP' => $sheet->getCell("D$r")->getCalculatedValue(),
                    'Conformité' => $sheet->getCell("E$r")->getCalculatedValue(),
                ];
            }

            // KPI VALEURS
            $kpivaleurs = [];
            $startRow = 164;
            $highestRow = $sheet->getHighestRow();
            $calculation = Calculation::getInstance($sheet->getParent());

            for ($r = $startRow + 1; $r <= $highestRow; $r++) {
                $cell = $sheet->getCell("D$r");
                $rawValue = $cell->getValue();

                if (trim((string) $rawValue) === '') {
                    break; // fin des valeurs
                }

                // Si la cellule contient une formule
                if ($cell->isFormula()) {
                    $rawValue = $calculation->calculateCellValue($cell);
                }

                // Conversion % si besoin
                $style = $sheet->getStyle("D$r");
                $formatCode = $style->getNumberFormat()->getFormatCode();
                if (is_numeric($rawValue) && str_contains($formatCode, '%')) {
                    $valeur = number_format($rawValue * 100, 2, '.', '') . ' %';
                } else {
                    $valeur = $cell->getFormattedValue();
                }

                // On ajoute directement la valeur au tableau
                $kpivaleurs[] = $valeur;
            }




            // KPI CONFORMITÉ
            $kpiConformite = [];
            $startRow = 164;
            $highestRow = $sheet->getHighestRow();

            for ($r = $startRow + 1; $r <= $highestRow; $r++) {
                $cellValue = trim((string) $sheet->getCell("F$r")->getFormattedValue());

                if ($cellValue === '') {
                    break; // fin des valeurs
                }

                // On ne garde que "Conforme" ou "Non conforme"
                $kpiConformite[] = $cellValue;
            }



            // SERVICE SMS
            $smsData = [];
            $startRowSms = 107;

            // Lire l'en-tête (mêmes colonnes)
            $headerA = trim((string) $sheet->getCell("A$startRowSms")->getCalculatedValue());
            $headerB = trim((string) $sheet->getCell("B$startRowSms")->getCalculatedValue());
            $headerC = trim((string) $sheet->getCell("C$startRowSms")->getCalculatedValue());
            $headerD = trim((string) $sheet->getCell("D$startRowSms")->getCalculatedValue());
            $headerE = trim((string) $sheet->getCell("E$startRowSms")->getCalculatedValue());

            for ($r = $startRowSms + 1; $r <= $highestRow; $r++) {
                $service = trim((string) $sheet->getCell("A$r")->getCalculatedValue());
                if ($service === '')
                    break; // fin du tableau SMS

                $smsData[] = [
                    'Service SMS' => $service,
                    'Nombre' => $sheet->getCell("B$r")->getCalculatedValue(),
                    'Taux/Valeur' => $sheet->getCell("C$r")->getFormattedValue(),
                    'Seuil ARCEP' => $sheet->getCell("D$r")->getCalculatedValue(),
                    'Conformité' => $sheet->getCell("E$r")->getCalculatedValue(),
                ];
            }

            // SERVICE DATA 3G
            $data3G = [];
            $startRowData3G = 114;
            $highestRow = $sheet->getHighestRow();

            // Lire l'en-tête (mêmes colonnes)
            $headerA = trim((string) $sheet->getCell("A$startRowData3G")->getCalculatedValue());
            $headerB = trim((string) $sheet->getCell("B$startRowData3G")->getCalculatedValue());
            $headerC = trim((string) $sheet->getCell("C$startRowData3G")->getCalculatedValue());
            $headerD = trim((string) $sheet->getCell("D$startRowData3G")->getCalculatedValue());
            $headerE = trim((string) $sheet->getCell("E$startRowData3G")->getCalculatedValue());

            // Parcours des lignes suivantes
            for ($r = $startRowData3G + 1; $r <= $highestRow; $r++) {
                $service = trim((string) $sheet->getCell("A$r")->getCalculatedValue());
                if ($service === '')
                    break; // fin du tableau Data 3G

                $data3G[] = [
                    'HTTP WEB 3G ' => $service,
                    'Nombre' => $sheet->getCell("B$r")->getCalculatedValue(),
                    'Taux/Valeur' => $sheet->getCell("C$r")->getFormattedValue(),
                    'Seuil ARCEP' => $sheet->getCell("D$r")->getCalculatedValue(),
                    'Conformité' => $sheet->getCell("E$r")->getCalculatedValue(),
                ];
            }

            // SERVICE FTP 3G
            $ftp3GData = [];
            $startRowFtp = 126; // ligne de l'en-tête
            $highestRow = $sheet->getHighestRow();

            // Lire l'en-tête si nécessaire (mêmes colonnes)
            $headerA = trim((string) $sheet->getCell("A$startRowFtp")->getCalculatedValue());
            $headerB = trim((string) $sheet->getCell("B$startRowFtp")->getCalculatedValue());
            $headerC = trim((string) $sheet->getCell("C$startRowFtp")->getCalculatedValue());
            $headerD = trim((string) $sheet->getCell("D$startRowFtp")->getCalculatedValue());
            $headerE = trim((string) $sheet->getCell("E$startRowFtp")->getCalculatedValue());

            // Boucle pour récupérer les lignes
            for ($r = $startRowFtp + 1; $r <= $highestRow; $r++) {
                $service = trim((string) $sheet->getCell("A$r")->getCalculatedValue());
                if ($service === '') {
                    break; // fin du tableau FTP 3G
                }

                $ftp3GData[] = [
                    'FTP 3G' => $service,
                    'Nombre' => $sheet->getCell("B$r")->getCalculatedValue(),
                    'Taux/Valeur' => $sheet->getCell("C$r")->getFormattedValue(), // valeur formatée comme % si applicable
                    'Seuil ARCEP' => $sheet->getCell("D$r")->getCalculatedValue(),
                    'Conformité' => $sheet->getCell("E$r")->getCalculatedValue(),
                ];
            }

            // SERVICE DATA 4G
            $data4G = [];
            $startRowData3G = 139;
            $highestRow = $sheet->getHighestRow();

            // Lire l'en-tête (mêmes colonnes)
            $headerA = trim((string) $sheet->getCell("A$startRowData3G")->getCalculatedValue());
            $headerB = trim((string) $sheet->getCell("B$startRowData3G")->getCalculatedValue());
            $headerC = trim((string) $sheet->getCell("C$startRowData3G")->getCalculatedValue());
            $headerD = trim((string) $sheet->getCell("D$startRowData3G")->getCalculatedValue());
            $headerE = trim((string) $sheet->getCell("E$startRowData3G")->getCalculatedValue());

            // Parcours des lignes suivantes
            for ($r = $startRowData3G + 1; $r <= $highestRow; $r++) {
                $service = trim((string) $sheet->getCell("A$r")->getCalculatedValue());
                if ($service === '')
                    break; // fin du tableau Data 3G

                $data4G[] = [
                    'HTTP WEB 4G ' => $service,
                    'Nombre' => $sheet->getCell("B$r")->getCalculatedValue(),
                    'Taux/Valeur' => $sheet->getCell("C$r")->getFormattedValue(),
                    'Seuil ARCEP' => $sheet->getCell("D$r")->getCalculatedValue(),
                    'Conformité' => $sheet->getCell("E$r")->getCalculatedValue(),
                ];
            }

            // SERVICE FTP 4G
            $ftp4GData = [];
            $startRowFtp = 151; // ligne de l'en-tête
            $highestRow = $sheet->getHighestRow();

            // Lire l'en-tête si nécessaire (mêmes colonnes)
            $headerA = trim((string) $sheet->getCell("A$startRowFtp")->getCalculatedValue());
            $headerB = trim((string) $sheet->getCell("B$startRowFtp")->getCalculatedValue());
            $headerC = trim((string) $sheet->getCell("C$startRowFtp")->getCalculatedValue());
            $headerD = trim((string) $sheet->getCell("D$startRowFtp")->getCalculatedValue());
            $headerE = trim((string) $sheet->getCell("E$startRowFtp")->getCalculatedValue());

            // Boucle pour récupérer les lignes
            for ($r = $startRowFtp + 1; $r <= $highestRow; $r++) {
                $service = trim((string) $sheet->getCell("A$r")->getCalculatedValue());
                if ($service === '') {
                    break; // fin du tableau FTP 3G
                }

                $ftp4GData[] = [
                    'FTP 4G' => $service,
                    'Nombre' => $sheet->getCell("B$r")->getCalculatedValue(),
                    'Taux/Valeur' => $sheet->getCell("C$r")->getFormattedValue(), // valeur formatée comme % si applicable
                    'Seuil ARCEP' => $sheet->getCell("D$r")->getCalculatedValue(),
                    'Conformité' => $sheet->getCell("E$r")->getCalculatedValue(),
                ];
            }

            // --- Récupération de la conclusion depuis la cellule B212 ---
            $conclusionText = '';
            if ($sheet->getCell('B212')) {
                $conclusionText = trim((string) $sheet->getCell('B212')->getCalculatedValue());
            }

            // Préparer le tableau pour pageConclusion
            $conclusionData = [
                'texte' => $conclusionText
            ];

            // Création du document Word
            $phpWord = new PhpWord;
            $this->pageGarde($phpWord, $data);
            $this->pagePlan($phpWord);
            $this->pageContexte($phpWord, $data);
            $this->pageMateriel($phpWord);
            $this->pageMethodologie($phpWord);
            $this->pageDescriptionMilieu($phpWord, $data, $imagePaths);
            $this->pageIndicateursPerformance($phpWord, $data);
            $this->pageResultatsCouverture($phpWord, $imagePaths, $couvertureData);
            $this->pageResultatsServicesVoixSms($phpWord, $voixData, $smsData, $imagePaths);
            $this->pageResultatsServiceData($phpWord, $data3G, $ftp3GData, $data4G, $ftp4GData, $imagePaths);
            $this->pageRecapKpis($phpWord, $data, $kpiConformite, $kpivaleurs);
            $this->pageRecommandations($phpWord, $recommandationsData);
            $this->pageConclusion($phpWord, $conclusionData);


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

            $downloadUrl = asset('storage/' . rawurlencode($fileName));

            return response()->json([
                'download_url' => $downloadUrl,
                'file_name' => $fileName,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            // foreach ($imagePaths as $img) {
            //     if (file_exists($img)) {
            //         unlink($img);
            //     }
            // }

            return response()->json([
                'message' => 'Une erreur est survenue lors de la génération du rapport.',
                'error' => $e->getMessage(),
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
                'posVertical' => \PhpOffice\PhpWord\Style\Image::POSITION_VERTICAL_TOP,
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

        // Titre complet
        $titre = 'RAPPORT DE CAMPAGNE DE MESURES DE CONTRÔLES DE COUVERTURE ' .
            'ET DE LA QUALITÉ DE SERVICE DE RÉSEAUX MOBILES POUR ' .
            "$arrondissement - $commune ($departement)";

        // Tableau du titre qui prend 100% de la largeur
        $titleTable = $section->addTable([
            'width' => 100 * 50, // 100%
            'unit' => TblWidth::PERCENT,
            'alignment' => JcTable::CENTER,
        ]);

        $titleTable->addRow(1200);

        // Cellule du titre qui prend aussi 100%
        $titleCell = $titleTable->addCell(100 * 50, [
            'bgColor' => '1F2C56',
            'valign' => 'center',
        ]);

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
        $this->addFooter($section);
    }

    private function pageDescriptionMilieu($phpWord, $data, $imagePaths = [])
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

        // Titre de section
        $section->addText(
            '4.2. Description du milieu objet des mesures',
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
        $table->addCell(3000, ['vMerge' => 'restart'])->addText('Description géographique', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText('Arrondissement', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['ARRONDISSEMENT'], ['name' => 'Calibri']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText('Commune', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['COMMUNE'], ['name' => 'Calibri']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText('Département', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['DEPARTEMENT'], ['name' => 'Calibri']);

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'continue']);
        $table->addCell(3000)->addText('Type de zone (ARCEP)', ['bold' => true, 'name' => 'Calibri']);
        $table->addCell(3000)->addText($data['TYPE_DE_ZONE'] ?? ($data['TYPE DE ZONE'] ?? ''), ['name' => 'Calibri']);

        // --- Cartographie de la zone ---
        $table->addRow();
        $table->addCell(3000)->addText('Cartographie de la zone', ['bold' => true, 'name' => 'Calibri']);
        $cell = $table->addCell(6000, ['gridSpan' => 2]);
        if (!empty($imagePaths['cartographie_zone']) && file_exists($imagePaths['cartographie_zone'])) {
            $cell->addImage($imagePaths['cartographie_zone'], [
                'width' => 270,
                'height' => 250,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $cell->addText('(Image manquante)', ['name' => 'Arial']);
        }

        $table->addRow();
        $table->addCell(3000, ['vMerge' => 'restart'])->addText('Coordonnées géographiques des points statiques', ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText('Noms', ['bold' => true, 'name' => 'Arial']);
        $table->addCell(3000)->addText('Latitude (°), Longitude (°)', ['bold' => true, 'name' => 'Arial']);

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
        $table->addCell(3000)->addText('Cartographie de la zone avec les points statiques retenus', ['bold' => true, 'name' => 'Arial']);
        $cell = $table->addCell(6000, ['gridSpan' => 2]);
        if (!empty($imagePaths['cartographie_points']) && file_exists($imagePaths['cartographie_points'])) {
            $cell->addImage($imagePaths['cartographie_points'], [
                'width' => 270,
                'height' => 250,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $cell->addText('(Image manquante)', ['name' => 'Arial']);
        }
        $section->addTextBreak(4);
        $this->addFooter($section);
    }

    /**
     * Indicateur de performance
     */
    private function pageIndicateursPerformance($phpWord, $data)
    {
        // Nouvelle section
        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        // ===== HEADER =====
        $header = $section->addHeader();
        $headerTable = $header->addTable([
            'width' => 9500,
            'unit' => TblWidth::TWIP,
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
        ]);
        $headerTable->addRow();

        // Logo
        $cellLogo = $headerTable->addCell(7000, ['borderSize' => 0, 'borderColor' => 'FFFFFF']);
        if (file_exists(storage_path('app/public/delcom.png'))) {
            $cellLogo->addImage(storage_path('app/public/delcom.png'), [
                'width' => 110,
                'alignment' => Jc::LEFT,
                'wrappingStyle' => 'inline',
                'ratio' => true,
            ]);
        } else {
            $cellLogo->addText('(Logo manquant)', ['italic' => true, 'size' => 10]);
        }

        // Pagination
        $cellPage = $headerTable->addCell(2500, ['borderSize' => 0, 'borderColor' => 'FFFFFF']);
        $cellPage->addPreserveText('{PAGE}', ['size' => 12, 'name' => 'Calibri'], ['alignment' => Jc::RIGHT]);

        $section->addTextBreak(2);

        // ===== TITRE =====
        $section->addText(
            '4.3. Rappel des indicateurs de performance et des seuils',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(2);

        // ===== ZONE =====
        $zone = strtoupper((string) ($data['TYPE DE ZONE'] ?? ($data['TYPE_DE_ZONE'] ?? 'ZONE 1')));
        if (!in_array($zone, ['ZONE 1', 'ZONE 2', 'ZONE 3'])) {
            $zone = 'ZONE 1';
        }

        $section->addText(
            "Les indicateurs de performance et les seuils d’une localité de type $zone définis par la décision N°2020-207/ARCEP/PT/SE/DJPC/DCT/GU du 17 juillet 2020 de l’ARCEP BENIN sont récapitulés dans le tableau suivant (UL : Upload / DL : Download) :",
            ['size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::BOTH]
        );

        $section->addTextBreak(2);

        // ===== TABLEAU =====
        $table = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 30,
            'width' => 12000,
        ]);

        // Ligne d'en-tête
        $table->addRow(500);
        $headerStyle = ['bold' => true, 'name' => 'Arial'];
        $center = ['alignment' => Jc::CENTER];
        $cellCenter = ['valign' => 'center'];

        $table->addCell(800, $cellCenter)->addText('N°', $headerStyle, $center);
        $table->addCell(2500, $cellCenter)->addText('Services', $headerStyle, $center);
        $table->addCell(4500, $cellCenter)->addText('Indicateurs', $headerStyle, $center);
        $table->addCell(4500, $cellCenter)->addText('Définition', $headerStyle, $center);
        $table->addCell(3000, $cellCenter)->addText('Taux de couverture géographique', $headerStyle, $center);

        // ===== LISTES FIXES =====
        $definitions = [
            'Niveau du signal reçu en 2G',
            'Niveau du signal reçu en 3G',
            'Niveau du signal reçu en 4G',
            'Rapport du nombre d’appels établis et maintenus pendant 2 minutes sur le nombre total de tentatives d’appels',
            'Rapport du nombre de tentatives d’appels bloqués sur le nombre total de tentatives d’appels',
            'Rapport du nombre d’appels interrompus sur le nombre total d’appels établis',
            'Note moyenne d’appréciation de la qualité d’écoute',
            'Rapport du nombre de SMS envoyés et reçus avec succès en moins de 6 secondes sur le nombre total de SMS envoyés',
            'Rapport du nombre de pages web affichées sur le nombre total de tentatives',
            'Rapport de la somme des délais de connexions établies sur le nombre total de tentatives de connexion de données',
            'Rapport du nombre d’échecs de demandes d’affichage d’une page web sur le nombre total de tentatives',
            'Volume de données écoulé par unité de temps pour un nombre de sessions',
            'Volume de données écoulé par unité de temps pour un nombre de sessions en Downlink',
            'Volume de données écoulé par unité de temps pour un nombre de sessions en Uplink',
            'Rapport du nombre d’échecs de chargement ou de téléchargement d’un fichier FTP sur le nombre total de tentatives',
            'Rapport du nombre d’échecs de demandes d’affichage d’une page web sur le nombre total de tentatives',
            'Rapport du nombre de connexions coupées sur le nombre total de connexions établies',
            'Volume de données écoulé par unité de temps pour un nombre de sessions en Downlink',
            'Volume de données écoulé par unité de temps pour un nombre de sessions en Uplink',
        ];



        $tcgZones = [
            'ZONE 1' => [
                '> -87 dBm, Tcg ≥ 90%',
                '> -85 dBm, Tcg ≥ 90%',
                '> -90 dBm, Tcg ≥ 90%',
                '≥ 99%',
                '< 1%',
                '< 1%',
                '≥ 2,8',
                '99%',
                '≥ 96%',
                '< 10 s',
                '< 3%',
                '≥ 1 Mbps',
                '≥ 2 Mbps',
                '≥ 1 Mbps',
                '< 3%',
                '< 3%',
                '≤ 3%',
                '> 5 Mbps',
                '> 2 Mbps',
            ],
            'ZONE 2' => [
                '> -87 dBm, Tcg ≥ 90%',
                '> -85 dBm, Tcg ≥ 90%',
                '> -90 dBm, Tcg ≥ 90%',
                '≥ 99%',
                '< 1%',
                '< 1%',
                '≥ 2,8',
                '99%',
                '≥ 95%',
                '< 15 s',
                '< 3%',
                '≥ 384 kbps',
                '≥ 384 kbps',
                '≥ 144 kbps',
                '< 3%',
                '< 3%',
                '< 3%',
                '> 5 Mbps',
                '> 2 Mbps',
            ],
            'ZONE 3' => [
                '> -87 dBm, Tcg ≥ 90%',
                '> -85 dBm, Tcg ≥ 90%',
                '> -90 dBm, Tcg ≥ 90%',
                '≥ 95%',
                '< 5%',
                '< 5%',
                '≥ 2,8',
                '99%',
                '≥ 95%',
                '< 20 s',
                '< 5%',
                '≥ 384 kbps',
                '≥ 384 kbps',
                '≥ 100 kbps',
                '< 3%',
                '< 3%',
                '< 3%',
                '> 5 Mbps',
                '> 2 Mbps',
            ],
        ];


        $zone = strtoupper(trim($data['TYPE DE ZONE'] ?? 'ZONE 1'));



        $tcg = $tcgZones[$zone];




        // ===== STRUCTURE DES LIGNES =====
        $rowsFixed = [
            ['Couverture Radio 2G', ['RxLev']],
            ['Couverture Radio 3G', ['RSCP']],
            ['Couverture Radio 4G', ['RSRP']],
            [
                'Voix',
                ['Taux de communications réussies', 'Taux de blocage des appels', 'Taux de coupure des appels', 'MOS : Note requise']
            ],
            ['SMS', ['Taux de succès d’envoi et de réception des SMS dans un délai < 6 s']],
            [
                'Service Data 3G HTTP',
                ['Taux de connexion réussie à internet', 'Durée moyenne d’établissement d’une connexion internet', 'Taux d’échec de connexion à internet', 'Débit moyen de transmission de données sur internet']
            ],
            [
                'Service Data 3G FTP',
                ['Débit de téléchargement de données DL-3G', 'Débit de chargement de données UL-3G', 'Taux d’échec de connexion FTP']
            ],
            [
                'Service Data 4G',
                ['Taux d’échec de connexion à internet', 'Taux de coupure de connexion internet', 'Débit de téléchargement de données DL-4G', 'Débit de chargement de données UL-4G']
            ],
        ];

        // ===== REMPLISSAGE DU TABLEAU =====
        $numero = 1;
        $definitionIndex = 0;

        foreach ($rowsFixed as $block) {
            $service = $block[0];
            $indicateurs = $block[1];

            // Nombre de lignes pour ce service
            $numIndicateurs = count($indicateurs);

            foreach ($indicateurs as $i => $indicateur) {
                // Échapper les caractères spéciaux
                $indicateur = htmlspecialchars(strip_tags(str_replace('<', 'moins de', $indicateur)));

                $row = $table->addRow(500);

                // N° avec vMerge
                if ($i === 0) {
                    $row->addCell(500, ['vMerge' => 'restart'])
                        ->addText($numero, ['name' => 'Arial', 'size' => 10], ['alignment' => Jc::CENTER]);
                } else {
                    $row->addCell(500, ['vMerge' => 'continue']);
                }

                // Services avec vMerge
                if ($i === 0) {
                    $row->addCell(1500, ['vMerge' => 'restart'])
                        ->addText($service, ['name' => 'Arial', 'size' => 10]);
                } else {
                    $row->addCell(1500, ['vMerge' => 'continue']);
                }

                // Indicateurs (pas de fusion)
                $row->addCell(5500)->addText($indicateur, ['name' => 'Arial', 'size' => 10]);

                // Définition (avec vérification de l’index)
                if (isset($definitions[$definitionIndex])) {
                    $row->addCell(5500)->addText(
                        htmlspecialchars(strip_tags($definitions[$definitionIndex])),
                        ['name' => 'Arial', 'size' => 10]
                    );
                } else {
                    $row->addCell(5500)->addText('-', ['name' => 'Arial', 'size' => 10]);
                }

                // Taux de couverture géographique (même logique)
                if (isset($tcg[$definitionIndex])) {
                    $row->addCell(2500)->addText(
                        htmlspecialchars(strip_tags($tcg[$definitionIndex])),
                        ['name' => 'Arial', 'size' => 10]
                    );
                } else {
                    $row->addCell(2500)->addText('-', ['name' => 'Arial', 'size' => 10]);
                }


                $definitionIndex++;
            }

            $numero++;
        }

    }

    private function pageResultatsCouverture($phpWord, $imagePaths, $couvertureData)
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


        // Titre principal (Niveau 1) - Pas d'indentation
        $section->addText(
            'V. Présentation et analyse des résultats',
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 0, 'spaceAfter' => 200]
        );
        $section->addTextBreak(1);

        // Sous-titre (Niveau 2) - Indentation 360 twips (0.25 pouce)
        $section->addText(
            '5.1. Résultats des mesures de couverture',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 100, 'spaceAfter' => 100, 'indentation' => ['left' => 360]]
        );
        $section->addTextBreak(1);

        $index = 1;

        foreach ($couvertureData as $techno => $data) {
            // Sous-sous-titre (Niveau 3) - Indentation 720 twips (0.5 pouce)
            $section->addText(
                "5.1.$index. Niveau du champ $techno",
                ['bold' => true, 'size' => 12, 'name' => 'Arial'],
                ['alignment' => Jc::LEFT, 'spaceBefore' => 50, 'spaceAfter' => 50, 'indentation' => ['left' => 720]]
            );
            $section->addTextBreak(1);

            // Texte explicatif
            $section->addText(
                ' Carte de couverture avec légende du niveau de signal',
                ['name' => 'Arial', 'size' => 11, 'bold' => true],
                ['alignment' => Jc::BOTH]
            );
            $section->addTextBreak(1);


            $imageKey = match ($techno) {
                '2G' => 'niveau_champ_2g',
                '3G' => 'niveau_champ_3g',
                '4G' => 'niveau_champ_4g',
                '4G (800 MHz)' => 'niveau_champ_4g_800',
                default => null
            };

            if ($imageKey && !empty($imagePaths[$imageKey]) && file_exists($imagePaths[$imageKey])) {
                $section->addImage($imagePaths[$imageKey], [
                    'width' => 270,
                    'height' => 250,
                    'alignment' => Jc::CENTER,
                ]);
            }

            $section->addTextBreak(2);


            $section->addText(
                "Tableau du taux de couverture $techno",
                ['bold' => true, 'size' => 11, 'name' => 'Arial'],
                ['alignment' => Jc::LEFT]
            );
            $section->addTextBreak(1);

            // Tableau
            $table = $section->addTable([
                'borderSize' => 12,
                'borderColor' => '000000',
                'cellMargin' => 80,
            ]);

            // En-têtes du tableau
            $table->addRow();
            $table->addCell(2500)->addText('Niveau de signal', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2500)->addText("Taux de couverture $techno", ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2500)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2500)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

            // Ligne de données
            $table->addRow();
            $table->addCell(2500)->addText($data['Niveau de signal'], ['size' => 10], ['alignment' => Jc::CENTER]);

            $tauxTexte = is_numeric($data["Taux de couverture $techno"])
                ? round($data["Taux de couverture $techno"] * 100, 2) . ' %'
                : $data["Taux de couverture $techno"];
            $tauxColor = ($data['Conformité'] === 'Conforme') ? '008000' : (($data['Conformité'] === 'Non conforme') ? 'FF0000' : '000000');
            $table->addCell(2500)->addText($tauxTexte, ['size' => 10, 'color' => $tauxColor], ['alignment' => Jc::CENTER]);

            $table->addCell(2500)->addText($data['Seuil ARCEP'] ?: '----', ['size' => 10], ['alignment' => Jc::CENTER]);

            $conformiteColor = ($data['Conformité'] === 'Conforme') ? '008000' : (($data['Conformité'] === 'Non conforme') ? 'FF0000' : '000000');
            $table->addCell(2500)->addText($data['Conformité'] ?: '----', ['size' => 10, 'color' => $conformiteColor], ['alignment' => Jc::CENTER]);

            $section->addTextBreak(3);


            $section->addText(
                "Histogramme du niveau de signal $techno",
                ['bold' => true, 'size' => 11, 'name' => 'Arial', 'underline' => 'single'],
                ['alignment' => Jc::LEFT]
            );
            $section->addTextBreak(2);

            $graphiqueKey = match ($techno) {
                '2G' => 'graphique_2g',
                '3G' => 'graphique_3g',
                '4G' => 'graphique_4g',
                '4G (800 MHz)' => 'graphique_4g_800',
                default => null
            };

            if ($graphiqueKey && !empty($imagePaths[$graphiqueKey]) && file_exists($imagePaths[$graphiqueKey])) {
                $section->addImage($imagePaths[$graphiqueKey], [
                    'width' => 300,
                    'height' => 220,
                    'alignment' => Jc::CENTER,
                ]);
            }

            $section->addTextBreak(3);

            $index++;
        }

        // Pied de page
        $this->addFooter($section);
    }

    private function pageResultatsServicesVoixSms($phpWord, $voixData, $smsData, $imagePaths)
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

        // Titre principal (Niveau 2) - Indentation 360 twips
        $section->addText(
            '5.2. Résultats des mesures des services Voix et SMS',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 360]]
        );
        $section->addTextBreak(2);

        // Sous-titre (Niveau 3) - Indentation 720 twips
        $section->addText(
            '5.2.1 Service Voix',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 720]]
        );
        $section->addTextBreak(1);

        // Titre du tableau (Niveau 4) - Indentation 1080 twips
        $section->addText(
            'Tableau des résultats du service Voix',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1080]]
        );
        $section->addTextBreak(1);

        // 🔹 Création du tableau
        $table = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // En-têtes
        $table->addRow();
        $table->addCell(2500)->addText('Service Voix', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        foreach ($voixData as $index => $row) {
            // 🔹 Nettoyage des caractères problématiques
            $service = htmlspecialchars(strip_tags((string) $row['Service Voix']));
            $nombre = htmlspecialchars(strip_tags((string) $row['Nombre']));
            $taux = htmlspecialchars(strip_tags((string) $row['Taux/Valeur']));
            $seuil = htmlspecialchars(strip_tags((string) $row['Seuil ARCEP']));
            $conf = htmlspecialchars(strip_tags((string) $row['Conformité']));

            $table->addRow();
            $table->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);

            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };

            $table->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }
        $section->addTextBreak(2);
        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux de communications réussies (appels réussis)",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_voix_reussi']) && file_exists($imagePaths['histo_voix_reussi'])) {
            $section->addImage($imagePaths['histo_voix_reussi'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);
        // --- Histogramme du taux de blocage des appels ---
        $section->addText(
            "Histogramme du taux de blocage des appels ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );
        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_voix_blocage']) && file_exists($imagePaths['histo_voix_blocage'])) {
            $section->addImage($imagePaths['histo_voix_blocage'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);
        // --- Histogramme du taux de coupure des appels  ---
        $section->addText(
            "Histogramme du taux de coupure des appels  ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );
        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_voix_coupure']) && file_exists($imagePaths['histo_voix_coupure'])) {
            $section->addImage($imagePaths['histo_voix_coupure'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }
        $section->addTextBreak(2);
        // --- Histogramme du taux de coupure MOS  ---
        $section->addText(
            "Histogramme de la note moyenne de MOS  ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );
        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_voix_mos']) && file_exists($imagePaths['histo_voix_mos'])) {
            $section->addImage($imagePaths['histo_voix_mos'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(3);

        // Sous-titre (Niveau 3) - Indentation 720 twips
        $section->addText(
            '5.2.2 Service SMS',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 720]]
        );
        $section->addTextBreak(1);

        // Titre du tableau (Niveau 4) - Indentation 1080 twips
        $section->addText(
            'Tableau des résultats du service SMS',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1080]]
        );
        $section->addTextBreak(1);

        //   🔹 Tableau SMS
        $tableSms = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        //   En-têtes
        $tableSms->addRow();
        $tableSms->addCell(2500)->addText('Service SMS', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableSms->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableSms->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableSms->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableSms->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        foreach ($smsData as $row) {
            $service = htmlspecialchars(strip_tags((string) $row['Service SMS']));
            $nombre = htmlspecialchars(strip_tags((string) $row['Nombre']));
            $taux = htmlspecialchars(strip_tags((string) $row['Taux/Valeur']));
            $seuil = htmlspecialchars(strip_tags((string) $row['Seuil ARCEP']));
            $conf = htmlspecialchars(strip_tags((string) $row['Conformité']));

            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };

            $tableSms->addRow();
            $tableSms->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableSms->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableSms->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableSms->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableSms->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }

        // $section->addTextBreak(2);

        // // --- Ajout du titre pour l'histogramme ---
        // $section->addText(
        //     "Histogramme du taux de succès d’envoi et de réception des SMS dans un délai < 6 s  ",
        //     ['bold' => true, 'size' => 12],
        //     ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        // );
        // // --- Vérification et insertion de l'image uploadée ---
        // $section->addTextBreak(2);

        // if (!empty($imagePaths['histo_sms_succes']) && file_exists($imagePaths['histo_sms_succes'])) {


        //     $section->addImage(
        //         $imagePaths['histo_sms_succes'],
        //         [
        //             'width' => 200,
        //             'alignment' => Jc::CENTER,
        //             'wrappingStyle' => 'inline'
        //         ]
        //     );
        // } else {
        //     Log::warning('⚠️ Image histogramme SMS introuvable : ' . ($imagePaths['histo_sms_succes'] ?? 'non défini'));
        //     $section->addText(
        //         '(Histogramme SMS non disponible)',
        //         ['italic' => true, 'color' => '808080', 'size' => 10],
        //         ['alignment' => Jc::CENTER]
        //     );
        // }
        // Pied de page
        $this->addFooter($section);
    }
    /**
     * RESULTATS DATA
     */
    private function pageResultatsServiceData($phpWord, $data3G, $ftp3GData, $data4G, $ftp4GData, $imagePaths)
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

        // Titre principal (Niveau 2) - Indentation 360 twips
        $section->addText(
            '5.3. Résultats des mesures du service Data',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 360]]
        );
        $section->addTextBreak(2);

        // Sous-titre (Niveau 3) - Indentation 720 twips
        $section->addText(
            '5.3.1 Services Data 3G',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 720]]
        );
        $section->addTextBreak(1);

        // Sous-sous-titre (Niveau 4) - Indentation 1080 twips
        $section->addText(
            '5.3.1.1 HTTP WEB 3G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1080]]
        );
        $section->addTextBreak(1);

        // Titre du tableau (Niveau 5) - Indentation 1440 twips
        $section->addText(
            'Tableau des résultats de HTTP WEB 3G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]
        );
        $section->addTextBreak(1);

        // 🔹 Création du tableau
        $table = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // 🔸 En-têtes
        $table->addRow();
        $table->addCell(2500)->addText('HTTP WEB 3G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);


        foreach ($data3G as $row) {

            $serviceKey = null;
            foreach ($row as $key => $value) {
                if (stripos($key, '3G') !== false) {
                    $serviceKey = $key;
                    break;
                }
            }

            $service = htmlspecialchars(strip_tags((string) ($row[$serviceKey] ?? '-')));
            $nombre = htmlspecialchars(strip_tags((string) ($row['Nombre'] ?? '-')));
            $taux = htmlspecialchars(strip_tags((string) ($row['Taux/Valeur'] ?? '-')));
            $seuil = htmlspecialchars(strip_tags((string) ($row['Seuil ARCEP'] ?? '-')));

            // Gestion conformité (array ou string)
            $confRaw = $row['Conformité'] ?? '-';
            if (is_array($confRaw)) {
                $confRaw = implode(', ', $confRaw);
            }
            $conf = htmlspecialchars(strip_tags((string) $confRaw));

            // Couleur
            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };

            // Ajout de la ligne dans le tableau
            $table->addRow();
            $table->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }
        $section->addTextBreak(2);
        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux de connexions à internet réussies en 3G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_3g_reussi']) && file_exists($imagePaths['histo_3g_reussi'])) {
            $section->addImage($imagePaths['histo_3g_reussi'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);
        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux de connexions à internet échouées en 3G",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_3g_echec']) && file_exists($imagePaths['histo_3g_echec'])) {
            $section->addImage($imagePaths['histo_3g_echec'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        // Sous-sous-titre (Niveau 4) - Indentation 1080 twips
        $section->addText(
            '5.3.1.2 FTP 3G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1080]]
        );
        $section->addTextBreak(1);

        // --------------------------------------------------------------
        // 🔸 Tableau des résultats de FTP 3G
        // --------------------------------------------------------------
        // Titre du tableau (Niveau 5) - Indentation 1440 twips
        $section->addText(
            'Tableau des résultats de FTP 3G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]
        );
        $section->addTextBreak(1);

        // 🔹 Création du tableau
        $tableFtp3G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // 🔸 En-têtes du tableau FTP 3G
        $tableFtp3G->addRow();
        $tableFtp3G->addCell(2500)->addText('FTP 3G ', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);


        foreach ($ftp3GData as $row) {

            $serviceKey = null;
            foreach ($row as $key => $value) {
                if (stripos($key, 'ftp') !== false && stripos($key, '3g') !== false) {
                    $serviceKey = $key;
                    break;
                }
            }

            $service = htmlspecialchars(strip_tags((string) ($row[$serviceKey] ?? '-')));
            $nombre = htmlspecialchars(strip_tags((string) ($row['Nombre'] ?? '-')));
            $taux = htmlspecialchars(strip_tags((string) ($row['Taux/Valeur'] ?? '-')));
            $seuil = htmlspecialchars(strip_tags((string) ($row['Seuil ARCEP'] ?? '-')));


            $confRaw = $row['Conformité'] ?? '-';
            if (is_array($confRaw)) {
                $confRaw = implode(', ', $confRaw);
            }
            $conf = htmlspecialchars(strip_tags((string) $confRaw));

            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };


            $tableFtp3G->addRow();
            $tableFtp3G->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp3G->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp3G->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp3G->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp3G->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }


        $section->addTextBreak(2);

        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux d’échec de connexion FTP DL-3G",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_3g_ftp_dl']) && file_exists($imagePaths['histo_3g_ftp_dl'])) {
            $section->addImage($imagePaths['histo_3g_ftp_dl'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);

        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux d’échec de connexion FTP UL-3G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_3g_ftp_ul']) && file_exists($imagePaths['histo_3g_ftp_ul'])) {
            $section->addImage($imagePaths['histo_3g_ftp_ul'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);
        // Sous-titre (Niveau 3) - Indentation 720 twips
        $section->addText(
            '5.3.2 Services Data 4G',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 720]]
        );
        $section->addTextBreak(1);

        // Sous-sous-titre (Niveau 4) - Indentation 1080 twips
        $section->addText(
            '5.3.2.1 HTTP WEB 4G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1080]]
        );
        $section->addTextBreak(1);

        // Titre du tableau (Niveau 5) - Indentation 1440 twips
        $section->addText(
            'Tableau des résultats de HTTP WEB 4G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]
        );
        $section->addTextBreak(1);

        // 🔹 Création du tableau
        $tableHttpWeb4G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // 🔸 En-têtes du tableau
        $tableHttpWeb4G->addRow();
        $tableHttpWeb4G->addCell(2500)->addText('HTTP WEB 4G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        // 🔸 Boucle sur données HTTP WEB 4G lues depuis Excel
        foreach ($data4G as $row) {
            $service = htmlspecialchars(strip_tags((string) ($row['HTTP WEB 4G '] ?? '-')));
            $nombre = htmlspecialchars(strip_tags((string) ($row['Nombre'] ?? '-')));
            $taux = htmlspecialchars(strip_tags((string) ($row['Taux/Valeur'] ?? '-')));
            $seuil = htmlspecialchars(strip_tags((string) ($row['Seuil ARCEP'] ?? '-')));

            $confRaw = $row['Conformité'] ?? '-';
            if (is_array($confRaw)) {
                $confRaw = implode(', ', $confRaw);
            }
            $conf = htmlspecialchars(strip_tags((string) $confRaw));

            $tableHttpWeb4G->addRow();
            $tableHttpWeb4G->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableHttpWeb4G->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableHttpWeb4G->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableHttpWeb4G->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);

            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };
            $tableHttpWeb4G->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);
        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux de connexion à internet échouées en 4G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_4g_echec']) && file_exists($imagePaths['histo_4g_echec'])) {
            $section->addImage($imagePaths['histo_4g_echec'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }


        $section->addTextBreak(2);
        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux de connexion à internet réussies en 4G",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_4g_reussi']) && file_exists($imagePaths['histo_4g_reussi'])) {
            $section->addImage($imagePaths['histo_4g_reussi'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }
        $section->addTextBreak(2);
        // Sous-sous-titre (Niveau 4) - Indentation 1080 twips
        $section->addText(
            '5.3.2.2 FTP 4G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1080]]
        );
        $section->addTextBreak(1);

        // Titre du tableau (Niveau 5) - Indentation 1440 twips
        $section->addText(
            'Tableau des résultats de FTP 4G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]
        );
        $section->addTextBreak(1);

        // 🔹 Création du tableau
        $tableFtp4G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // 🔸 En-têtes du tableau
        $tableFtp4G->addRow();
        $tableFtp4G->addCell(2500)->addText('FTP 4G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        // 🔸 Boucle sur les vraies données FTP 4G lues depuis Excel
        foreach ($ftp4GData as $row) {
            $service = htmlspecialchars(strip_tags((string) ($row['FTP 4G'] ?? '-')));
            $nombre = htmlspecialchars(strip_tags((string) ($row['Nombre'] ?? '-')));
            $taux = htmlspecialchars(strip_tags((string) ($row['Taux/Valeur'] ?? '-')));
            $seuil = htmlspecialchars(strip_tags((string) ($row['Seuil ARCEP'] ?? '-')));

            $confRaw = $row['Conformité'] ?? '-';
            if (is_array($confRaw)) {
                $confRaw = implode(', ', $confRaw);
            }
            $conf = htmlspecialchars(strip_tags((string) $confRaw));

            $tableFtp4G->addRow();
            $tableFtp4G->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp4G->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp4G->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp4G->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);

            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };
            $tableFtp4G->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);

        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux d’échec de connexion FTP DL-4G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_4g_ftp_dl']) && file_exists($imagePaths['histo_4g_ftp_dl'])) {
            $section->addImage($imagePaths['histo_4g_ftp_dl'], [
                'width' => 200,

                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);

        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux d’échec de connexion FTP UL-4G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_4g_ftp_ul']) && file_exists($imagePaths['histo_4g_ftp_ul'])) {
            $section->addImage($imagePaths['histo_4g_ftp_ul'], [
                'width' => 200,

                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $this->addFooter($section);
    }

    /**
     * RECAPITULATIF KPI
     */
    private function pageRecapKpis($phpWord, $data, $kpiConformite, $kpivaleurs)
    {
        // Nouvelle section en paysage
        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'marginTop' => 800,
            'marginBottom' => 800,
            'marginLeft' => 800,
            'marginRight' => 800,
        ]);

        // ----- HEADER -----
        $header = $section->addHeader();
        $headerTable = $header->addTable([
            'width' => 9500,
            'unit' => TblWidth::TWIP,
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
        ]);
        $headerTable->addRow();

        $cellLogo = $headerTable->addCell(7000, ['borderSize' => 0, 'borderColor' => 'FFFFFF']);
        if (file_exists(storage_path('app/public/delcom.png'))) {
            $cellLogo->addImage(storage_path('app/public/delcom.png'), [
                'width' => 110,
                'alignment' => Jc::LEFT,
                'wrappingStyle' => 'inline',
                'ratio' => true,
            ]);
        } else {
            $cellLogo->addText('(Logo manquant)', ['italic' => true, 'size' => 10]);
        }

        $cellPage = $headerTable->addCell(2500, ['borderSize' => 0, 'borderColor' => 'FFFFFF']);
        $cellPage->addPreserveText('{PAGE}', ['size' => 12, 'name' => 'Calibri'], ['alignment' => Jc::RIGHT]);

        $section->addTextBreak(2);

        // ----- TITRE -----
        $section->addText(
            '5.4 Récapitulatif des KPIs par rapport aux seuils définis',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(2);

        // ----- TABLEAU -----
        $table = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // En-tête
        $table->addRow(500);
        $headerStyle = ['bold' => true, 'name' => 'Arial'];
        $center = ['alignment' => Jc::CENTER];
        $cellCenter = ['valign' => 'center'];

        $table->addCell(500, $cellCenter)->addText('N°', $headerStyle, $center);
        $table->addCell(2000, $cellCenter)->addText('Services', $headerStyle, $center);
        $table->addCell(3500, $cellCenter)->addText('Indicateurs', $headerStyle, $center);
        $table->addCell(3000, $cellCenter)->addText('Taux de couverture', $headerStyle, $center);
        $table->addCell(2500, $cellCenter)->addText('Valeur mesurée', $headerStyle, $center);
        $table->addCell(2500, $cellCenter)->addText('Conformité', $headerStyle, $center);

        // TCG selon la zone
        $tcgZones = [
            'ZONE 1' => ['> -87 dBm, Tcg ≥ 90%', '> -85 dBm, Tcg ≥ 90%', '> -90 dBm, Tcg ≥ 90%', '≥ 99%', '< 1%', '< 1%', '≥ 2,8', '99%', '≥ 96%', '< 10 s', '< 3%', '≥ 1 Mbps', '≥ 2 Mbps', '≥ 1 Mbps', '< 3%', '< 3%', '≤ 3%', '> 5 Mbps', '> 2 Mbps'],
            'ZONE 2' => ['> -87 dBm, Tcg ≥ 90%', '> -85 dBm, Tcg ≥ 90%', '> -90 dBm, Tcg ≥ 90%', '≥ 99%', '< 1%', '< 1%', '≥ 2,8', '99%', '≥ 95%', '< 15 s', '< 3%', '≥ 384 kbps', '≥ 384 kbps', '≥ 144 kbps', '< 3%', '< 3%', '< 3%', '> 5 Mbps', '> 2 Mbps'],
            'ZONE 3' => ['> -87 dBm, Tcg ≥ 90%', '> -85 dBm, Tcg ≥ 90%', '> -90 dBm, Tcg ≥ 90%', '≥ 95%', '< 5%', '< 5%', '≥ 2,8', '99%', '≥ 95%', '< 20 s', '< 5%', '≥ 384 kbps', '≥ 384 kbps', '≥ 100 kbps', '< 3%', '< 3%', '< 3%', '> 5 Mbps', '> 2 Mbps'],
        ];

        $zone = strtoupper(trim($data['TYPE DE ZONE'] ?? 'ZONE 1'));
        if (!isset($tcgZones[$zone]))
            $zone = 'ZONE 1';
        $tcg = $tcgZones[$zone];

        // Données à remplir
        $rowsFixed = [
            ['Couverture Radio 2G', ['RxLev']],
            ['Couverture Radio 3G', ['RSCP']],
            ['Couverture Radio 4G', ['RSRP']],
            ['Voix', ['Taux de communications réussies', 'Taux de blocage des appels', 'Taux de coupure des appels', 'MOS : Note requise']],
            ['SMS', ['Taux de succès d’envoi et de réception des SMS dans un délai < 6 s']],
            ['Service Data 3G HTTP', ['Taux de connexion réussie à internet', 'Durée moyenne d’établissement d’une connexion internet', 'Taux d’échec de connexion à internet', 'Débit moyen de transmission de données sur internet']],
            ['Service Data 3G FTP', ['Débit de téléchargement de données DL-3G', 'Débit de chargement de données UL-3G', 'Taux d’échec de connexion FTP']],
            ['Service Data 4G', ['Taux d’échec de connexion à internet', 'Taux de coupure de connexion internet', 'Débit de téléchargement de données DL-4G', 'Débit de chargement de données UL-4G']],
        ];

        $numero = 1;
        $tcgIndex = 0;
        $kpiIndex = 0; // compteur pour valeurs et conformité

        foreach ($rowsFixed as $block) {
            $service = $block[0];
            $indicateurs = $block[1];

            foreach ($indicateurs as $i => $indicateur) {
                $indicateur = htmlspecialchars(strip_tags(str_replace('<', 'moins de', $indicateur)));
                $row = $table->addRow(500);

                // N° avec fusion verticale
                if ($i === 0) {
                    $row->addCell(800, ['vMerge' => 'restart'])->addText($numero, ['name' => 'Arial', 'size' => 10], $center);
                } else {
                    $row->addCell(800, ['vMerge' => 'continue']);
                }

                // Service avec fusion verticale
                if ($i === 0) {
                    $row->addCell(5000, ['vMerge' => 'restart'])->addText($service, ['name' => 'Arial', 'size' => 10]);
                } else {
                    $row->addCell(5000, ['vMerge' => 'continue']);
                }

                // Indicateur
                $row->addCell(7000)->addText($indicateur, ['name' => 'Arial', 'size' => 10]);

                // Taux de couverture
                $tcgValue = $tcg[$tcgIndex] ?? '-';
                $row->addCell(3000)->addText(htmlspecialchars(strip_tags($tcgValue)), ['name' => 'Arial', 'size' => 10]);
                $tcgIndex++;

                // Valeur mesurée
                $valeurMesuree = $kpivaleurs[$kpiIndex] ?? '-';
                $couleurValeur = '000000'; // noir par défaut

                // Si c'est un pourcentage, changer la couleur du texte
                if (str_ends_with($valeurMesuree, '%')) {
                    $numeric = floatval(str_replace(['%', ' '], '', $valeurMesuree));
                    $couleurValeur = $numeric >= 90 ? '92D050' : 'FF0000'; // vert ou rouge pour le texte
                }

                $cellValeur = $row->addCell(2500, ['valign' => 'center']); // pas de bgColor
                $cellValeur->addText($valeurMesuree, ['name' => 'Arial', 'size' => 10, 'color' => $couleurValeur], $center);


                // Conformité (couleur texte uniquement)
                $conformite = $kpiConformite[$kpiIndex] ?? '-';
                $couleurConf = match (strtolower($conformite)) {
                    'conforme' => '92D050',
                    'non conforme' => 'FF0000',
                    default => '000000', // noir par défaut
                };
                $cellConformite = $row->addCell(2500, ['valign' => 'center']);
                $cellConformite->addText($conformite, ['name' => 'Arial', 'size' => 10, 'color' => $couleurConf], $center);

                $kpiIndex++;
            }

            $numero++;
        }

        $section->addTextBreak(2);

        $this->addFooter($section);
    }


    /**
     * Recommendations
     */
    private function pageRecommandations($phpWord, $recommandationsData)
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
        $this->addFooter($section);
    }

    /**
     * Page conclusion
     */
    private function pageConclusion($phpWord, $conclusionData = null)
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
            'VII. Conclusion',
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(2);

        // Contenu de la conclusion
        $texteConclusion = $conclusionData['texte'];

        // Ajout du texte
        $section->addText(
            $texteConclusion,
            ['name' => 'Arial', 'size' => 12],
            ['alignment' => Jc::BOTH, 'spaceAfter' => 200]
        );

        $section->addTextBreak(2);
        // Pied de page
        $this->addFooter($section);
    }

    /**
     * Pied de page
     */
    private function addFooter($section)
    {
        $footer = $section->addFooter();

        // 🔹 Ligne de séparation (bordure au-dessus)
        $footer->addText(
            '',
            [],
            [
                'borderTopSize' => 6,     // épaisseur du trait (en 1/8 pt → 6 = 0.75pt)
                'borderTopColor' => '1F2C56', // couleur du trait (ici bleu foncé)
                'spaceBefore' => 100,
                'spaceAfter' => 100,
            ]
        );

        // 🔹 Ligne 1 : adresse
        $footer->addText(
            'Ouèdo, Cité Béthel, Villa 24K – Abomey-Calavi / Tél. : (00229) 01 94 69 45 55',
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => Jc::CENTER]
        );

        // 🔹 Ligne 2 : site web + email
        $footer->addText(
            'https://delcomgroup-tech.com / E-mail : infos@delcomgroup-tech.com',
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => Jc::CENTER]
        );

        // 🔹 Ligne 3 : agrément
        $footer->addText(
            'AGREMENT N°2022-254/ARCEP/PT/SE/DJPC/DAR/DCT/GU',
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => Jc::CENTER]
        );
    }


}
