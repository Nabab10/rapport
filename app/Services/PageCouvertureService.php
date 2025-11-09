<?php

namespace App\Services;

use Exception;
use PhpOffice\PhpWord\PhpWord;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\Element\Chart;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageCouvertureService
{
 
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Calcule et retourne les taux de couverture à partir des données
     * 
     * @param array $couvertureData
     * @return array
     */
    public function getTauxCouverture($couvertureData)
    {
       
        $taux2GStr = $couvertureData['data']['2G']['Taux de couverture'] ?? '0%';
        $taux2G = is_string($taux2GStr) ? floatval(str_replace('%', '', $taux2GStr)) : 0;

        
        $taux3GStr = $couvertureData['data']['3G']['Taux de couverture'] ?? '0%';
        $taux3G = is_string($taux3GStr) ? floatval(str_replace('%', '', $taux3GStr)) : 0;

        // Calcul du taux 4G
        $taux4GStr = $couvertureData['data']['4G']['Taux de couverture'] ?? '0%';
        $taux4G = is_string($taux4GStr) ? floatval(str_replace('%', '', $taux4GStr)) : 0;

        return [
            'taux2G' => $taux2G,
            'taux3G' => $taux3G,
            'taux4G' => $taux4G,
        ];
    }

    /**
     * Génère les résultats de couverture
     */
    public function pageResultatsCouverture($phpWord, $imagePaths, $couvertureData)
    {

        // === Nouvelle section ===
        $section = $phpWord->addSection([
            'orientation' => 'portrait',
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        // En-tête standard
        $this->wordHelper->addStandardHeader($section);
        $section->addTextBreak(2);

        // === TITRES PRINCIPAUX ===
        $section->addText(
            'V. Présentation et analyse des résultats',
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 0, 'spaceAfter' => 200]
        );

        $section->addTextBreak(1);

        $section->addText(
            '5.1. Résultats des mesures de couverture',
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 100, 'spaceAfter' => 100, 'indentation' => ['left' => 360]]
        );

        $section->addTextBreak(1);

        // =======================================================
        // 5.1.1. Niveau du champ 2G
        // =======================================================
        $section->addText(
            '5.1.1. Niveau du champ 2G',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 50, 'spaceAfter' => 50, 'indentation' => ['left' => 720]]
        );

        $section->addTextBreak(1);
        $section->addText(' - Carte de couverture avec légende du niveau de signal', ['name' => 'Arial', 'size' => 11, 'bold' => true]);

        $section->addTextBreak(1);
        if (!empty($imagePaths['niveau_champ_2g']) && file_exists($imagePaths['niveau_champ_2g'])) {
            $section->addImage($imagePaths['niveau_champ_2g'], ['width' => 270, 'height' => 250, 'alignment' => Jc::CENTER]);
        }

        // Afficher la note si elle existe
        if (!empty($imagePaths['note_niveau_champ_2g']) && trim($imagePaths['note_niveau_champ_2g']) !== '') {
            $section->addTextBreak(1);
            $noteText = trim($imagePaths['note_niveau_champ_2g']);
            // Remplacer les retours à la ligne par des sauts de ligne PHPWord
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT]);
            }
        }

        $section->addTextBreak(2);

        $section->addText(
            "- Tableau du taux de couverture 2G",
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(1);

        $table2G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);


        $taux2GStr = $couvertureData['data']['2G']['Taux de couverture'];

        $taux2G = is_string($taux2GStr) ? floatval(str_replace('%', '', $taux2GStr)) : 0;
        $tauxComplementaire = 100 - $taux2G;
        $seuilARCEP = 90;
        $conformite2G = ($taux2G >= $seuilARCEP) ? 'Conforme' : ' Non conforme';
        $conformite2GColor = ($conformite2G === 'Conforme') ? '008000' : 'FF0000';


        $table2G->addRow();
        $table2G->addCell(2500)->addText('Niveau de signal', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table2G->addCell(2500)->addText('Taux de couverture 2G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table2G->addCell(2500)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table2G->addCell(2500)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);


        $table2G->addRow();
        $table2G->addCell(2500)->addText('RxLev > -87 dBm', ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table2G->addCell(2500)->addText($taux2GStr, ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table2G->addCell(2500)->addText('≥ 90 %', ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table2G->addCell(2500)->addText($conformite2G, ['size' => 10, 'name' => 'Arial', 'color' => $conformite2GColor], ['alignment' => Jc::CENTER]);


        $section->addTextBreak(2);

        $section->addText(
            "- Histogramme du niveau de signal 2G",
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak(1);
       
        $chartImage2G = $this->generateBarChart($taux2G, $tauxComplementaire, '2G', 'RxLevFull', '-87 dBm', 90);
        if ($chartImage2G && file_exists($chartImage2G)) {
            $section->addImage($chartImage2G, [
                'width' => 300,
                'height' => 210,
                'alignment' => Jc::CENTER
            ]);
        }

        $section->addTextBreak(3);

        // =======================================================
        // 5.1.2. Niveau du champ 3G
        // =======================================================
        $section->addText(
            '5.1.2. Niveau du champ 3G',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 50, 'spaceAfter' => 50, 'indentation' => ['left' => 720]]
        );

        $section->addTextBreak(1);
        $section->addText(' - Carte de couverture avec légende du niveau de signal', ['name' => 'Arial', 'size' => 11, 'bold' => true]);

        $section->addTextBreak(1);
        if (!empty($imagePaths['niveau_champ_3g']) && file_exists($imagePaths['niveau_champ_3g'])) {
            $section->addImage($imagePaths['niveau_champ_3g'], ['width' => 270, 'height' => 250, 'alignment' => Jc::CENTER]);
        }

        // Afficher la note si elle existe
        if (!empty($imagePaths['note_niveau_champ_3g']) && trim($imagePaths['note_niveau_champ_3g']) !== '') {
            $section->addTextBreak(1);
            $noteText = trim($imagePaths['note_niveau_champ_3g']);
            // Remplacer les retours à la ligne par des sauts de ligne PHPWord
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT]);
            }
        }

        $section->addTextBreak(2);
        $section->addText('- Tableau du taux de couverture 3G', ['bold' => true, 'size' => 11, 'name' => 'Arial']);
        $section->addTextBreak(1);

        $table3G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        $taux3GStr = $couvertureData['data']['3G']['Taux de couverture'];
        $taux3G = is_string($taux3GStr) ? floatval(str_replace('%', '', $taux3GStr)) : 0;
        $seuilARCEP = 90;
        $conformite3G = ($taux3G >= $seuilARCEP) ? 'Conforme' : ' Non conforme';
        $conformite3GColor = ($conformite3G === 'Conforme') ? '008000' : 'FF0000';

        $table3G->addRow();
        $table3G->addCell(2500)->addText('Niveau de signal', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table3G->addCell(2500)->addText('Taux de couverture 2G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table3G->addCell(2500)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table3G->addCell(2500)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        $table3G->addRow();
        $table3G->addCell(2500)->addText('RSCP > - 85 dBm', ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table3G->addCell(2500)->addText($taux3GStr, ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table3G->addCell(2500)->addText('≥ 90 %', ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table3G->addCell(2500)->addText($conformite3G, ['size' => 10, 'name' => 'Arial', 'color' => $conformite3GColor], ['alignment' => Jc::CENTER]);

        $section->addTextBreak(2);
        $section->addText(
            "- Histogramme du niveau de signal 3G",
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(1);

        // Générer et insérer le graphique 3G
        $tauxComplementaire3G = 100 - $taux3G;
        $chartImage3G = $this->generateBarChart($taux3G, $tauxComplementaire3G, '3G', 'RSCP', '-85 dBm', 90);
        if ($chartImage3G && file_exists($chartImage3G)) {
            $section->addImage($chartImage3G, [
                'width' => 300,
                'height' => 210,
                'alignment' => Jc::CENTER
            ]);
        }

        $section->addTextBreak(3);

        // =======================================================
        // 5.1.3. Niveau du champ 4G
        // =======================================================
        $section->addText(
            '5.1.3. Niveau du champ 4G',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 50, 'spaceAfter' => 50, 'indentation' => ['left' => 720]]
        );

        $section->addTextBreak(1);
        $section->addText(' - Carte de couverture avec légende du niveau de signal', ['name' => 'Arial', 'size' => 11, 'bold' => true]);

        $section->addTextBreak(1);
        if (!empty($imagePaths['niveau_champ_4g']) && file_exists($imagePaths['niveau_champ_4g'])) {
            $section->addImage($imagePaths['niveau_champ_4g'], ['width' => 270, 'height' => 250, 'alignment' => Jc::CENTER]);
        }

        // Afficher la note si elle existe
        if (!empty($imagePaths['note_niveau_champ_4g']) && trim($imagePaths['note_niveau_champ_4g']) !== '') {
            $section->addTextBreak(1);
            $noteText = trim($imagePaths['note_niveau_champ_4g']);
            // Remplacer les retours à la ligne par des sauts de ligne PHPWord
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT]);
            }
        }

        $section->addTextBreak(2);
        $section->addText('- Tableau du taux de couverture 4G', ['bold' => true, 'size' => 11, 'name' => 'Arial']);
        $section->addTextBreak(1);


        $table4G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        $taux4GStr = $couvertureData['data']['4G']['Taux de couverture'];
        $taux4G = is_string($taux4GStr) ? floatval(str_replace('%', '', $taux4GStr)) : 0;
        $seuilARCEP = 90;
        $conformite4G = ($taux4G >= $seuilARCEP) ? 'Conforme' : ' Non conforme';
        $conformite4GColor = ($conformite4G === 'Conforme') ? '008000' : 'FF0000';

        $table4G->addRow();
        $table4G->addCell(2500)->addText('Niveau de signal', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table4G->addCell(2500)->addText('Taux de couverture 2G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table4G->addCell(2500)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table4G->addCell(2500)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        $table4G->addRow();
        $table4G->addCell(2500)->addText('RSRP > - 90 dBm', ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table4G->addCell(2500)->addText($taux4GStr, ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table4G->addCell(2500)->addText('≥ 90 %', ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table4G->addCell(2500)->addText($conformite4G, ['size' => 10, 'name' => 'Arial', 'color' => $conformite4GColor], ['alignment' => Jc::CENTER]);

        $section->addTextBreak(2);
        $section->addText(
            "- Histogramme du niveau de signal 4G",
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(1);

        // Générer et insérer le graphique 4G
        $tauxComplementaire4G = 100 - $taux4G;
        $chartImage4G = $this->generateBarChart($taux4G, $tauxComplementaire4G, '4G', 'RSRP', '-90 dBm', 90);
        if ($chartImage4G && file_exists($chartImage4G)) {
            $section->addImage($chartImage4G, [
                'width' => 300,
                'height' => 210,
                'alignment' => Jc::CENTER
            ]);
        }

        $section->addTextBreak(3);

        // =======================================================
        // 5.1.4. Niveau du champ 4G (800 MHz)
        // =======================================================
        $section->addText(
            '5.1.4. Niveau du champ 4G (800 MHz)',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'spaceBefore' => 50, 'spaceAfter' => 50, 'indentation' => ['left' => 720]]
        );

        $section->addTextBreak(1);
        $section->addText(' - Carte de couverture avec légende du niveau de signal', ['name' => 'Arial', 'size' => 11, 'bold' => true]);

        $section->addTextBreak(1);
        if (!empty($imagePaths['niveau_champ_4g_800']) && file_exists($imagePaths['niveau_champ_4g_800'])) {
            $section->addImage($imagePaths['niveau_champ_4g_800'], ['width' => 270, 'height' => 250, 'alignment' => Jc::CENTER]);
        }

        // Afficher la note si elle existe
        if (!empty($imagePaths['note_niveau_champ_4g_800']) && trim($imagePaths['note_niveau_champ_4g_800']) !== '') {
            $section->addTextBreak(1);
            $noteText = trim($imagePaths['note_niveau_champ_4g_800']);
            // Remplacer les retours à la ligne par des sauts de ligne PHPWord
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT]);
            }
        }

        $section->addTextBreak(2);
        $section->addText('- Tableau du taux de couverture 4G (800 MHz)', ['bold' => true, 'size' => 11, 'name' => 'Arial']);
        $section->addTextBreak(1);

        $table4G_800 = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);


        $taux4G_800Str = $couvertureData['data']['4G 800']['Taux de couverture'];
        $taux4G_800 = is_string($taux4G_800Str) ? floatval(str_replace('%', '', $taux4G_800Str)) : 0;

        $table4G_800->addRow();
        $table4G_800->addCell(2500)->addText('Niveau de signal', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table4G_800->addCell(2500)->addText('Taux de couverture 2G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table4G_800->addCell(2500)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table4G_800->addCell(2500)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        $table4G_800->addRow();
        $table4G_800->addCell(2500)->addText('RSRP > - 90 dBm', ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table4G_800->addCell(2500)->addText($taux4G_800Str, ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table4G_800->addCell(2500)->addText('-', ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);
        $table4G_800->addCell(2500)->addText('-', ['size' => 10, 'name' => 'Arial'], ['alignment' => Jc::CENTER]);

        $section->addTextBreak(2);
        $section->addText(
            "- Histogramme du niveau de signal 4G (800 MHz)",
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(1);

        // Générer et insérer le graphique 4G 800
        $tauxComplementaire4G_800 = 100 - $taux4G_800;
        $chartImage4G_800 = $this->generateBarChart($taux4G_800, $tauxComplementaire4G_800, '4G 800 MHz', 'RSRP', '-90 dBm');
        if ($chartImage4G_800 && file_exists($chartImage4G_800)) {
            $section->addImage($chartImage4G_800, [
                'width' => 300,
                'height' => 210,
                'alignment' => Jc::CENTER
            ]);
        }
        $section->addTextBreak(3);

        $this->wordHelper->addFooter($section);
    
    }

    private function generateBarChart($tauxCouverture, $tauxComplementaire, $technology, $signalType, $threshold, $seuilARCEP = null)
    {
        try {
           
            $tauxCouverturePercent = round($tauxCouverture, 2);
            $tauxComplementairePercent = round($tauxComplementaire, 2);

           
            $yAxisLabels = ['0%', '25%', '50%', '75%', '100%'];
            
            // Préparer les datasets
            $datasets = [
                [
                    'label' => "Taux de couverture (%)",
                    'type' => 'bar',
                    'data' => [$tauxComplementairePercent, $tauxCouverturePercent],
                    'backgroundColor' => [
                        'rgba(255, 0, 0, 0.8)',
                        'rgba(0, 176, 80, 0.8)'
                    ],
                    'borderColor' => [
                        'rgba(255, 0, 0, 1)',
                        'rgba(0, 176, 80, 1)'
                    ],
                    'borderWidth' => 2,
                    'datalabels' => [
                        'display' => true,
                        'anchor' => 'end',
                        'align' => 'top',
                        'color' => '#000',
                        'font' => [
                            'weight' => 'bold',
                            'size' => 14
                        ],
                        'formatter' => 'function(value) { return value.toFixed(2) + "%"; }'
                    ]
                ]
            ];
            
         
          
            if ($seuilARCEP !== null) {
                $datasets[] = [
                    'label' => '', // Pas de label pour éviter l'affichage
                    'type' => 'line',
                    'data' => [$seuilARCEP, $seuilARCEP],
                    'backgroundColor' => 'rgba(169, 169, 169, 0.0)',
                    'borderColor' => 'rgba(169, 169, 169, 1)',
                    'borderWidth' => 2,
                    'borderDash' => [5, 5],
                    'pointRadius' => 0,
                    'pointHoverRadius' => 0,
                    'pointStyle' => false,
                    'pointBorderWidth' => 0,
                    'pointBackgroundColor' => 'transparent',
                    'fill' => false,
                    'steppedLine' => false,
                    'spanGaps' => false,
                    'showLine' => true,
                    'lineTension' => 0,
                    'datalabels' => [
                        'display' => false // Désactiver explicitement les labels pour ce dataset
                    ]
                ];
            }
            
            $chartConfig = [
                'type' => 'bar',
                'data' => [
                    'labels' => [
                        "(Minimum, {$threshold})",
                        "]{$threshold}; Maximum]"
                    ],
                    'datasets' => $datasets
                ],
                'options' => [
                    'title' => [
                        'display' => true,
                        'text' => "{$signalType} (dBm) - Taux de couverture",
                        'fontSize' => 16,
                        'fontStyle' => 'bold'
                    ],
                    'legend' => [
                        'display' => false
                    ],
                    'scales' => [
                        'yAxes' => [
                            [
                                'ticks' => [
                                    'beginAtZero' => true,
                                    'max' => 100,
                                    'min' => 0,
                                    'stepSize' => 25,
                                    'fontSize' => 12
                                ],
                                'scaleLabel' => [
                                    'display' => true,
                                    'labelString' => 'Pourcentage (%)',
                                    'fontSize' => 12,
                                    'fontStyle' => 'bold'
                                ]
                            ]
                        ],
                        'xAxes' => [
                            [
                                'barPercentage' => 0.6,
                                'categoryPercentage' => 0.8,
                                'ticks' => [
                                    'fontSize' => 13
                                ]
                            ]
                        ]
                    ],
                    'plugins' => [
                        'datalabels' => [
                            'display' => true,
                            'anchor' => 'end',
                            'align' => 'top',
                            'color' => '#000',
                            'font' => [
                                'weight' => 'bold',
                                'size' => 14
                            ],
                            'formatter' => 'function(value, context) { if (context.datasetIndex === 0) { return value.toFixed(2) + "%"; } return ""; }',
                            'filter' => 'function(context) { return context.datasetIndex === 0; }'
                        ]
                    ]
                ]
            ];

            // Retirer les datalabels du dataset des barres puisque maintenant c'est global
            if (isset($datasets[0]['datalabels'])) {
                unset($datasets[0]['datalabels']);
            }
            $chartConfig['data']['datasets'] = $datasets;

            $chartConfigJson = json_encode($chartConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            // Réduire la largeur du graphique pour des barres plus étroites
            $quickChartUrl = 'https://quickchart.io/chart?c=' . urlencode($chartConfigJson) . '&width=500&height=350&backgroundColor=white&f=png';

            $tempDir = storage_path('app/temp_charts');
            if (!file_exists($tempDir)) {
                mkdir($tempDir, 0755, true);
            }

            $techSafe = str_replace(' ', '_', strtolower($technology));
            $tempFile = $tempDir . '/chart_' . $techSafe . '_' . time() . '_' . rand(1000, 9999) . '.png';

            $imageData = @file_get_contents($quickChartUrl);

            if ($imageData === false) {
                $error = error_get_last();
                Log::error("Erreur HTTP QuickChart pour {$technology} : " . print_r($error, true));
                return null;
            }

            if (strpos($imageData, '{') === 0 || strpos($imageData, '<!DOCTYPE html>') === 0) {
                Log::error("Réponse non-image reçue de QuickChart pour {$technology} : " . substr($imageData, 0, 500));
                return null;
            }

            file_put_contents($tempFile, $imageData);
            Log::info("Graphique généré avec succès pour {$technology} : {$tempFile}");
            return $tempFile;

        } catch (Exception $e) {
            Log::error("Erreur lors de la génération du graphique {$technology}: " . $e->getMessage());
            return null;
        }
    }

}
