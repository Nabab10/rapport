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

            $generatePercentFtp = function ($value, $total) {
                if ($total == 0) return '-';
                return number_format(($value / $total) * 100, 2, ',', '') . ' %';
            };

            $mesures['Service Data 3G FTP'] = [
                'Débit de téléchargement de données DL-3G' =>
                $extractedftp3gData->firstWhere('FTP 3G', 'Débit de téléchargement de données DL-3G')['Taux'] ?? '-',
                'Taux d\'échec de connexion FTP DL-' => $generatePercentFtp($nbrftpDl3gEchu, $nbrTentativeTelDl3g),
                'Débit de chargement de données UL-3G' =>
                $extractedftp3gData->firstWhere('FTP 3G', 'Débit de chargement de données UL-3G')['Taux'] ?? '-',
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
        // Ordre des seuils (18 indicateurs au total) :
        // 1. Couverture Radio 2G (1 indicateur)
        // 2. Couverture Radio 3G (1 indicateur)
        // 3. Couverture Radio 4G (1 indicateur)
        // 4. Voix (4 indicateurs)
        // 5. SMS (1 indicateur)
        // 6. Service Data 3G HTTP (4 indicateurs)
        // 7. Service Data 3G FTP (3 indicateurs)
        // 8. Service Data 4G (3 indicateurs)
        $zone = strtoupper(trim($data['data']['TYPE DE ZONE'] ?? 'ZONE 1'));
        $tcgZones = [
            'ZONE 1' => [
                '> -87 dBm, Tcg ≥ 90%',              // RxLev (Couverture Radio 2G)
                '> -85 dBm, Tcg ≥ 90%',              // RSCP (Couverture Radio 3G)
                '> -90 dBm, Tcg ≥ 90%',              // RSRP (Couverture Radio 4G)
                '≥ 99%',                             // Taux de communications réussies (Voix)
                '< 1%',                              // Taux de blocage des appels (Voix)
                '< 1%',                              // Taux de coupure des appels (Voix)
                '≥ 2,8',                             // MOS : Note requise (Voix)
                '≥ 99%',                             // Taux de succès d'envoi et de réception des SMS
                '≥ 96%',                             // Taux de connexion réussie à internet (Service Data 3G HTTP)
                '< 10 s',                            // Durée moyenne d'établissement (Service Data 3G HTTP)
                '< 3%',                              // Taux d'échec de connexion à internet (Service Data 3G HTTP)
                '≥ 1 Mbps',                          // Débit moyen de transmission de données (Service Data 3G HTTP)
                '≥ 2 Mbps',                          // Débit de téléchargement de données DL-3G (Service Data 3G FTP)
                '< 3%',                              // Taux d'échec de connexion FTP DL- (Service Data 3G FTP)
                '≥ 1 Mbps',                          // Débit de chargement de données UL-3G (Service Data 3G FTP)
                '< 3%',                              // Taux d'échec de connexion à internet (Service Data 4G)
                '≤ 3%',                              // Taux de coupure de connexion internet (Service Data 4G)
                '> 5 Mbps',                          // Débit de téléchargement de données DL-4G (Service Data 4G)
            ],
            'ZONE 2' => [
                '> -87 dBm, Tcg ≥ 90%',              // RxLev
                '> -85 dBm, Tcg ≥ 90%',              // RSCP
                '> -90 dBm, Tcg ≥ 90%',              // RSRP
                '≥ 99%',                             // Taux de communications réussies
                '< 1%',                              // Taux de blocage des appels
                '< 1%',                              // Taux de coupure des appels
                '≥ 2,8',                             // MOS : Note requise
                '≥ 99%',                             // Taux de succès SMS
                '≥ 95%',                             // Taux de connexion réussie à internet
                '< 15 s',                            // Durée moyenne d'établissement
                '< 3%',                              // Taux d'échec de connexion à internet
                '≥ 384 kbps',                        // Débit moyen de transmission de données
                '≥ 384 kbps',                        // Débit de téléchargement de données DL-3G
                '< 3%',                              // Taux d'échec de connexion FTP DL-
                '≥ 144 kbps',                        // Débit de chargement de données UL-3G
                '< 3%',                              // Taux d'échec de connexion à internet
                '< 3%',                              // Taux de coupure de connexion internet
                '> 5 Mbps',                          // Débit de téléchargement de données DL-4G
            ],
            'ZONE 3' => [
                '> -87 dBm, Tcg ≥ 90%',              // RxLev
                '> -85 dBm, Tcg ≥ 90%',              // RSCP
                '> -90 dBm, Tcg ≥ 90%',              // RSRP
                '≥ 95%',                             // Taux de communications réussies
                '< 5%',                              // Taux de blocage des appels
                '< 5%',                              // Taux de coupure des appels
                '≥ 2,8',                             // MOS : Note requise
                '≥ 99%',                             // Taux de succès SMS
                '≥ 95%',                             // Taux de connexion réussie à internet
                '< 20 s',                            // Durée moyenne d'établissement
                '< 5%',                              // Taux d'échec de connexion à internet
                '≥ 384 kbps',                        // Débit moyen de transmission de données
                '≥ 384 kbps',                        // Débit de téléchargement de données DL-3G
                '< 3%',                              // Taux d'échec de connexion FTP DL-
                '≥ 100 kbps',                        // Débit de chargement de données UL-3G
                '< 3%',                              // Taux d'échec de connexion à internet
                '< 3%',                              // Taux de coupure de connexion internet
                '> 5 Mbps',                          // Débit de téléchargement de données DL-4G
            ],
        ];

        $tcg = $tcgZones[$zone] ?? $tcgZones['ZONE 1'];
        
        // Compter le nombre total d'indicateurs
        $totalIndicateurs = 0;
        foreach ($mesures as $service => $indicateurs) {
            $totalIndicateurs += count($indicateurs);
        }
        
        // Vérifier que le nombre de seuils correspond
        $nombreSeuils = count($tcg);
        if ($nombreSeuils !== $totalIndicateurs) {
            Log::warning("Nombre de seuils ($nombreSeuils) ne correspond pas au nombre d'indicateurs ($totalIndicateurs)");
        }
        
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
                try {
                    $table->addRow(500);

                    // N° avec fusion verticale
                    if ($index === 0) {
                        $table->addCell(800, array_merge($cellCenter, ['vMerge' => 'restart']))
                            ->addText((string)$numero, ['name' => 'Arial', 'size' => 10], $center);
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

                    // Indicateur - nettoyer le texte pour éviter les caractères spéciaux problématiques
                    $indicateurClean = htmlspecialchars($indicateur, ENT_QUOTES, 'UTF-8');
                    $table->addCell(4000, $cellCenter)->addText($indicateurClean, ['name' => 'Arial', 'size' => 10], ['alignment' => Jc::LEFT]);

                    // Valeur mesurée
                    $valeurMesuree = $indicateurs[$indicateur] ?? '-';
                    if ($valeurMesuree === null || $valeurMesuree === '') {
                        $valeurMesuree = '-';
                    }
                    
                    // Déterminer la couleur de la valeur (vert/rouge selon conformité, pas seulement pourcentage)
                    $couleurValeur = '000000';
                    $tcgValue = isset($tcg[$tcgIndex]) ? $tcg[$tcgIndex] : '-';
                    
                    // Vérifier la conformité pour déterminer la couleur
                    $conformite = $this->verifierConformite($valeurMesuree, $tcgValue);
                    if (strtolower($conformite) === 'conforme') {
                        $couleurValeur = '92D050'; // Vert
                    } elseif (strtolower($conformite) === 'non conforme') {
                        $couleurValeur = 'FF0000'; // Rouge
                    }

                    // Nettoyer la valeur pour l'affichage
                    $valeurClean = is_string($valeurMesuree) ? htmlspecialchars($valeurMesuree, ENT_QUOTES, 'UTF-8') : (string)$valeurMesuree;
                    $table->addCell(2000, $cellCenter)
                        ->addText($valeurClean, ['name' => 'Arial', 'size' => 10, 'color' => $couleurValeur], $center);

                    // Taux de couverture (seuil ARCEP)
                    $tcgValueClean = htmlspecialchars($tcgValue, ENT_QUOTES, 'UTF-8');
                    $table->addCell(2500, $cellCenter)
                        ->addText($tcgValueClean, ['name' => 'Arial', 'size' => 10], $center);

                    // Conformité
                    $couleurConf = '000000';
                    if (strtolower($conformite) === 'conforme') {
                        $couleurConf = '92D050';
                    } elseif (strtolower($conformite) === 'non conforme') {
                        $couleurConf = 'FF0000';
                    }
                    
                    $conformiteClean = htmlspecialchars($conformite, ENT_QUOTES, 'UTF-8');
                    $table->addCell(2000, $cellCenter)
                        ->addText($conformiteClean, ['name' => 'Arial', 'size' => 10, 'color' => $couleurConf], $center);

                    $tcgIndex++;
                } catch (\Exception $e) {
                    Log::error("Erreur lors de l'ajout d'une ligne KPI", [
                        'service' => $service,
                        'indicateur' => $indicateur,
                        'index' => $index,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    // Continuer avec la ligne suivante même en cas d'erreur
                    continue;
                }
            }
            $numero++;
        }

        $section->addTextBreak(2);
            $this->wordHelper->addFooter($section);
    }

    /**
     * Calcule le nombre de KPIs conformes par service
     * Retourne un tableau avec le nombre de conformités par service
     */
    public function getConformitesParService($couvertureData, $voixData, $smsData, $data3G, $ftp3GData, $data4G, $ftp4GData, $data)
    {
        // Récupération des mesures
        $mesures = $this->getMesures($couvertureData, $voixData, $smsData, $data3G, $ftp3GData, $data4G, $ftp4GData, $data);

        // Définition des seuils ARCEP selon la zone
        $zone = strtoupper(trim($data['data']['TYPE DE ZONE'] ?? 'ZONE 1'));
        $tcgZones = [
            'ZONE 1' => [
                '> -87 dBm, Tcg ≥ 90%',              // RxLev (Couverture Radio 2G)
                '> -85 dBm, Tcg ≥ 90%',              // RSCP (Couverture Radio 3G)
                '> -90 dBm, Tcg ≥ 90%',              // RSRP (Couverture Radio 4G)
                '≥ 99%',                             // Taux de communications réussies (Voix)
                '< 1%',                              // Taux de blocage des appels (Voix)
                '< 1%',                              // Taux de coupure des appels (Voix)
                '≥ 2,8',                             // MOS : Note requise (Voix)
                '≥ 99%',                             // Taux de succès d'envoi et de réception des SMS
                '≥ 96%',                             // Taux de connexion réussie à internet (Service Data 3G HTTP)
                '< 10 s',                            // Durée moyenne d'établissement (Service Data 3G HTTP)
                '< 3%',                              // Taux d'échec de connexion à internet (Service Data 3G HTTP)
                '≥ 1 Mbps',                          // Débit moyen de transmission de données (Service Data 3G HTTP)
                '≥ 2 Mbps',                          // Débit de téléchargement de données DL-3G (Service Data 3G FTP)
                '< 3%',                              // Taux d'échec de connexion FTP DL- (Service Data 3G FTP)
                '≥ 1 Mbps',                          // Débit de chargement de données UL-3G (Service Data 3G FTP)
                '< 3%',                              // Taux d'échec de connexion à internet (Service Data 4G)
                '≤ 3%',                              // Taux de coupure de connexion internet (Service Data 4G)
                '> 5 Mbps',                          // Débit de téléchargement de données DL-4G (Service Data 4G)
            ],
            'ZONE 2' => [
                '> -87 dBm, Tcg ≥ 90%',              // RxLev
                '> -85 dBm, Tcg ≥ 90%',              // RSCP
                '> -90 dBm, Tcg ≥ 90%',              // RSRP
                '≥ 99%',                             // Taux de communications réussies
                '< 1%',                              // Taux de blocage des appels
                '< 1%',                              // Taux de coupure des appels
                '≥ 2,8',                             // MOS : Note requise
                '≥ 99%',                             // Taux de succès SMS
                '≥ 95%',                             // Taux de connexion réussie à internet
                '< 15 s',                            // Durée moyenne d'établissement
                '< 3%',                              // Taux d'échec de connexion à internet
                '≥ 384 kbps',                        // Débit moyen de transmission de données
                '≥ 384 kbps',                        // Débit de téléchargement de données DL-3G
                '< 3%',                              // Taux d'échec de connexion FTP DL-
                '≥ 144 kbps',                        // Débit de chargement de données UL-3G
                '< 3%',                              // Taux d'échec de connexion à internet
                '< 3%',                              // Taux de coupure de connexion internet
                '> 5 Mbps',                          // Débit de téléchargement de données DL-4G
            ],
            'ZONE 3' => [
                '> -87 dBm, Tcg ≥ 90%',              // RxLev
                '> -85 dBm, Tcg ≥ 90%',              // RSCP
                '> -90 dBm, Tcg ≥ 90%',              // RSRP
                '≥ 95%',                             // Taux de communications réussies
                '< 5%',                              // Taux de blocage des appels
                '< 5%',                              // Taux de coupure des appels
                '≥ 2,8',                             // MOS : Note requise
                '≥ 99%',                             // Taux de succès SMS
                '≥ 95%',                             // Taux de connexion réussie à internet
                '< 20 s',                            // Durée moyenne d'établissement
                '< 5%',                              // Taux d'échec de connexion à internet
                '≥ 384 kbps',                        // Débit moyen de transmission de données
                '≥ 384 kbps',                        // Débit de téléchargement de données DL-3G
                '< 3%',                              // Taux d'échec de connexion FTP DL-
                '≥ 100 kbps',                        // Débit de chargement de données UL-3G
                '< 3%',                              // Taux d'échec de connexion à internet
                '< 3%',                              // Taux de coupure de connexion internet
                '> 5 Mbps',                          // Débit de téléchargement de données DL-4G
            ],
        ];

        $tcg = $tcgZones[$zone] ?? $tcgZones['ZONE 1'];

        // Compter les conformités par service
        // Note: Les services doivent être regroupés selon les recommandations
        $conformitesParService = [
            'Couverture' => ['total' => 0, 'conformes' => 0],
            'Voix' => ['total' => 0, 'conformes' => 0],
            'SMS' => ['total' => 0, 'conformes' => 0],
            'HTTP WEB 3G' => ['total' => 0, 'conformes' => 0],
            'FTP 3G' => ['total' => 0, 'conformes' => 0],
            'HTTP WEB 4G' => ['total' => 0, 'conformes' => 0],
            'FTP 4G' => ['total' => 0, 'conformes' => 0], // Pas de données dans les mesures KPI pour l'instant
        ];
        
        $tcgIndex = 0;

        foreach ($mesures as $service => $indicateurs) {
            foreach ($indicateurs as $indicateur => $valeurMesuree) {
                $tcgValue = isset($tcg[$tcgIndex]) ? $tcg[$tcgIndex] : '-';
                $conformite = $this->verifierConformite($valeurMesuree, $tcgValue);
                
                // Déterminer à quel service de recommandation cela correspond
                // Service Data 4G contient 3 indicateurs: 
                // - 2 pour HTTP WEB 4G (échec, coupure)
                // - 1 pour FTP 4G (débit DL-4G)
                if ($service === 'Service Data 4G') {
                    // Les 2 premiers indicateurs vont à HTTP WEB 4G
                    // Le dernier (débit DL-4G) va à FTP 4G
                    $indicators = array_keys($indicateurs);
                    $currentIndex = array_search($indicateur, $indicators);
                    
                    if ($currentIndex < 2) {
                        // HTTP WEB 4G: échec et coupure
                        $conformitesParService['HTTP WEB 4G']['total']++;
                        if (strtolower($conformite) === 'conforme') {
                            $conformitesParService['HTTP WEB 4G']['conformes']++;
                        }
                    } else {
                        // FTP 4G: débit DL-4G
                        $conformitesParService['FTP 4G']['total']++;
                        if (strtolower($conformite) === 'conforme') {
                            $conformitesParService['FTP 4G']['conformes']++;
                        }
                    }
                } else {
                    // Pour les autres services, utiliser le mapping normal
                    $serviceRecommandation = $this->mapServiceName($service);
                    
                    if (isset($conformitesParService[$serviceRecommandation])) {
                        $conformitesParService[$serviceRecommandation]['total']++;
                        if (strtolower($conformite) === 'conforme') {
                            $conformitesParService[$serviceRecommandation]['conformes']++;
                        }
                    }
                }
                
                $tcgIndex++;
            }
        }

        return $conformitesParService;
    }

    /**
     * Mappe le nom du service du tableau KPI vers le nom utilisé dans les recommandations
     */
    private function mapServiceName($serviceKpi)
    {
        // Mapping des services KPI vers les services de recommandations
        if (strpos($serviceKpi, 'Couverture Radio') !== false) {
            return 'Couverture'; // Regrouper 2G, 3G, 4G sous "Couverture"
        }
        
        $mapping = [
            'Voix' => 'Voix',
            'SMS' => 'SMS',
            'Service Data 3G HTTP' => 'HTTP WEB 3G',
            'Service Data 3G FTP' => 'FTP 3G',
            'Service Data 4G' => 'HTTP WEB 4G', // Service Data 4G correspond à HTTP WEB 4G
        ];
        
        return $mapping[$serviceKpi] ?? $serviceKpi;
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
