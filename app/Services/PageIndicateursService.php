<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageIndicateursService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère les indicateurs de performance
     */
    public function pageIndicateursPerformance($phpWord, $data)
    {
        // Nouvelle section
        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        $this->wordHelper->addStandardHeader($section);

        $section->addTextBreak(2);

        // ===== TITRE =====
        $section->addText(
            '4.3. Rappel des indicateurs de performance et des seuils',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(2);

        // ===== ZONE =====
        $zone = strtoupper((string) ($data['data']['TYPE DE ZONE'] ?? ($data['data']['TYPE_DE_ZONE'])));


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
        $table->addCell(3000, $cellCenter)
            ->addText("Seuils 2022 {$zone} Tcg : Taux de couverture géographique", $headerStyle, $center);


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


        $zone = strtoupper(trim($data['data']['TYPE DE ZONE']));
      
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

            $numIndicateurs = count($indicateurs);

            foreach ($indicateurs as $i => $indicateur) {
                $indicateur = htmlspecialchars(strip_tags(str_replace('<', 'moins de', $indicateur)));

                $row = $table->addRow(500);

                // Style commun pour toutes les cellules
                $cellStyle = ['valign' => 'center']; // centrage vertical
                $textStyle = ['name' => 'Arial', 'size' => 10];
                $textAlign = ['alignment' => Jc::CENTER]; // centrage horizontal

                // N° avec vMerge
                if ($i === 0) {
                    $row->addCell(500, array_merge($cellStyle, ['vMerge' => 'restart']))
                        ->addText($numero, $textStyle, $textAlign);
                } else {
                    $row->addCell(500, array_merge($cellStyle, ['vMerge' => 'continue']));
                }

                // Services avec vMerge
                if ($i === 0) {
                    $row->addCell(1500, array_merge($cellStyle, ['vMerge' => 'restart']))
                        ->addText($service, $textStyle, $textAlign);
                } else {
                    $row->addCell(1500, array_merge($cellStyle, ['vMerge' => 'continue']));
                }

                // Indicateurs
                $row->addCell(5500, $cellStyle)
                    ->addText($indicateur, $textStyle, $textAlign);

                // Définition
                if (isset($definitions[$definitionIndex])) {
                    $row->addCell(5500, $cellStyle)
                        ->addText(
                            htmlspecialchars(strip_tags($definitions[$definitionIndex])),
                            $textStyle,
                            $textAlign
                        );
                } else {
                    $row->addCell(5500, $cellStyle)
                        ->addText('-', $textStyle, $textAlign);
                }

                // Taux de couverture géographique
                if (isset($tcg[$definitionIndex])) {
                    $row->addCell(2500, $cellStyle)
                        ->addText(
                            htmlspecialchars(strip_tags($tcg[$definitionIndex])),
                            $textStyle,
                            $textAlign
                        );
                } else {
                    $row->addCell(2500, $cellStyle)
                        ->addText('-', $textStyle, $textAlign);
                }

                $definitionIndex++;
            }

            $numero++;
        }


        $section = $phpWord->addSection([
            'orientation' => 'portrait',
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);
        $this->wordHelper->addStandardHeader($section);

        $section->addTextBreak(2);

    }
}
