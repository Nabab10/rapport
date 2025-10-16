<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageKpisService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère le récapitulatif des KPIs
     */
    public function pageRecapKpis($phpWord, $data, $kpiConformite, $kpivaleurs)
    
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

        $this->wordHelper->addFooter($section);
    }
}
