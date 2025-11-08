<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageKpisService
{
    protected $wordHelper;
    protected $couvertureService;
    protected $voixSmsService;
    protected $dataService;

    /**
     * Constructeur avec injection de dépendances
     *
     * @param \App\Services\WordHelperService $wordHelper
     * @param \App\Services\PageCouvertureService $couvertureService
     * @param \App\Services\PageVoixSmsService $voixSmsService
     * @param mixed $dataService
     */
    public function __construct(
        \App\Services\WordHelperService $wordHelper,
        \App\Services\PageCouvertureService $couvertureService,
        \App\Services\PageVoixSmsService $voixSmsService,
        $dataService = null
    ) {
        $this->wordHelper = $wordHelper;
        $this->couvertureService = $couvertureService;
        $this->voixSmsService = $voixSmsService;
        $this->dataService = $dataService;
    }
    /**
     * Vérifie la conformité d'une valeur par rapport à un seuil
     */
    private function verifierConformite($valeur, $seuil)
    {
        if ($valeur === '-' || $seuil === '-') {
            return '-';
        }

        //    Nettoyage des valeurs
        $valeurNettoyee = (float) preg_replace('/[^0-9.,]/', '', str_replace(',', '.', $valeur));
        $seuilNettoye = (string) $seuil;

        // Vérification des opérateurs
        if (str_contains($seuilNettoye, '>=')) {
            $valeurSeuil = (float) str_replace('>=', '', $seuilNettoye);
            return $valeurNettoyee >= $valeurSeuil ? 'Conforme' : 'Non conforme';
        } elseif (str_contains($seuilNettoye, '<=')) {
            $valeurSeuil = (float) str_replace('<=', '', $seuilNettoye);
            return $valeurNettoyee <= $valeurSeuil ? 'Conforme' : 'Non conforme';
        } elseif (str_contains($seuilNettoye, '>')) {
            $valeurSeuil = (float) str_replace('>', '', $seuilNettoye);
            return $valeurNettoyee > $valeurSeuil ? 'Conforme' : 'Non conforme';
        } elseif (str_contains($seuilNettoye, '<')) {
            $valeurSeuil = (float) str_replace('<', '', $seuilNettoye);
            return $valeurNettoyee < $valeurSeuil ? 'Conforme' : 'Non conforme';
        }

        return '-';
    }

    /**
     * Récupère les valeurs mesurées depuis les différents services
     */
    private function getMesures($couvertureData, $voixData = null, $smsData = null, $data = null)
    {
        $mesures = [];
        // Données de couverture
        if ($this->couvertureService && $couvertureData) {
            $tauxCouverture = $this->couvertureService->getTauxCouverture($couvertureData);

            $mesures['Couverture Radio 2G'] = [
                'RxLev' => $tauxCouverture['taux2G'] ?? 0,
                'Taux de couverture' => $tauxCouverture['taux2G'] ?? 0
            ];

            $mesures['Couverture Radio 3G'] = [
                'RSCP' => $tauxCouverture['taux3G'] ?? 0,
                'Taux de couverture' => $tauxCouverture['taux3G'] ?? 0
            ];

            $mesures['Couverture Radio 4G'] = [
                'RSRP' => $tauxCouverture['taux4G'] ?? 0,
                'Taux de couverture' => $tauxCouverture['taux4G'] ?? 0
            ];
        }

        // Données de voix
        if ($this->voixSmsService && $voixData && $data) {

            $donneesVoix = $this->voixSmsService->getDonneesVoix($voixData, $data);

            $mesures['Voix'] = [
                'Taux de communications réussies' => $donneesVoix['Taux de communications réussies'],
                'Taux de blocage des appels' => $donneesVoix['Taux de blocage des appels'],
                'Taux de coupure des appels' => $donneesVoix['Taux de coupure des appels'],
                'MOS : Note requise' => $donneesVoix['MOS : Note requise'],
            ];
        }

        // Données SMS
        if ($this->voixSmsService && $smsData && $data) {
            $donneesSms = $this->voixSmsService->getDonneesSms($smsData, $data);

            $mesures['SMS'] = [
                'Taux de succès d\'envoi et de réception des SMS dans un délai < 6 s' =>
                $donneesSms['Taux de succès d\'envoi et de réception des SMS dans un délai < 6 s'] ?? '-',
            ];
        }

        return $mesures;
    }

    /**
     * Génère le récapitulatif des KPIs
     */

    public function pageRecapKpis($phpWord, $data, $couvertureData = null, $voixData = null, $smsData = null)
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


        // TCG selon la zone
        $tcgZones = [
            'ZONE 1' => ['> -87 dBm, Tcg ≥ 90%', '> -85 dBm, Tcg ≥ 90%', '> -90 dBm, Tcg ≥ 90%', '≥ 99%', '< 1%', '< 1%', '≥ 2,8', '99%', '≥ 96%', '< 10 s', '< 3%', '≥ 1 Mbps', '≥ 2 Mbps', '≥ 1 Mbps', '< 3%', '< 3%', '≤ 3%', '> 5 Mbps', '> 2 Mbps'],
            'ZONE 2' => ['> -87 dBm, Tcg ≥ 90%', '> -85 dBm, Tcg ≥ 90%', '> -90 dBm, Tcg ≥ 90%', '≥ 99%', '< 1%', '< 1%', '≥ 2,8', '99%', '≥ 95%', '< 15 s', '< 3%', '≥ 384 kbps', '≥ 384 kbps', '≥ 144 kbps', '< 3%', '< 3%', '< 3%', '> 5 Mbps', '> 2 Mbps'],
            'ZONE 3' => ['> -87 dBm, Tcg ≥ 90%', '> -85 dBm, Tcg ≥ 90%', '> -90 dBm, Tcg ≥ 90%', '≥ 95%', '< 5%', '< 5%', '≥ 2,8', '99%', '≥ 95%', '< 20 s', '< 5%', '≥ 384 kbps', '≥ 384 kbps', '≥ 100 kbps', '< 3%', '< 3%', '< 3%', '> 5 Mbps', '> 2 Mbps'],
        ];


        $typeZoneRaw = $data['data']['TYPE DE ZONE'] ?? '';
        $typeZone = ucfirst(strtolower(trim($typeZoneRaw)));
        $typeZone = str_replace('zone', 'Zone ', $typeZoneRaw);
        $tcg = $tcgZones[$typeZone];


        $table->addCell(500, $cellCenter)->addText('N°', $headerStyle, $center);
        $table->addCell(2000, $cellCenter)->addText('Services', $headerStyle, $center);
        $table->addCell(3500, $cellCenter)->addText('Indicateurs', $headerStyle, $center);
        $table->addCell(3000, $cellCenter)
            ->addText(
                "Seuils (2022), {$typeZone} : Taux de couverture géographique",
                $headerStyle,
                $center
            );

        $table->addCell(2000, $cellCenter)->addText('Valeur mesurée', $headerStyle, $center);
        $table->addCell(2000, $cellCenter)->addText('Conformité', $headerStyle, $center);

        // TCG selon la zone
        $tcgZones = [
            'ZONE 1' => ['> -87 dBm, Tcg ≥ 90%', '> -85 dBm, Tcg ≥ 90%', '> -90 dBm, Tcg ≥ 90%', '≥ 99%', '< 1%', '< 1%', '≥ 2,8', '99%', '≥ 96%', '< 10 s', '< 3%', '≥ 1 Mbps', '≥ 2 Mbps', '≥ 1 Mbps', '< 3%', '< 3%', '≤ 3%', '> 5 Mbps', '> 2 Mbps'],
            'ZONE 2' => ['> -87 dBm, Tcg ≥ 90%', '> -85 dBm, Tcg ≥ 90%', '> -90 dBm, Tcg ≥ 90%', '≥ 99%', '< 1%', '< 1%', '≥ 2,8', '99%', '≥ 95%', '< 15 s', '< 3%', '≥ 384 kbps', '≥ 384 kbps', '≥ 144 kbps', '< 3%', '< 3%', '< 3%', '> 5 Mbps', '> 2 Mbps'],
            'ZONE 3' => ['> -87 dBm, Tcg ≥ 90%', '> -85 dBm, Tcg ≥ 90%', '> -90 dBm, Tcg ≥ 90%', '≥ 95%', '< 5%', '< 5%', '≥ 2,8', '99%', '≥ 95%', '< 20 s', '< 5%', '≥ 384 kbps', '≥ 384 kbps', '≥ 100 kbps', '< 3%', '< 3%', '< 3%', '> 5 Mbps', '> 2 Mbps'],
        ];

        $typeZoneRaw = $data['data']['TYPE DE ZONE'] ?? '';
        $typeZone = ucfirst(strtolower(trim($typeZoneRaw)));
        $typeZone = str_replace('zone', 'Zone ', $typeZoneRaw);
        $tcg = $tcgZones[$typeZone];

        // Utiliser les données de couverture fournies ou extraire de $data
        $dataCouverture = $couvertureData ?? $data['couverture'] ?? $data;
        $dataVoix = $voixData ?? $data['voix'] ?? null;
        $dataSms = $smsData ?? $data['sms'] ?? null;
        $mesures = $this->getMesures($dataCouverture, $dataVoix, $dataSms, $data);
        // Données pour le tableau
        $kpiData = [
            // Couverture Radio 2G - RxLev
            [
                'service' => 'Couverture Radio 2G',
                'indicateur' => 'RxLev',
                'tcg' => $tcg[0] ?? '-',
                'valeur_mesuree' => ($mesures['Couverture Radio 2G']['RxLev'] ?? 0) > 0
                    ? number_format($mesures['Couverture Radio 2G']['RxLev'], 2) . '%'
                    : '-',
                'conformite' => $this->verifierConformite(
                    $mesures['Couverture Radio 2G']['RxLev'] ?? 0,
                    '90%'
                )
            ],

            // Couverture Radio 3G - RSCP
            [
                'service' => 'Couverture Radio 3G',
                'indicateur' => 'RSCP',
                'tcg' => $tcg[1] ?? '-',
                'valeur_mesuree' => ($mesures['Couverture Radio 3G']['RSCP'] ?? 0) > 0
                    ? number_format($mesures['Couverture Radio 3G']['RSCP'], 2) . '%'
                    : '-',
                'conformite' => $this->verifierConformite(
                    $mesures['Couverture Radio 3G']['RSCP'] ?? 0,
                    '90%'
                )
            ],

            // Couverture Radio 4G - RSRP
            [
                'service' => 'Couverture Radio 4G',
                'indicateur' => 'RSRP',
                'tcg' => $tcg[2] ?? '-',
                'valeur_mesuree' => ($mesures['Couverture Radio 4G']['RSRP'] ?? 0) > 0
                    ? number_format($mesures['Couverture Radio 4G']['RSRP'], 2) . '%'
                    : '-',
                'conformite' => $this->verifierConformite(
                    $mesures['Couverture Radio 4G']['RSRP'] ?? 0,
                    '90%'
                )
            ],
            // Voix - Taux de communications réussies
            [
                'service' => 'Voix',
                'indicateur' => 'Taux de communications réussies',
                'tcg' => $tcg[3] ?? '-',
                'valeur_mesuree' => $mesures['Voix']['Taux de communications réussies'],
                'conformite' => $this->verifierConformite(
                    $mesures['Voix']['Taux de communications réussies'],
                    $tcg[3] ?? '-'
                )
            ],
            // Voix - Taux de blocage des appels
            [
                'service' => 'Voix',
                'indicateur' => 'Taux de blocage des appels',
                'tcg' => $tcg[4] ?? '-',
                'valeur_mesuree' => $mesures['Voix']['Taux de blocage des appels'],
                'conformite' => $this->verifierConformite(
                    $mesures['Voix']['Taux de blocage des appels'],
                    $tcg[4] ?? '-'
                )
            ],
            // Voix - Taux de coupure des appels
            [
                'service' => 'Voix',
                'indicateur' => 'Taux de coupure des appels',
                'tcg' => $tcg[5] ?? '-',
                'valeur_mesuree' => $mesures['Voix']['Taux de coupure des appels'],
                'conformite' => $this->verifierConformite(
                    $mesures['Voix']['Taux de coupure des appels'],
                    $tcg[5] ?? '-'
                )
            ],
            // Voix - MOS
            [
                'service' => 'Voix',
                'indicateur' => 'MOS : Note requise',
                'tcg' => $tcg[6] ?? '-',
                'valeur_mesuree' => $mesures['Voix']['MOS : Note requise'],
                'conformite' => $this->verifierConformite(
                    $mesures['Voix']['MOS : Note requise'],
                    $tcg[6] ?? '-'
                )
            ],
            // SMS
            [
                'service' => 'SMS',
                'indicateur' => htmlspecialchars('Taux de succès d\'envoi et de réception des SMS dans un délai < 6 s', ENT_QUOTES, 'UTF-8'),
                'tcg' => $tcg[7] ?? '-',
                'valeur_mesuree' => $mesures['SMS']['Taux de succès d\'envoi et de réception des SMS dans un délai < 6 s'] ?? '-',
                'conformite' => $this->verifierConformite(
                    $mesures['SMS']['Taux de succès d\'envoi et de réception des SMS dans un délai < 6 s'] ?? '-',
                    $tcg[7] ?? '-'
                )
            ]

            // // Service Data 3G HTTP - Taux de connexion réussie
            // [
            //     'service' => 'Service Data 3G HTTP',
            //     'indicateur' => 'Taux de connexion réussie à internet',
            //     'tcg' => $tcg[8] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 3G HTTP']['Taux de connexion réussie à internet'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 3G HTTP']['Taux de connexion réussie à internet'] ?? '-',
            //         $tcg[8] ?? '-'
            //     )
            // ],
            // // Service Data 3G HTTP - Durée moyenne d'établissement
            // [
            //     'service' => 'Service Data 3G HTTP',
            //     'indicateur' => 'Durée moyenne d\'établissement d\'une connexion internet',
            //     'tcg' => $tcg[9] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 3G HTTP']['Durée moyenne d\'établissement d\'une connexion internet'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 3G HTTP']['Durée moyenne d\'établissement d\'une connexion internet'] ?? '-',
            //         $tcg[9] ?? '-'
            //     )
            // ],
            // // Service Data 3G HTTP - Taux d'échec de connexion
            // [
            //     'service' => 'Service Data 3G HTTP',
            //     'indicateur' => 'Taux d\'échec de connexion à internet',
            //     'tcg' => $tcg[10] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 3G HTTP']['Taux d\'échec de connexion à internet'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 3G HTTP']['Taux d\'échec de connexion à internet'] ?? '-',
            //         $tcg[10] ?? '-'
            //     )
            // ],
            // // Service Data 3G HTTP - Débit moyen
            // [
            //     'service' => 'Service Data 3G HTTP',
            //     'indicateur' => 'Débit moyen de transmission de données sur internet',
            //     'tcg' => $tcg[11] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 3G HTTP']['Débit moyen de transmission de données sur internet'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 3G HTTP']['Débit moyen de transmission de données sur internet'] ?? '-',
            //         $tcg[11] ?? '-'
            //     )
            // ],
            // // Service Data 3G FTP - Débit DL
            // [
            //     'service' => 'Service Data 3G FTP',
            //     'indicateur' => 'Débit de téléchargement de données DL-3G',
            //     'tcg' => $tcg[12] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 3G FTP']['Débit de téléchargement de données DL-3G'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 3G FTP']['Débit de téléchargement de données DL-3G'] ?? '-',
            //         $tcg[12] ?? '-'
            //     )
            // ],
            // // Service Data 3G FTP - Débit UL
            // [
            //     'service' => 'Service Data 3G FTP',
            //     'indicateur' => 'Débit de chargement de données UL-3G',
            //     'tcg' => $tcg[13] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 3G FTP']['Débit de chargement de données UL-3G'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 3G FTP']['Débit de chargement de données UL-3G'] ?? '-',
            //         $tcg[13] ?? '-'
            //     )
            // ],
            // // Service Data 4G - Taux d'échec
            // [
            //     'service' => 'Service Data 4G',
            //     'indicateur' => 'Taux d\'échec de connexion à internet',
            //     'tcg' => $tcg[15] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 4G']['Taux d\'échec de connexion à internet'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 4G']['Taux d\'échec de connexion à internet'] ?? '-',
            //         $tcg[15] ?? '-'
            //     )
            // ],
            // // Service Data 4G - Taux de coupure
            // [
            //     'service' => 'Service Data 4G',
            //     'indicateur' => 'Taux de coupure de connexion internet',
            //     'tcg' => $tcg[16] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 4G']['Taux de coupure de connexion internet'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 4G']['Taux de coupure de connexion internet'] ?? '-',
            //         $tcg[16] ?? '-'
            //     )
            // ],
            // // Service Data 4G - Débit DL
            // [
            //     'service' => 'Service Data 4G',
            //     'indicateur' => 'Débit de téléchargement de données DL-4G',
            //     'tcg' => $tcg[17] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 4G']['Débit de téléchargement de données DL-4G'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 4G']['Débit de téléchargement de données DL-4G'] ?? '-',
            //         $tcg[17] ?? '-'
            //     )
            // ],
            // // Service Data 4G - Débit UL
            // [
            //     'service' => 'Service Data 4G',
            //     'indicateur' => 'Débit de chargement de données UL-4G',
            //     'tcg' => $tcg[18] ?? '-',
            //     'valeur_mesuree' => $mesures['Service Data 4G']['Débit de chargement de données UL-4G'] ?? '-',
            //     'conformite' => $this->verifierConformite(
            //         $mesures['Service Data 4G']['Débit de chargement de données UL-4G'] ?? '-',
            //         $tcg[18] ?? '-'
            //     )
            // ],
        ];


        // // Remplir le tableau avec les données
        $rowNumber = 1;
        $lastService = '';
        $rowSpan = [];

        // Compter le nombre d'indicateurs par service
        $serviceCounts = [];
        foreach ($kpiData as $row) {
            if (!isset($serviceCounts[$row['service']])) {
                $serviceCounts[$row['service']] = 0;
            }
            $serviceCounts[$row['service']]++;
        }

        // Générer les lignes du tableau
        foreach ($kpiData as $index => $row) {
            $table->addRow();
            //   Numéro de ligne
            $table->addCell(500, $cellCenter)->addText($rowNumber, ['size' => 10], $center);
            //   Service (fusionner les cellules si nécessaire)
            if ($row['service'] !== $lastService) {
                $table->addCell(2000, $cellCenter)->addText(
                    $row['service'],
                    ['size' => 10, 'bold' => true],
                    ['vMerge' => 'restart', 'valign' => 'center']
                );
                $lastService = $row['service'];
            } else {
                $table->addCell(2000, $cellCenter)->addText(
                    '',
                    ['size' => 10],
                    ['vMerge' => 'continue']
                );
            }

            //   Indicateur
            $table->addCell(3500, $cellCenter)->addText($row['indicateur'], ['size' => 10], $center);

            //   TCG
            $table->addCell(3000, $cellCenter)->addText($row['tcg'], ['size' => 10], $center);

            //   Valeur mesurée
            $table->addCell(2000, $cellCenter)->addText($row['valeur_mesuree'], ['size' => 10], $center);

            //   Conformité avec couleur conditionnelle
            $color = '000000'; // Noir par défaut

            if ($row['conformite'] === 'Conforme') {
                $color = '008000'; // Vert
            } elseif ($row['conformite'] === 'Non conforme') {
                $color = 'FF0000'; // Rouge
            }

            $table->addCell(2000, $cellCenter)->addText(
                $row['conformite'],
                ['size' => 10, 'color' => $color, 'bold' => true],
                $center
            );

            $rowNumber++;
        }

        //    Add final text break and footer
        $section->addTextBreak(2);

        if ($this->wordHelper) {
            $this->wordHelper->addFooter($section);
        }

        return $phpWord;
    }
}
