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
}
