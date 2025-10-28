<?php

namespace App\Services;

use Exception;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Calculation\Calculation;

class ExcelDataService
{
    private $spreadsheet;
    private $sheet;

    /**
     * Charge le fichier Excel et extrait TOUTES les données
     */
    public function loadAndExtractData(string $filePath): array
    {
        $this->spreadsheet = IOFactory::load($filePath);
        $this->sheet = $this->spreadsheet->getActiveSheet();

        return [
            'general' => $this->extractGeneralData(),
            'couverture' => $this->extractCouvertureData(),
            'voix' => $this->extractVoixData(),
            'sms' => $this->extractSmsData(),
            'data3G' => $this->extractData3G(),
            'ftp3G' => $this->extractFtp3G(),
            'data4G' => $this->extractData4G(),
            'ftp4G' => $this->extractFtp4G(),
            'kpiConformite' => $this->extractKpiConformite(),
            'kpivaleurs' => $this->extractKpiValeurs(),
            'recommandations' => $this->extractRecommandations(),
            'conclusion' => $this->extractConclusion(),
        ];
    }

    /**
     * Extrait les données générales (CLIENT, ARRONDISSEMENT, etc.)
     */

    private function extractGeneralData(): array
    {

        $data = [];
        $errors = [];


        $data['CLIENT'] = trim((string) $this->sheet->getCell('B1')->getValue());
        $data['ARRONDISSEMENT'] = trim((string) $this->sheet->getCell('B2')->getValue());
        $data['COMMUNE'] = trim((string) $this->sheet->getCell('B3')->getValue());
        $data['DEPARTEMENT'] = trim((string) $this->sheet->getCell('B4')->getValue());
        $data['PAYS'] = trim((string) $this->sheet->getCell('B5')->getValue());
        $data['TYPE DE ZONE'] = trim((string) $this->sheet->getCell('B6')->getValue());
        $data['DATE DEBUT'] = trim((string) $this->sheet->getCell('B7')->getValue());
        $data['DATE FIN'] = trim((string) $this->sheet->getCell('B8')->getValue());
        $data['HEURE DEBUT MATINEE'] = trim((string) $this->sheet->getCell('B9')->getValue());
        $data['HEURE FIN MATINEE'] = trim((string) $this->sheet->getCell('B10')->getValue());
        $data['HEURE DEBUT SOIREE'] = trim((string) $this->sheet->getCell('B11')->getValue());
        $data['HEURE FIN SOIREE'] = trim((string) $this->sheet->getCell('B12')->getValue());
        $data['OBJET DE LA CAMPAGNE'] = trim((string) $this->sheet->getCell('B13')->getValue());
        $data['OPERATEUR CONCERNE'] = trim((string) $this->sheet->getCell('B14')->getValue());
        $data['DATE DES MESURES'] = trim((string) $this->sheet->getCell('B15')->getValue());
        $data['TRANCHE HORAIRE DES MESURES'] = trim((string) $this->sheet->getCell('B16')->getValue());

        // ===============================
        //  Validation des champs obligatoires
// ===============================
        $requiredFields = [
            'CLIENT',
            'ARRONDISSEMENT',
            'COMMUNE',
            'DEPARTEMENT',
            'PAYS',
            'TYPE DE ZONE',
            'DATE DEBUT',
            'DATE FIN',
            'HEURE DEBUT MATINEE',
            'HEURE FIN MATINEE',
            'HEURE DEBUT SOIREE',
            'HEURE FIN SOIREE',
            'OBJET DE LA CAMPAGNE',
            'OPERATEUR CONCERNE',
            'DATE DES MESURES',
            'TRANCHE HORAIRE DES MESURES'
        ];

        foreach ($requiredFields as $field) {
            $rowFound = null;


            for ($r = 4; $r <= 19; $r++) {
                $cellKey = trim(strtoupper((string) $this->sheet->getCell('A' . $r)->getValue()));
                if ($cellKey === strtoupper($field)) {
                    $rowFound = $r;
                    break;
                }
            }

            if (!$rowFound) {
                $errors[] = "Le champ obligatoire '{$field}' est manquant dans la colonne A.";
                continue;
            }

            // Récupération de la valeur en colonne B
            $value = trim((string) $this->sheet->getCell('B' . $rowFound)->getValue());
            $data[$field] = $value;
            if ($value === '') {
                $errors[] = "La valeur du champ '{$field}' (cellule B{$rowFound}) est vide.";
            }
        }

        // Conversion des dates Excel numériques
        foreach (['DATE DEBUT', 'DATE FIN', 'DATE DES MESURES'] as $dateKey) {
            $value = $data[$dateKey] ?? null;
            if ($value && is_numeric($value)) {
                try {
                    $data[$dateKey] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('d/m/Y');
                } catch (Exception $e) {
                    $errors[] = "La date du champ {$dateKey} est invalide ou non convertible.";
                }
            }
        }

        // ===============================
        // 📍 Extraction des points statiques
        // ===============================
        $pointsStatiques = [];
        $highestRow = $this->sheet->getHighestRow();

        for ($r = 26; $r <= $highestRow; $r++) {
            $name = trim((string) $this->sheet->getCell('A' . $r)->getValue());
            $coords = trim((string) $this->sheet->getCell('B' . $r)->getValue());

            // Stop si on atteint une ligne vide
            if ($name === '' && $coords === '') {
                break;
            }

            // Données incomplètes
            if ($name === '' || $coords === '') {
                $errors[] = "Ligne {$r} : Données incomplètes dans les points statiques (A={$name}, B={$coords}).";
                continue;
            }

            // Vérifie le format "Latitude, Longitude"
            if (!preg_match('/^-?\d{1,2}\.\d+,\s*-?\d{1,3}\.\d+$/', $coords)) {
                $errors[] = "Ligne {$r} : Coordonnées '{$coords}' ont un format invalide (attendu : Latitude, Longitude).";
            }

            $pointsStatiques[] = [$name, $coords];
        }

        if (!empty($pointsStatiques)) {
            $data['POINTS_STATIQUES'] = $pointsStatiques;
        }


        return [
            'data' => $data,
            'errors' => $errors,
        ];
    }

    /**
     * Extrait les données de couverture (2G, 3G, 4G, 4G 800MHz)
     */
    private function extractCouvertureData(): array
    {
        $couvertureData = [];
        $errors = [];
        $startRow = 40;
        $endRow = 43;

        // Vérifier que la première ligne contient bien quelque chose
        $firstTechno = trim((string) $this->sheet->getCell("A$startRow")->getValue());
        $firstTaux = $this->sheet->getCell("B$startRow")->getCalculatedValue();
        if ($firstTechno === '' || $firstTaux === '') {
            $errors[] = "Erreur : les données de couverture ne commencent pas correctement à la ligne 32.";
        }

        for ($r = $startRow; $r <= $endRow; $r++) {
            $techno = trim((string) $this->sheet->getCell("A$r")->getValue());
            $taux = $this->sheet->getCell("B$r")->getCalculatedValue();

            // Si la ligne est vide, on arrête
            if ($techno === '' && $taux === '') {
                break;
            }

            // Conversion du taux en pourcentage
            if (is_numeric($taux)) {
                $taux = number_format($taux * 100, 2) . ' %';
            }

            $couvertureData[$techno] = [
                "Taux de couverture" => $taux,
            ];
        }

        return ['data' => $couvertureData, 'errors' => $errors];
    }

    /**
     * Extrait les données du service Voix
     */
    private function extractVoixData(): array
    {
        $voixData = [];
        $errors = [];

        $headerRow = 49;
        $startRow = $headerRow + 1;
        $highestRow = $this->sheet->getHighestRow();

        // Vérification des en-têtes dans le fichier
        $serviceHeader = strtolower(trim((string) $this->sheet->getCell("A{$headerRow}")->getValue()));
        $nombreHeader = strtolower(trim((string) $this->sheet->getCell("B{$headerRow}")->getValue()));
        $tauxHeader = strtolower(trim((string) $this->sheet->getCell("C{$headerRow}")->getValue())); // nouvelle colonne taux

        if (
            !str_contains($serviceHeader, 'service voix') ||
            !str_contains($nombreHeader, 'nombre') ||
            !str_contains($tauxHeader, 'taux')
        ) {
            $errors[] = "Les en-têtes attendues ('Service Voix', 'Nombre(s)', 'Taux') ne sont pas présentes à la ligne 49.";
            return ['data' => [], 'errors' => $errors];
        }

        // Lecture des données
        for ($r = $startRow; $r <= $highestRow; $r++) {
            $service = trim((string) $this->sheet->getCell("A$r")->getValue());
            $nombre = trim((string) $this->sheet->getCell("B$r")->getValue());
            $taux = trim((string) $this->sheet->getCell("C$r")->getValue()); // on récupère la colonne taux

            // Fin lorsque la ligne est totalement vide
            if ($service === '' && $nombre === '' && $taux === '') {
                break;
            }

            // Ajout dans le tableau, taux uniquement pour MOS
            $voixData[] = [
                'Service Voix' => $service,
                'Nombre' => $nombre !== '' ? $nombre : '-',
                'Taux' => $service === 'MOS : Note requise' ? $taux : '-',
            ];
        }

        return [
            'data' => $voixData,
            'errors' => $errors,
        ];
    }

    /**
     * Extrait les données du service SMS
     */
    private function extractSmsData(): array
    {
        $smsData = [];
        $errors = [];

        $headerRow = 58;          // Ligne des en-têtes
        $startRow = $headerRow + 1;
        $highestRow = $this->sheet->getHighestRow();

        // Vérification de l'en-tête
        $serviceHeader = strtolower(trim((string) $this->sheet->getCell("A{$headerRow}")->getValue()));
        $nombreHeader = strtolower(trim((string) $this->sheet->getCell("B{$headerRow}")->getValue()));

        if (
            !str_contains($serviceHeader, 'service sms') ||
            !str_contains($nombreHeader, 'nombre')
        ) {
            $errors[] = "Les en-têtes attendues ('Service SMS', 'Nombre') ne sont pas présentes à la ligne 58.";
            return ['data' => [], 'errors' => $errors];
        }

        // Lecture des données SMS
        for ($r = $startRow; $r <= $highestRow; $r++) {
            $service = trim((string) $this->sheet->getCell("A$r")->getValue());
            $nombre = trim((string) $this->sheet->getCell("B$r")->getValue());

            // Ligne d’arrêt
            if ($service === '' && $nombre === '') {
                break;
            }

            if ($service === '') {
                $errors[] = "Service SMS manquant à la ligne $r.";
                continue;
            }

            if (!is_numeric($nombre) && $nombre !== '') {
                $errors[] = "Nombre invalide pour '$service' ligne $r : '$nombre'.";
            }

            $smsData[] = [
                "Tentatives d'envoi de SMS" => $service,
                'Nombre' => $nombre !== '' ? (int) $nombre : '-',
            ];
        }

        return ['data' => $smsData, 'errors' => $errors];
    }
    /**
     * Extrait les données Data 3G
     */
    private function extractData3G(): array
    {
        $data3G = [];
        $errors = [];

        $headerRow = 65;
        $startRow = $headerRow + 1;
        $highestRow = $this->sheet->getHighestRow();

        $nombreHeader = strtolower(trim((string) $this->sheet->getCell("B{$headerRow}")->getValue()));

        if (!str_contains($nombreHeader, 'nombre')) {
            $errors[] = "L'en-tête attendue pour la colonne B n'est pas présente à la ligne $headerRow.";
            return ['data' => [], 'errors' => $errors];
        }

        for ($r = $startRow; $r <= $highestRow; $r++) {
            $techno = trim((string) $this->sheet->getCell("A$r")->getValue());
            $nombre = trim((string) $this->sheet->getCell("B$r")->getValue());

            if ($techno === '' && $nombre === '') {
                break;
            }

            $row = [
                'HTTP WEB 3G' => $techno,
                'Nombre' => $nombre !== '' ? $nombre : '-',
                'Taux/Valeur' => '-', // Valeur par défaut
            ];


            if (
                $techno === 'Durée moyenne d’établissement d’une connexion internet (s)' ||
                $techno === 'Débit moyen de transmission de données (Mbps)'
            ) {
                $taux = trim((string) $this->sheet->getCell("C$r")->getFormattedValue());
                $row['Nombre'] = '-';
                $row['Taux/Valeur'] = $taux !== '' ? $taux : '-';
            }

            $data3G[] = $row;
        }

        return ['data' => $data3G, 'errors' => $errors];
    }


    /**
     * Extrait les données FTP 3G
     */
    private function extractFtp3G(): array
    {
        $dataFtp3G = [];
        $errors = [];

        $headerRow = 76;
        $startRow = $headerRow + 1;
        $highestRow = $this->sheet->getHighestRow();

        $nombreHeader = strtolower(trim((string) $this->sheet->getCell("B{$headerRow}")->getValue()));
        $tauxHeader = strtolower(trim((string) $this->sheet->getCell("C{$headerRow}")->getValue()));

        if (!str_contains($nombreHeader, 'nombre')) {
            $errors[] = "L'en-tête attendue pour la colonne B n'est pas présente à la ligne $headerRow.";
            return ['data' => [], 'errors' => $errors];
        }

        if (!str_contains($tauxHeader, 'taux')) {
            $errors[] = "L'en-tête attendue pour la colonne C (Taux) n'est pas présente à la ligne $headerRow.";
            return ['data' => [], 'errors' => $errors];
        }

        for ($r = $startRow; $r <= $highestRow; $r++) {
            $ftp = trim((string) $this->sheet->getCell("A$r")->getValue());
            $nombre = trim((string) $this->sheet->getCell("B$r")->getValue());
            $taux = trim((string) $this->sheet->getCell("C$r")->getFormattedValue());

            if ($ftp === '' && $nombre === '' && $taux === '') {
                break;
            }

            $dataFtp3G[] = [
                'FTP 3G' => $ftp,
                'Nombre' => $nombre !== '' ? $nombre : '-',
                'Taux' => $taux !== '' ? $taux : '-',
            ];
        }

        return ['data' => $dataFtp3G, 'errors' => $errors];
    }


    /**
     * Extrait les données Data 4G
     */
    private function extractData4G(): array
    {
        $data4G = [];
        $errors = [];

        $headerRow = 88;
        $startRow = $headerRow + 1;
        $highestRow = $this->sheet->getHighestRow();
        $highestColumn = $this->sheet->getHighestColumn();

        // Récupération dynamique des en-têtes sur la ligne 88
        $headers = [];
        for ($col = 'A'; $col <= $highestColumn; $col++) {
            $value = trim((string) $this->sheet->getCell("$col$headerRow")->getValue());
            if ($value !== '') {
                $headers[$col] = $value; // ex: A => 'HTTP WEB 4G'
            }
        }

        for ($r = $startRow; $r <= $highestRow; $r++) {
            $rowData = [];
            $emptyRow = true;

            foreach ($headers as $col => $header) {
                $cellValue = trim((string) $this->sheet->getCell("$col$r")->getFormattedValue());

                if ($cellValue !== '' && $cellValue !== ' ') {
                    $emptyRow = false;
                }

                $rowData[$header] = $cellValue !== '' && $cellValue !== ' ' ? $cellValue : '-';
            }

          
            if ($emptyRow) {
                break;
            }

            $data4G[] = $rowData;
        }

        return ['data' => $data4G, 'errors' => $errors];
    }


    /**
     * Extrait les données FTP 4G
     */
    private function extractFtp4G(): array
    {
        $ftp4GData = [];
        $startRowFtp = 151;
        $highestRow = $this->sheet->getHighestRow();

        for ($r = $startRowFtp + 1; $r <= $highestRow; $r++) {
            $service = trim((string) $this->sheet->getCell("A$r")->getCalculatedValue());
            if ($service === '')
                break;

            $ftp4GData[] = [
                'FTP 4G' => $service,
                'Nombre' => $this->sheet->getCell("B$r")->getCalculatedValue(),
                'Taux/Valeur' => $this->sheet->getCell("C$r")->getFormattedValue(),
                'Seuil ARCEP' => $this->sheet->getCell("D$r")->getCalculatedValue(),
                'Conformité' => $this->sheet->getCell("E$r")->getCalculatedValue(),
            ];
        }
        return $ftp4GData;
    }

    /**
     * Extrait les KPI de conformité
     */
    private function extractKpiConformite(): array
    {
        $kpiConformite = [];
        $startRow = 164;
        $highestRow = $this->sheet->getHighestRow();

        for ($r = $startRow + 1; $r <= $highestRow; $r++) {
            $cellValue = trim((string) $this->sheet->getCell("F$r")->getFormattedValue());
            if ($cellValue === '')
                break;
            $kpiConformite[] = $cellValue;
        }
        return $kpiConformite;
    }

    /**
     * Extrait les valeurs KPI
     */
    private function extractKpiValeurs(): array
    {
        $kpivaleurs = [];
        $startRow = 164;
        $highestRow = $this->sheet->getHighestRow();
        $calculation = Calculation::getInstance($this->sheet->getParent());

        for ($r = $startRow + 1; $r <= $highestRow; $r++) {
            $cell = $this->sheet->getCell("D$r");
            $rawValue = $cell->getValue();

            if (trim((string) $rawValue) === '')
                break;

            if ($cell->isFormula()) {
                $rawValue = $calculation->calculateCellValue($cell);
            }

            $style = $this->sheet->getStyle("D$r");
            $formatCode = $style->getNumberFormat()->getFormatCode();
            if (is_numeric($rawValue) && str_contains($formatCode, '%')) {
                $valeur = number_format($rawValue * 100, 2, '.', '') . ' %';
            } else {
                $valeur = $cell->getFormattedValue();
            }

            $kpivaleurs[] = $valeur;
        }
        return $kpivaleurs;
    }

    /**
     * Extrait les recommandations
     */
    private function extractRecommandations(): array
    {
        $recommandationsData = [];
        $startRow = 194;
        $highestRow = $this->sheet->getHighestRow();

        $headerA = trim((string) $this->sheet->getCell("A$startRow")->getValue());
        $headerB = trim((string) $this->sheet->getCell("B$startRow")->getValue());
        $headerC = trim((string) $this->sheet->getCell("C$startRow")->getValue());
        $headerD = trim((string) $this->sheet->getCell("D$startRow")->getValue());

        if (
            strcasecmp($headerA, 'Services') === 0 &&
            strcasecmp($headerB, 'Nombre de KPIs ARCEP') === 0 &&
            strcasecmp($headerC, 'Nombre de KPIs conformes') === 0 &&
            strcasecmp($headerD, 'Recommandations') === 0
        ) {
            for ($r = $startRow + 1; $r <= $highestRow; $r++) {
                $service = trim((string) $this->sheet->getCell("A$r")->getValue());
                $nbKpisArcep = trim((string) $this->sheet->getCell("B$r")->getValue());

                $cellConformes = $this->sheet->getCell("C$r");
                if ($cellConformes->isFormula()) {
                    $nbKpisConformes = $cellConformes->getOldCalculatedValue();
                } else {
                    $nbKpisConformes = trim((string) $cellConformes->getValue());
                }

                $recommandations = trim((string) $this->sheet->getCell("D$r")->getValue());

                if ($service === '')
                    break;

                $recommandationsData[] = [
                    'service' => $service,
                    'kpis_arcep' => $nbKpisArcep,
                    'kpis_conformes' => $nbKpisConformes,
                    'recommandations' => $recommandations,
                ];
            }
        }
        return $recommandationsData;
    }

    /**
     * Extrait la conclusion
     */
    private function extractConclusion(): array
    {
        $conclusionText = '';
        if ($this->sheet->getCell('B212')) {
            $conclusionText = trim((string) $this->sheet->getCell('B212')->getCalculatedValue());
        }

        return [
            'texte' => $conclusionText
        ];
    }
}
