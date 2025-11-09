<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use Illuminate\Support\Facades\Log;

class PageKpisService
{
    protected $couvertureService;
    protected $voixSmsService;
    protected $wordHelper;

    public function __construct(
        PageCouvertureService $couvertureService,
        PageVoixSmsService $voixSmsService,
        WordHelperService $wordHelper
    ) {
        $this->couvertureService = $couvertureService;
        $this->voixSmsService = $voixSmsService;
        $this->wordHelper = $wordHelper;
    }

    /**
     * Récupère les valeurs mesurées depuis les différents services
     */
    private function getMesures($couvertureData, $voixData, $smsData, $data3G, $ftp3GData, $data4G, $ftp4GData, $data)
    {
        $mesures = [];

        // ========== COUVERTURE ==========
        if ($this->couvertureService && $couvertureData) {
            $tauxCouverture = $this->couvertureService->getTauxCouverture($couvertureData);

            $mesures['Couverture Radio 2G'] = [
                'RxLev' => $tauxCouverture['taux2G'] ?? 0
            ];
            $mesures['Couverture Radio 3G'] = [
                'RSCP' => $tauxCouverture['taux3G'] ?? 0
            ];
            $mesures['Couverture Radio 4G'] = [
                'RSRP' => $tauxCouverture['taux4G'] ?? 0
            ];
        }

        // ========== VOIX ==========
        if ($this->voixSmsService && $voixData && $data) {
            $donneesVoix = $this->voixSmsService->getDonneesVoix($voixData, $data);

            $mesures['Voix'] = [
                'Taux de communications réussies' => $donneesVoix['Taux de communications réussies'],
                'Taux de blocage des appels' => $donneesVoix['Taux de blocage des appels'],
                'Taux de coupure des appels' => $donneesVoix['Taux de coupure des appels'],
                'MOS : Note requise' => $donneesVoix['MOS : Note requise'],
            ];
        }

        // ========== SMS ==========
        if ($this->voixSmsService && $smsData && $data) {
            $donneesSms = $this->voixSmsService->getDonneesSms($smsData, $data);

            $mesures['SMS'] = [
                'Taux de succès d\'envoi et de réception des SMS dans un délai < 6 s' =>
                $donneesSms['Taux de succès d\'envoi et de réception des SMS dans un délai < 6 s'] ?? '-',
            ];
        }

        // ========== SERVICE DATA 3G HTTP ==========
        if ($data3G && isset($data3G['data'])) {
            $extracted3gData = collect($data3G['data']);

            $tentativeConnexion = $extracted3gData->firstWhere('HTTP WEB 3G', 'Tentatives de connexions HTTP')['Nombre'] ?? 0;
            $connexionEchu = $extracted3gData->firstWhere('HTTP WEB 3G', 'Connexions à internet échouées')['Nombre'] ?? 0;
            $connexionReussie = $extracted3gData->firstWhere('HTTP WEB 3G', 'Connexions à internet réussies')['Nombre'] ?? 0;

            $generatePercent = function ($value, $total) {
                if ($total == 0) return '-';
                return number_format(($value / $total) * 100, 2, ',', '') . ' %';
            };

            $mesures['Service Data 3G HTTP'] = [
                'Taux de connexion réussie à internet' => $generatePercent($connexionReussie, $tentativeConnexion),
                'Durée moyenne d\'établissement d\'une connexion internet' =>
                $extracted3gData->firstWhere('HTTP WEB 3G', "Durée moyenne d'établissement d'une connexion internet (s)")['Taux/Valeur'] ?? '-',
                'Taux d\'échec de connexion à internet' => $generatePercent($connexionEchu, $tentativeConnexion),
                'Débit moyen de transmission de données sur internet' =>
                $extracted3gData->firstWhere('HTTP WEB 3G', "Débit moyen de transmission de données (Mbps)")['Taux/Valeur'] ?? '-',
            ];
        }

        // ========== SERVICE DATA 3G FTP ==========
        if ($ftp3GData && isset($ftp3GData['data'])) {
            $extractedftp3gData = collect($ftp3GData['data']);

            $nbrTentativeTelDl3g = $extractedftp3gData->firstWhere('FTP 3G', 'Tentatives de téléchargement (DL-3G)')['Nombre'] ?? 0;
            $nbrftpDl3gEchu = $extractedftp3gData->firstWhere('FTP 3G', 'Connexions FTP DL-3G échouées')['Nombre'] ?? 0;
            $nbrTentativeCharUl3g = $extractedftp3gData->firstWhere('FTP 3G', 'Tentatives de chargement (UL-3G)')['Nombre'] ?? 0;
            $nbrftpUl3gEchu = $extractedftp3gData->firstWhere('FTP 3G', 'Connexions FTP UL-3G échouées')['Nombre'] ?? 0;

            $generatePercent = function ($value, $total) {
                if ($total == 0) return '-';
                return number_format(($value / $total) * 100, 2, ',', '') . ' %';
            };

            $mesures['Service Data 3G FTP'] = [
                'Débit de téléchargement de données DL-3G' =>
                $extractedftp3gData->firstWhere('FTP 3G', 'Débit de téléchargement de données DL-3G')['Taux'] ?? '-',
                'Débit de chargement de données UL-3G' =>
                $extractedftp3gData->firstWhere('FTP 3G', 'Débit de chargement de données UL-3G')['Taux'] ?? '-',
                'Taux d\'échec de connexion FTP' => '-', // Pas de seuil ARCEP global pour FTP 3G
            ];
        }

        // ========== SERVICE DATA 4G ==========
        if ($data4G && isset($data4G['data']) && $ftp4GData && isset($ftp4GData['data'])) {
            $extractedData4g = collect($data4G['data']);
            $extractedftp4gData = collect($ftp4GData['data']);

            $tentConnex4g = $extractedData4g->firstWhere('HTTP WEB 4G', 'Tentatives de connexions HTTP')['Nombre'] ?? 0;
            $connEchu4g = $extractedData4g->firstWhere('HTTP WEB 4G', 'Connexions à internet échouées')['Nombre'] ?? 0;
            $connEtabli4g = max(0, $tentConnex4g - $connEchu4g);
            $connInterReu4g = $extractedData4g->firstWhere('HTTP WEB 4G', 'Connexions à internet réussies')['Nombre'] ?? 0;
            $connIntCoup4g = max(0, $connEtabli4g - $connInterReu4g);

            $generatePercent = function ($value, $total) {
                if ($total == 0) return '-';
                return number_format(($value / $total) * 100, 2, ',', '') . ' %';
            };

            $mesures['Service Data 4G'] = [
                'Taux d\'échec de connexion à internet' => $generatePercent($connEchu4g, $tentConnex4g),
                'Taux de coupure de connexion internet' => $generatePercent($connIntCoup4g, $tentConnex4g),
                'Débit de téléchargement de données DL-4G' =>
                $extractedftp4gData->firstWhere('FTP 4G', 'Débit de téléchargement de données DL-4G')['Taux/Valeur'] ?? '-',
                'Débit de chargement de données UL-4G' =>
                $extractedftp4gData->firstWhere('FTP 4G', 'Débit de chargement de données UL-4G')['Taux/Valeur'] ?? '-',
            ];
        }

        return $mesures;
    }

    /**
     * Génère la page de récapitulatif des KPIs
     */
    public function pageRecapKpis($phpWord, $data, $couvertureData, $voixData, $smsData, $data3G, $ftp3GData, $data4G, $ftp4GData)
    {
        // Nouvelle section en paysage
        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'marginTop' => 800,
            'marginBottom' => 800,
            'marginLeft' => 800,
            'marginRight' => 800,
        ]);

        // HEADER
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
        }
        $cellPage = $headerTable->addCell(2500, ['borderSize' => 0, 'borderColor' => 'FFFFFF']);
        $cellPage->addPreserveText('{PAGE}', ['size' => 12, 'name' => 'Calibri'], ['alignment' => Jc::RIGHT]);

        $section->addTextBreak(2);

        // TITRE
        $section->addText(
            '5.4 Récapitulatif des KPIs par rapport aux seuils définis',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(2);

        // Récupération des mesures
        $mesures = $this->getMesures($couvertureData, $voixData, $smsData, $data3G, $ftp3GData, $data4G, $ftp4GData, $data);


        // Définition des seuils ARCEP selon la zone
        $zone = strtoupper(trim($data['data']['TYPE DE ZONE'] ?? 'ZONE 1'));
        $tcgZones = [
            'ZONE 1' => [
                '> -87 dBm, Tcg ≥ 90%',
                '> -85 dBm, Tcg ≥ 90%',
                '> -90 dBm, Tcg ≥ 90%',
                '≥ 99%',
                '< 1%',
                '< 1%',
                '≥ 2,8',
                '≥ 99%',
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
                '> 1 Mbps'
            ],
            'ZONE 2' => [
                '> -87 dBm, Tcg ≥ 90%',
                '> -85 dBm, Tcg ≥ 90%',
                '> -90 dBm, Tcg ≥ 90%',
                '≥ 99%',
                '< 1%',
                '< 1%',
                '≥ 2,8',
                '≥ 99%',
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
                '> 1 Mbps'
            ],
            'ZONE 3' => [
                '> -87 dBm, Tcg ≥ 90%',
                '> -85 dBm, Tcg ≥ 90%',
                '> -90 dBm, Tcg ≥ 90%',
                '≥ 95%',
                '< 5%',
                '< 5%',
                '≥ 2,8',
                '≥ 99%',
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
                '> 1 Mbps'
            ],
        ];

        $tcg = $tcgZones[$zone];
        
        // Création du tableau
        $table = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // En-tête
        $table->addRow(500);
        $headerStyle = ['bold' => true, 'name' => 'Arial', 'size' => 10];
        $center = ['alignment' => Jc::CENTER];
        $cellCenter = ['valign' => 'center'];

        $table->addCell(800, $cellCenter)->addText('N°', $headerStyle, $center);
        $table->addCell(2500, $cellCenter)->addText('Services', $headerStyle, $center);
        $table->addCell(4000, $cellCenter)->addText('Indicateurs', $headerStyle, $center);
        $table->addCell(2000, $cellCenter)->addText('Valeurs', $headerStyle, $center);
        $table->addCell(2500, $cellCenter)->addText('Taux de couverture ≥ 2Tcg', $headerStyle, $center);
        $table->addCell(2000, $cellCenter)->addText('Conformité', $headerStyle, $center);

        // Construction des lignes
        $numero = 1;
        $tcgIndex = 0;

        foreach ($mesures as $service => $indicateurs) {
            $indicateursList = array_keys($indicateurs);
            $nbIndicateurs = count($indicateursList);

            foreach ($indicateursList as $index => $indicateur) {
                $table->addRow(500);

                // N° avec fusion verticale
                if ($index === 0) {
                    $table->addCell(800, array_merge($cellCenter, ['vMerge' => 'restart']))
                        ->addText($numero, ['name' => 'Arial', 'size' => 10], $center);
                } else {
                    $table->addCell(800, array_merge($cellCenter, ['vMerge' => 'continue']));
                }

                // Service avec fusion verticale
                if ($index === 0) {
                    $table->addCell(2500, array_merge($cellCenter, ['vMerge' => 'restart']))
                        ->addText($service, ['name' => 'Arial', 'size' => 10, 'bold' => true], $center);
           } else {
                    $table->addCell(2500, array_merge($cellCenter, ['vMerge' => 'continue']));
                }

                // Indicateur
                $table->addCell(4000, $cellCenter)->addText($indicateur, ['name' => 'Arial', 'size' => 10], ['alignment' => Jc::LEFT]);

                // Valeur mesurée
                $valeurMesuree = $indicateurs[$indicateur] ?? '-';
                $couleurValeur = '000000';

                if (is_string($valeurMesuree) && str_ends_with($valeurMesuree, '%')) {
                    $numeric = floatval(str_replace(['%', ' ', ','], ['', '', '.'], $valeurMesuree));
                    $couleurValeur = $numeric >= 90 ? '92D050' : 'FF0000';
                }

                $table->addCell(2000, $cellCenter)
                    ->addText($valeurMesuree, ['name' => 'Arial', 'size' => 10, 'color' => $couleurValeur], $center);

                // Taux de couverture (seuil ARCEP)
                $tcgValue = isset($tcg[$tcgIndex]) ? $tcg[$tcgIndex] : '-';
                $table->addCell(2500, $cellCenter)
                    ->addText($tcgValue, ['name' => 'Arial', 'size' => 10], $center);

                // Conformité
                $conformite = $this->verifierConformite($valeurMesuree, $tcgValue);
                $couleurConf = match (strtolower($conformite)) {
                    'conforme' => '92D050',
                    'non conforme' => 'FF0000',
                    default => '000000',
                };
                $table->addCell(2000, $cellCenter)
                    ->addText($conformite, ['name' => 'Arial', 'size' => 10, 'color' => $couleurConf], $center);

                $tcgIndex++;
            }
            $numero++;
        }

        $section->addTextBreak(2);
            $this->wordHelper->addFooter($section);
    }

    /**
     * Vérifie la conformité d'une valeur par rapport à un seuil
     */
    private function verifierConformite($value, $seuil)
    {
        if ($seuil === "-" || $value === "-" || $value === '') {
            return "-";
        }

        // Décodage des entités HTML
        $seuil = html_entity_decode($seuil, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Extraction numérique
        $valueNumeric = floatval(str_replace([' ', ',', '%'], ['', '.', ''], $value));
        $seuilClean = preg_replace('/[^\d,\.]/u', '', $seuil);
        $seuilNumeric = floatval(str_replace([' ', ',', '%'], ['', '.', ''], $seuilClean));

        // Détection opérateur
        preg_match('/(≥|<=|>=|<|>|≤)/u', $seuil, $match);
        $operator = $match[0] ?? '>=';

        switch ($operator) {
            case '≥':
            case '>=':
                return $valueNumeric >= $seuilNumeric ? "Conforme" : "Non conforme";
            case '<':
                return $valueNumeric < $seuilNumeric ? "Conforme" : "Non conforme";
            case '>':
                return $valueNumeric > $seuilNumeric ? "Conforme" : "Non conforme";
            case '<=':
            case '≤':
                return $valueNumeric <= $seuilNumeric ? "Conforme" : "Non conforme";
            default:
                return $valueNumeric >= $seuilNumeric ? "Conforme" : "Non conforme";
        }
    }
}
