<?php

namespace App\Services;

use Exception;
use PhpOffice\PhpWord\PhpWord;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageDataService
{
    /**
     * Génère et ajoute un graphique pour les données 3G/4G
     */
    private function addDataChart($section, $value, $metricType, $title, $seuilsArcep = null)
    {
        $section->addTextBreak(1);
        $section->addText(
            $title,
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::LEFT, 'spaceAfter' => 200]
        );

        // Nettoyer et convertir la valeur
        $numericValue = is_numeric($value)
            ? floatval($value)
            : floatval(str_replace([' ', ',', '%', 's', 'Mbps', 'kbps'], ['', '.', '', '', '', ''], $value));

        // Générer le graphique avec les seuils ARCEP
        $chartFile = $this->generateDataChart($numericValue, $metricType, $seuilsArcep);

        if ($chartFile && file_exists($chartFile)) {
            try {
                // Ajouter un délai pour s'assurer que le fichier est complètement écrit
                usleep(500000); // 0.5 seconde de délai

                $section->addImage($chartFile, [
                    'width' => 280,
                    'height' => 200,
                    'wrappingStyle' => 'inline',
                    'alignment' => Jc::CENTER,
                ]);
            } catch (Exception $e) {
                Log::error("Erreur lors de l'ajout du graphique: " . $e->getMessage());
                $section->addText(
                    '(Erreur de génération du graphique: ' . $e->getMessage() . ')'
                );
            }
        } else {
            Log::error("Le fichier du graphique n'a pas pu être généré: " . ($chartFile ?? 'null'));
            $section->addText('(Erreur: impossible de générer le graphique)');
        }
    }

    /**
     * Génère un graphique pour les données 3G/4G
     */
    private function generateDataChart($numericValue, $metricType, $seuilsArcep = null)
    {
        try {
            Log::info("Génération du graphique pour $metricType avec la valeur: $numericValue");

            // Vérifier que la valeur est valide
            if (!is_numeric($numericValue)) {
                Log::error("Valeur non numérique pour $metricType: " . print_r($numericValue, true));
                return null;
            }

            // Mapper les types de métriques aux clés possibles des seuils ARCEP
            $metricToSeuilMap = [
                'taux_reussite' => [
                    'Taux de connexion réussie à internet',
                    'Taux de connexions réussies'
                ],
                'taux_echec' => [
                    'Taux d\'échec de connexion à internet',
                    'Taux d\'échec de connexion',
                    'Taux d\'échec de connexion FTP DL ',
                    'Taux d\'échec de connexion FTP UL '
                ],
                'duree_etablissement' => [
                    'Durée moyenne d\'établissement d\'une connexion internet (s)'
                ],
                'debit' => [
                    'Débit moyen de transmission de données (Mbps)',
                    'Débit de téléchargement de données DL-3G',
                    'Débit de chargement de données UL-3G',
                    'Débit de téléchargement de données DL-4G',
                    'Débit de chargement de données UL-4G',
                    'Débit minimum requis'
                ]
            ];

            // Récupérer le libellé du seuil pour le titre
            $seuilValue = null;
            $seuilLabel = null;
            
            if (isset($metricToSeuilMap[$metricType]) && is_array($seuilsArcep) && !empty($seuilsArcep)) {
                // Essayer de trouver le seuil en cherchant dans les clés possibles
                foreach ($metricToSeuilMap[$metricType] as $possibleKey) {
                    if (isset($seuilsArcep[$possibleKey])) {
                        $seuilValue = $seuilsArcep[$possibleKey];
                        $seuilLabel = $possibleKey;
                        break;
                    }
                }
                
                // Si pas trouvé, prendre la première valeur disponible pour ce type de métrique
                if ($seuilValue === null && !empty($seuilsArcep)) {
                    $seuilValue = reset($seuilsArcep);
                    $seuilLabel = key($seuilsArcep);
                    Log::info("Seuil non trouvé avec les clés standard pour {$metricType}, utilisation de: {$seuilLabel}");
                }
            }

            // Nettoyer la valeur du seuil si nécessaire et convertir en numérique
            $seuilValueNumeric = null;
            $seuilValueOriginal = $seuilValue; // Garder la version originale pour l'affichage
            
            if ($seuilValue !== null) {
                if (is_string($seuilValue)) {
                    // Extraire la valeur numérique du seuil
                    $seuilClean = preg_replace('/[^0-9.,]/', '', str_replace(',', '.', $seuilValue));
                    $seuilValueNumeric = (float) $seuilClean;
                    
                    // Conversion kbps vers Mbps pour les débits si nécessaire
                    if ($metricType === 'debit' && (stripos($seuilValue, 'kbps') !== false)) {
                        $seuilValueNumeric = $seuilValueNumeric / 1000; // Convertir kbps en Mbps
                    }
                } elseif (is_numeric($seuilValue)) {
                    $seuilValueNumeric = (float) $seuilValue;
                }
            }

            // Déterminer si la valeur est conforme
            $isGood = true;
            if ($seuilValueNumeric !== null) {
                if (in_array($metricType, ['taux_echec', 'duree_etablissement'])) {
                    $isGood = $numericValue <= $seuilValueNumeric; // Pour les taux d'échec et durées, on veut une valeur inférieure au seuil
                } else {
                    $isGood = $numericValue >= $seuilValueNumeric; // Pour les taux de réussite et débits, on veut une valeur supérieure
                }
            }
            
            // Utiliser la valeur numérique pour les calculs et l'affichage
            $seuilValue = $seuilValueNumeric;

            // Définir les couleurs (uniformisées avec les autres services)
            $barColor = $isGood ? 'rgba(0, 176, 80, 0.8)' : 'rgba(255, 0, 0, 0.8)';
            $borderColor = $isGood ? 'rgba(0, 176, 80, 1)' : 'rgba(255, 0, 0, 1)';

            // Préparer les libellés et unités
            $labels = [
                'taux_reussite' => 'Taux de connexion réussie (%)',
                'taux_echec' => 'Taux d\'échec de connexion (%)',
                'duree_etablissement' => 'Durée d\'établissement (secondes)',
                'debit' => 'Débit moyen (Mbps)'
            ][$metricType] ?? 'Valeur';

            $unit = [
                'taux_reussite' => '%',
                'taux_echec' => '%',
                'duree_etablissement' => 's',
                'debit' => 'Mbps'
            ][$metricType] ?? '';

            // Préparer le titre du graphique (sans le seuil dans le titre, il sera sur la ligne)
            $chartTitle = $labels;

            // Préparer les datasets : une barre pour la valeur mesurée, une ligne pour le seuil (si présent)
            $datasets = [
                [
                    'label' => $labels,
                    'type' => 'bar',
                    'data' => $seuilValue !== null
                        ? [$numericValue, null]  // Deux points : valeur mesurée, null pour le second
                        : [$numericValue],
                    'backgroundColor' => $seuilValue !== null
                        ? [$barColor, 'rgba(0, 0, 0, 0)']  // Transparent pour le second
                        : [$barColor],
                    'borderColor' => $seuilValue !== null
                        ? [$borderColor, 'rgba(0, 0, 0, 0)']  // Transparent pour le second
                        : [$borderColor],
                    'borderWidth' => 2
                ]
            ];

            // Ajouter la ligne de seuil ARCEP (ligne horizontale pointillée) si présent
            if ($seuilValue !== null) {
                $datasets[] = [
                    'label' => '',  // Pas de label
                    'type' => 'line',
                    'data' => [$seuilValue, $seuilValue],  // Deux points pour une ligne horizontale continue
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

            // Préparer les labels de l'axe X
            $labelsData = $seuilValue !== null
                ? ['Valeur mesurée', '']  // Deux labels : un pour la barre, un vide pour la ligne
                : ['Valeur mesurée'];

            // Préparer le suffixe d'unité pour les labels (échappé pour JavaScript)
            $unitSuffix = '';
            if ($unit === '%') {
                $unitSuffix = '%';
            } elseif ($unit === 's') {
                $unitSuffix = 's';
            } elseif ($unit === 'Mbps') {
                $unitSuffix = ' Mbps';
            }
            
            // Échapper le suffixe pour l'insérer dans la chaîne JavaScript
            $unitSuffixJs = json_encode($unitSuffix);

            $chartConfig = [
                'type' => 'bar',
                'data' => [
                    'labels' => $labelsData,
                    'datasets' => $datasets
                ],
                'options' => [
                    'title' => [
                        'display' => true,
                        'text' => $chartTitle,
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
                                    'fontSize' => 12
                                ],
                                'scaleLabel' => [
                                    'display' => true,
                                    'labelString' => $unit,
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
                            'formatter' => 'function(value, context) { 
                                // Afficher les labels uniquement pour les barres (datasetIndex === 0) et seulement si la valeur existe
                                if (context.datasetIndex === 0 && value !== null && value !== undefined) { 
                                    return value.toFixed(2) + ' . $unitSuffixJs . '; 
                                } 
                                // Pas de label pour la ligne de seuil ou les valeurs null
                                return ""; 
                            }',
                            'filter' => 'function(context) {
                                // Afficher les labels uniquement pour les barres et seulement si la valeur existe
                                if (context.datasetIndex === 0) {
                                    var value = context.chart.data.datasets[context.datasetIndex].data[context.dataIndex];
                                    return value !== null && value !== undefined;
                                }
                                return false;
                            }'
                        ]
                    ]
                ]
            ];

            // Générer l'URL du graphique (dimensions uniformisées avec les autres services)
            $chartConfigJson = json_encode($chartConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $quickChartUrl = 'https://quickchart.io/chart?c=' . urlencode($chartConfigJson) . '&width=500&height=350&backgroundColor=white&f=png';

            // Créer le répertoire de stockage si nécessaire
            $tempDir = storage_path('app/temp_charts');
            if (!file_exists($tempDir)) {
                if (!mkdir($tempDir, 0755, true)) {
                    Log::error("Impossible de créer le répertoire: " . $tempDir);
                    return null;
                }
            }

            // Générer un nom de fichier unique
            $tempFile = $tempDir . '/data_chart_' . $metricType . '_' . time() . '_' . rand(1000, 9999) . '.png';

            // Télécharger l'image
            $context = stream_context_create([
                'http' => ['timeout' => 30],
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
            ]);

            $imageData = @file_get_contents($quickChartUrl, false, $context);
            if ($imageData === false) {
                $error = error_get_last();
                Log::error("Erreur HTTP QuickChart pour {$metricType}: " . print_r($error, true));
                return null;
            }

            // Vérifier que c'est bien une image
            if (strpos($imageData, '{') === 0 || strpos($imageData, '<!DOCTYPE html>') === 0) {
                Log::error("Réponse non-image reçue de QuickChart pour {$metricType}: " . substr($imageData, 0, 500));
                return null;
            }

            // Sauvegarder le fichier
            if (file_put_contents($tempFile, $imageData) === false) {
                Log::error("Impossible d'écrire dans le fichier: " . $tempFile);
                return null;
            }

            Log::info("Graphique généré avec succès pour {$metricType} : {$tempFile} (" . filesize($tempFile) . " octets)");
            return $tempFile;

        } catch (Exception $e) {
            Log::error("Erreur dans generateDataChart ({$metricType}): " . $e->getMessage());
            Log::error("StackTrace: " . $e->getTraceAsString());
            return null;
        }
    }

    /**
     * Ajoute un graphique en camembert pour les taux FTP (échec et réussite)
     */
    private function addFtpPieChart($section, $tauxEchec, $title, $chartTitle)
    {
        $section->addTextBreak(1);
        $section->addText(
            $title,
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::LEFT, 'spaceAfter' => 200]
        );

        // Nettoyer et convertir la valeur
        $numericValue = is_numeric($tauxEchec)
            ? floatval($tauxEchec)
            : floatval(str_replace([' ', ',', '%'], ['', '.', ''], $tauxEchec));

        // Vérifier que la valeur est valide
        if (!is_numeric($numericValue) || $numericValue < 0 || $numericValue > 100) {
            Log::error("Valeur invalide pour le graphique FTP: " . print_r($tauxEchec, true));
            $section->addText(
                '(Erreur: valeur invalide pour le graphique)',
                ['name' => 'Arial', 'color' => 'FF0000'],
                ['alignment' => Jc::CENTER]
            );
            return;
        }

        // Générer le graphique en camembert
        $chartFile = $this->generateFtpPieChart($numericValue, $chartTitle);

        if ($chartFile && file_exists($chartFile)) {
            try {
                usleep(500000); // Attendre 0.5 seconde pour éviter les problèmes de timing

                $section->addImage($chartFile, [
                    'width' => 280,
                    'height' => 200,
                    'wrappingStyle' => 'inline',
                    'alignment' => Jc::CENTER,
                ]);
            } catch (Exception $e) {
                Log::error("Erreur lors de l'ajout du graphique FTP: " . $e->getMessage());
                $section->addText(
                    '(Erreur de génération du graphique: ' . $e->getMessage() . ')',
                    ['name' => 'Arial', 'color' => 'FF0000'],
                    ['alignment' => Jc::CENTER]
                );
            }
        } else {
            Log::error("Le fichier du graphique FTP n'a pas pu être généré: " . ($chartFile ?? 'null'));
            $section->addText(
                '(Erreur: impossible de générer le graphique)',
                ['name' => 'Arial', 'color' => 'FF0000'],
                ['alignment' => Jc::CENTER]
            );
        }
    }

    /**
     * Génère un graphique en camembert pour les taux FTP (échec en rouge, réussite en vert)
     */
    private function generateFtpPieChart($tauxEchec, $chartTitle)
    {
        try {
            Log::info("Génération du graphique en camembert FTP avec taux d'échec: {$tauxEchec}%");

            // Vérifier que la valeur est valide
            if (!is_numeric($tauxEchec) || $tauxEchec < 0 || $tauxEchec > 100) {
                Log::error("Taux d'échec invalide pour FTP: " . print_r($tauxEchec, true));
                return null;
            }

            // Calculer le taux de réussite (100 - taux d'échec)
            $tauxReussite = 100 - $tauxEchec;

            // Formater les valeurs avec 2 décimales et virgule comme séparateur
            $tauxEchecFormatted = number_format($tauxEchec, 2, ',', '');
            $tauxReussiteFormatted = number_format($tauxReussite, 2, ',', '');

            // Configuration du graphique en camembert
            $chartConfig = [
                'type' => 'pie',
                'data' => [
                    'labels' => [
                        'Taux d\'échec de connexion',
                        'Taux de connexion réussie'
                    ],
                    'datasets' => [
                        [
                            'data' => [$tauxEchec, $tauxReussite],
                            'backgroundColor' => [
                                'rgba(255, 0, 0, 0.8)',  // Rouge pour échec
                                'rgba(0, 176, 80, 0.8)'  // Vert pour réussite
                            ],
                            'borderColor' => [
                                'rgba(255, 0, 0, 1)',    // Bordure rouge
                                'rgba(0, 176, 80, 1)'    // Bordure verte
                            ],
                            'borderWidth' => 2
                        ]
                    ]
                ],
                'options' => [
                    'title' => [
                        'display' => true,
                        'text' => $chartTitle,
                        'fontSize' => 16,
                        'fontStyle' => 'bold'
                    ],
                    'legend' => [
                        'display' => true,
                        'position' => 'bottom',
                        'labels' => [
                            'fontSize' => 12,
                            'padding' => 15,
                            'usePointStyle' => true
                        ]
                    ],
                    'plugins' => [
                        'datalabels' => [
                            'color' => '#FFFFFF',
                            'font' => [
                                'weight' => 'bold',
                                'size' => 14
                            ],
                            'formatter' => 'function(value, context) { 
                                // Formater avec 2 décimales et ajouter le signe %
                                return value.toFixed(2) + "%"; 
                            }',
                            'display' => true
                        ]
                    ]
                ]
            ];

            // Générer l'URL du graphique
            $chartConfigJson = json_encode($chartConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $quickChartUrl = 'https://quickchart.io/chart?c=' . urlencode($chartConfigJson) . '&width=500&height=350&backgroundColor=white&f=png';

            Log::info("URL QuickChart FTP Pie: " . $quickChartUrl);

            // Créer le répertoire de stockage si nécessaire
            $tempDir = storage_path('app/temp_charts');
            if (!file_exists($tempDir)) {
                if (!mkdir($tempDir, 0755, true)) {
                    Log::error("Impossible de créer le répertoire: " . $tempDir);
                    return null;
                }
            }

            // Générer un nom de fichier unique
            $tempFile = $tempDir . '/ftp_pie_chart_' . time() . '_' . rand(1000, 9999) . '.png';

            // Télécharger l'image
            $context = stream_context_create([
                'http' => ['timeout' => 30],
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
            ]);

            $imageData = @file_get_contents($quickChartUrl, false, $context);
            if ($imageData === false) {
                $error = error_get_last();
                Log::error("Erreur HTTP QuickChart pour FTP Pie: " . print_r($error, true));
                return null;
            }

            // Vérifier que c'est bien une image
            if (strpos($imageData, '{') === 0 || strpos($imageData, '<!DOCTYPE html>') === 0) {
                Log::error("Réponse non-image reçue de QuickChart pour FTP Pie: " . substr($imageData, 0, 500));
                return null;
            }

            // Vérifier la taille de l'image
            if (strlen($imageData) < 100) {
                Log::error("L'image générée est trop petite (seulement " . strlen($imageData) . " octets)");
                return null;
            }

            // Sauvegarder le fichier
            if (file_put_contents($tempFile, $imageData) === false) {
                Log::error("Impossible d'écrire dans le fichier: " . $tempFile);
                return null;
            }

            // Vérifier que le fichier a bien été créé
            if (!file_exists($tempFile) || filesize($tempFile) === 0) {
                Log::error("Le fichier du graphique FTP n'a pas été créé ou est vide: " . $tempFile);
                return null;
            }

            Log::info("Graphique en camembert FTP généré avec succès : {$tempFile} (" . filesize($tempFile) . " octets)");
            return $tempFile;

        } catch (Exception $e) {
            Log::error("Erreur dans generateFtpPieChart: " . $e->getMessage());
            Log::error("StackTrace: " . $e->getTraceAsString());
            return null;
        }
    }

    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère les résultats Data
     */

    private function verifierConformite($value, $seuil)
    {
        if ($seuil === "-" || $value === "-") {
            return "-";
        }

        // Décodage des entités HTML (&lt; => <)
        $seuil = html_entity_decode($seuil, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Extraction numérique de la valeur et du seuil
        $valueNumeric = floatval(str_replace([' ', ',', '%'], ['', '.', ''], $value));
        $seuilClean = preg_replace('/[^\d,\.]/u', '', $seuil);
        $seuilNumeric = floatval(str_replace([' ', ',', '%'], ['', '.', ''], $seuilClean));

        // Détection opérateur Unicode
        preg_match('/(≥|<=|>=|<|>)/u', $seuil, $match);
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
                return $valueNumeric <= $seuilNumeric ? "Conforme" : "Non conforme";
            default:
                return $valueNumeric >= $seuilNumeric ? "Conforme" : "Non conforme";
        }
    }
    public function pageResultatsServiceData($phpWord, $data3G, $ftp3GData, $data4G, $ftp4GData, $imagePaths, $data)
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


        $seuilsArcepData3g = [
            "Zone 1" => [
                "Taux de connexion réussie à internet" => "≥ 96%",
                "Taux d’échec de connexion à internet" => "< 3%",
                "Durée moyenne d’établissement d’une connexion internet (s)" => "< 10 s",
                "Débit moyen de transmission de données (Mbps)" => "≥ 1 Mbps",

            ],
            "Zone 2" => [
                "Taux de connexion réussie à internet" => "≥ 95%",
                "Taux d’échec de connexion à internet" => "< 3%",
                "Durée moyenne d’établissement d’une connexion internet (s)" => "< 15 s",
                "Débit moyen de transmission de données (Mbps)" => "≥ 384 kbps",

            ],
            "Zone 3" => [
                "Taux de connexion réussie à internet" => "≥ 95%",
                "Taux d’échec de connexion à internet" => "< 5%",
                "Durée moyenne d’établissement d’une connexion internet (s)" => "< 20 s",
                "Débit moyen de transmission de données (Mbps)" => "≥ 384 kbps"
            ],
        ];

        $typeZoneRaw = $data['data']['TYPE DE ZONE'] ?? '';
        $typeZone = ucfirst(strtolower(trim($typeZoneRaw)));
        $typeZone = str_replace('zone', 'Zone ', $typeZone);

        $seuils3g = $seuilsArcepData3g[$typeZone];
        $extracted3gData = collect($data3G['data']);

        $tentativeConnexion = $extracted3gData->firstwhere('HTTP WEB 3G', 'Tentatives de connexions HTTP')['Nombre'];
        $connexionEchu = $extracted3gData->firstwhere('HTTP WEB 3G', 'Connexions à internet échouées')['Nombre'];
        $connexionReussie = $extracted3gData->firstwhere('HTTP WEB 3G', 'Connexions à internet réussies')['Nombre'];

        $connexionEtablie = max(0, $tentativeConnexion - $connexionEchu);
        $connexionCoupe = max(0, $connexionEtablie - $connexionReussie);

        $generatePercent3gData = function ($value, $total = null) {
            if ($value === '-' || $value === null || $value === '' || $total === 0) {
                return '-';
            }
            return number_format(($value / $total) * 100, 2, ',', '') . ' %';
        };
        // Calcul des taux
        $tauxConnexionEchu = $tentativeConnexion > 0 ? $generatePercent3gData($connexionEchu, $tentativeConnexion) : '-';
        $tauxSucces = $tentativeConnexion > 0 ? $generatePercent3gData($connexionReussie, $tentativeConnexion) : '-';
        $tauxCoupure = $connexionEtablie > 0 ? $generatePercent3gData($connexionCoupe, $connexionEtablie) : '-';
        $tauxEtaConn = $extracted3gData->firstWhere('HTTP WEB 3G', "Durée moyenne d’établissement d’une connexion internet (s)")['Taux/Valeur'];
        $tauxTransDonne = $extracted3gData->firstWhere('HTTP WEB 3G', "Débit moyen de transmission de données (Mbps)")['Taux/Valeur'];

        $services3g = [
            "Tentatives de connexions HTTP" => [
                'nombre' => $tentativeConnexion,
                'taux' => '-',
                'seuil' => '-',
            ],
            "Connexions à internet échouées" => [
                'nombre' => $connexionEchu,
                'taux' => $tauxConnexionEchu,
                'seuil' => $seuils3g["Taux d’échec de connexion à internet"],
            ],
            "Connexions établies" => [
                'nombre' => $connexionEtablie,
                'taux' => '-',
                'seuil' => $seuils3g["Taux d’échec de connexion FTP"] ?? '-',
            ],
            "Connexions à internet réussies" => [
                'nombre' => $connexionReussie,
                'taux' => $tauxSucces,
                'seuil' => $seuils3g["Taux de connexion réussie à internet"] ?? '-',
            ],
            "Durée moyenne d’établissement d’une connexion internet (s)" => [
                'nombre' => '-',
                'taux' => $tauxEtaConn,
                'seuil' => $seuils3g["Durée moyenne d’établissement d’une connexion internet (s)"],
            ],

            "Débit moyen de transmission de données (Mbps)" => [
                'nombre' => '-',
                'taux' => $tauxTransDonne,
                'seuil' => $seuils3g["Débit moyen de transmission de données (Mbps)"] ?? '-',

            ],
            "Connexions à internet coupées" => [
                'nombre' => $connexionCoupe,
                'taux' => $tauxCoupure,
                'seuil' => '-',
            ],
        ];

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


        foreach ($services3g as $label => $values) {
            try {
                $row = $table->addRow();
                $nombre = htmlspecialchars((string) ($values['nombre'] ?? '-'), ENT_QUOTES | ENT_HTML5);
                $taux = htmlspecialchars((string) ($values['taux'] ?? '-'), ENT_QUOTES | ENT_HTML5);
                $seuil = htmlspecialchars((string) ($values['seuil'] ?? '-'), ENT_QUOTES | ENT_HTML5);

                // Conformité (utilisation de votre logique existante)
                $refValue = $taux === '-' ? $nombre : $taux;
                $conformite = $this->verifierConformite($refValue, $seuil);

                $styleConformite = [
                    'size' => 10,
                    'color' => ($conformite === "Conforme" ? '00AA00' : 'FF0000'),
                ];

                // Ajout des cellules dans le tableau Word
                $row->addCell(2500)->addText(htmlspecialchars($label, ENT_QUOTES | ENT_HTML5), ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($taux, $styleConformite, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($conformite, $styleConformite, ['alignment' => Jc::CENTER]);

            } catch (Exception $e) {
                Log::error('Erreur HTTP 3G ligne tableau', [
                    'label' => $label,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                continue;
            }
        }

        // Afficher la note pour le tableau HTTP WEB 3G si elle existe
        if (!empty($imagePaths['note_tableau_http_web_3g']) && trim($imagePaths['note_tableau_http_web_3g']) !== '') {
            $section->addTextBreak(2);
            $noteText = trim($imagePaths['note_tableau_http_web_3g']);
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]);
            }
        }

        $section->addTextBreak(2);

        // Graphique pour le taux de connexion réussie
        $this->addDataChart(
            $section,
            str_replace(['%', ' '], '', $tauxSucces),
            'taux_reussite',
            '- Histogramme du taux de connexion réussie en 3G',
            $seuils3g
        );
        $section->addTextBreak(2);
        // Graphique pour le taux d'échec de connexion
        $this->addDataChart(
            $section,
            str_replace(['%', ' '], '', $tauxConnexionEchu),
            'taux_echec',
            '- Histogramme du taux d\'échec de connexion en 3G',
            [
                'Taux d\'échec de connexion à internet' => $seuils3g['Taux d\'échec de connexion à internet'] ?? '3%'
            ]
        );

        $section->addTextBreak(2);

        // --------------------------------------------------------------
        // 🔸 FTP 3G
        // --------------------------------------------------------------
        $section->addText(
            '5.3.1.2 FTP 3G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1080]]
        );
        $section->addTextBreak(1);


        // Titre du tableau (Niveau 5) - Indentation 1440 twips
        $section->addText(
            'Tableau des résultats de FTP 3G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]
        );
        $section->addTextBreak(1);

        $seuilsArcepFtp3g = [
            "Zone 1" => [
                "Débit de téléchargement de données DL-3G" => "≥ 2 Mbps",
                "Taux d’échec de connexion FTP DL " => "< 3%",
                "Débit de chargement de données UL-3G" => "≥ 1 Mbps",
                "Taux d’échec de connexion FTP UL " => "< 3%",


            ],
            "Zone 2" => [
                "Débit de téléchargement de données DL-3G" => "≥ 384 kbps",
                "Taux d’échec de connexion FTP DL " => "< 3%",
                "Débit de chargement de données UL-3G" => "≥ 144 kbps",
                "Taux d’échec de connexion FTP UL " => "< 3%",
            ],
            "Zone 3" => [
                "Débit de téléchargement de données DL-3G" => "≥ 384 kbps",
                "Taux d’échec de connexion FTP DL " => "< 3%",
                "Débit de chargement de données UL-3G" => "≥ 100 kbps",
                "Taux d’échec de connexion FTP UL " => "< 3%",
            ],
        ];
        $typeZoneRawftp = $data['data']['TYPE DE ZONE'] ?? '';
        $typeZoneftp = ucfirst(strtolower(trim($typeZoneRawftp)));
        $typeZoneftp = str_replace('zone', 'Zone ', $typeZoneftp);
        $seuils3gftp = $seuilsArcepFtp3g[$typeZoneftp];

        $extractedftp3gData = collect($ftp3GData['data']);


        $nbrTentativeTelDl3g = $extractedftp3gData->firstwhere('FTP 3G', 'Tentatives de téléchargement (DL-3G)')['Nombre'];

        $nbrDebitTelDl3g = $extractedftp3gData->firstwhere('FTP 3G', 'Débit de téléchargement de données DL-3G')['Nombre'];
        $nbrftpDl3gEchu = $extractedftp3gData->firstwhere('FTP 3G', 'Connexions FTP DL-3G échouées')['Nombre'];
        $nbrTentativeCharUl3g = $extractedftp3gData->firstwhere('FTP 3G', 'Tentatives de chargement (UL-3G)')['Nombre'];
        $nbrDebitCharUl3g = $extractedftp3gData->firstwhere('FTP 3G', 'Débit de chargement de données UL-3G')['Nombre'];
        $nbrftpUl3gEchu = $extractedftp3gData->firstwhere('FTP 3G', 'Connexions FTP UL-3G échouées')['Nombre'];


        $generatePercent3gFtp = function ($value, $total = null) {
            if ($value === '-' || $value === null || $value === '' || $total === 0) {
                return '-';
            }
            return number_format(($value / $total) * 100, 2, ',', '') . ' %';
        };

        $tauxTentativeTelDl3g = $extractedftp3gData->firstwhere('FTP 3G', 'Tentatives de téléchargement (DL-3G)')['Taux'];
        $tauxDebitTelDl3g = $extractedftp3gData->firstwhere('FTP 3G', 'Débit de téléchargement de données DL-3G')['Taux'];
        $tauxFtpDl3gEchu = $nbrftpDl3gEchu > 0 ? $generatePercent3gFtp($nbrftpDl3gEchu, $nbrTentativeTelDl3g) : '';
        $tauxTentativeCharUl3g = $extractedftp3gData->firstwhere('FTP 3G', 'Tentatives de chargement (UL-3G)')['Taux'];
        $tauxDebitCharUl3g = $extractedftp3gData->firstwhere('FTP 3G', 'Débit de chargement de données UL-3G')['Taux'];
        $tauxFtpUl3gEchu = $nbrftpUl3gEchu > 0 ? $generatePercent3gFtp($nbrftpUl3gEchu, $nbrTentativeCharUl3g) : '';

        // 🔹 Création du tableau
        $tableFtp3G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        $services3gFtp = [
            "Tentatives de téléchargement (DL-3G)" => [
                'nombre' => $nbrTentativeTelDl3g,
                'taux' => $tauxTentativeTelDl3g,
                'seuil' => '-',
            ],
            "Débit de téléchargement de données DL-3G" => [
                'nombre' => $nbrDebitTelDl3g,
                'taux' => $tauxDebitTelDl3g,
                'seuil' => $seuils3gftp["Débit de téléchargement de données DL-3G"],
            ],
            "Connexions FTP DL-3G échouées" => [
                'nombre' => $nbrftpDl3gEchu,
                'taux' => $tauxFtpDl3gEchu,
                'seuil' => $seuils3gftp['Taux d\'échec de connexion FTP DL'] ?? '-',
            ],
            "Tentatives de chargement (UL-3G)" => [
                'nombre' => $nbrTentativeCharUl3g,
                'taux' => $tauxTentativeCharUl3g,
                'seuil' => '-',
            ],
            "Débit de chargement de données UL-3G" => [
                'nombre' => $nbrDebitCharUl3g,
                'taux' => $tauxDebitCharUl3g,
                'seuil' => $seuils3gftp["Débit de chargement de données UL-3G"],
            ],

            "Connexions FTP UL-3G échouées" => [
                'nombre' => $nbrftpUl3gEchu,
                'taux' => $tauxFtpUl3gEchu,
                'seuil' => $seuils3gftp['Taux d\'échec de connexion FTP UL'] ?? '-',
            ],

        ];

        // 🔸 En-têtes du tableau FTP 3G
        $tableFtp3G->addRow();
        $tableFtp3G->addCell(2500)->addText('FTP 3G ', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        foreach ($services3gFtp as $label => $values) {
            try {
                $row = $tableFtp3G->addRow();
                $nombre = htmlspecialchars((string) ($values['nombre'] ?? '-'), ENT_QUOTES | ENT_HTML5);
                $taux = htmlspecialchars((string) ($values['taux'] ?? '-'), ENT_QUOTES | ENT_HTML5);
                $seuil = htmlspecialchars((string) ($values['seuil'] ?? '-'), ENT_QUOTES | ENT_HTML5);

                // Conformité (utilisation de votre logique existante)
                $refValue = $taux === '-' ? $nombre : $taux;
                $conformite = $this->verifierConformite($refValue, $seuil);

                $styleConformite = [
                    'size' => 10,
                    'color' => ($conformite === "Conforme" ? '00AA00' : 'FF0000'),
                ];

                // Ajout des cellules dans le tableau Word
                $row->addCell(2500)->addText(htmlspecialchars($label, ENT_QUOTES | ENT_HTML5), ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($taux, $styleConformite, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($conformite, $styleConformite, ['alignment' => Jc::CENTER]);

            } catch (Exception $e) {
                Log::error('Erreur HTTP 3G ligne tableau', [
                    'label' => $label,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                continue;
            }
        }

        // Afficher la note pour le tableau FTP 3G si elle existe
        if (!empty($imagePaths['note_tableau_ftp_3g']) && trim($imagePaths['note_tableau_ftp_3g']) !== '') {
            $section->addTextBreak(2);
            $noteText = trim($imagePaths['note_tableau_ftp_3g']);
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]);
            }
        }

        $section->addTextBreak(2);


        // Graphique en camembert pour le taux d'échec DL-3G
        if (!empty($tauxFtpDl3gEchu) && $tauxFtpDl3gEchu !== '-') {
            $titreDl = "- Histogramme du taux d'échec de connexion FTP DL-3G";
            $this->addFtpPieChart(
                $section,
                str_replace(['%', ' '], '', $tauxFtpDl3gEchu),
                $titreDl,
                'FTP DL 3G'
            );
            $section->addTextBreak(2);
        }

        // Graphique en camembert pour le taux d'échec UL-3G
        if (!empty($tauxFtpUl3gEchu) && $tauxFtpUl3gEchu !== '-') {
            $titreUl = "- Histogramme du taux d'échec de connexion FTP UL-3G";
            $this->addFtpPieChart(
                $section,
                str_replace(['%', ' '], '', $tauxFtpUl3gEchu),
                $titreUl,
                'FTP UL 3G'
            );
            $section->addTextBreak(2);
        }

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

        $seuilsArcepdata4g = [
            "Zone 1" => [
                "Taux d'échec de connexion" => "< 3%",
                "Taux de coupure de connexion" => "≤ 3%"
            ],
            "Zone 2" => [
                "Taux d'échec de connexion" => "< 3%",
                "Taux de coupure de connexion" => "< 3%"
            ],
            "Zone 3" => [
                "Taux d'échec de connexion" => "< 3%",
                "Taux de coupure de connexion" => "< 3%"
            ]
        ];


        $typeZoneRaw4g = $data['data']['TYPE DE ZONE'] ?? '';
        $typeZone4g = ucfirst(strtolower(trim($typeZoneRaw4g)));
        $typeZone4g = str_replace('zone', 'Zone ', $typeZone4g);
        $seuil4g = $seuilsArcepdata4g[$typeZone4g];

        $extractedData4g = collect($data4G['data']);

        $tentConnex4g = $extractedData4g->firstwhere('HTTP WEB 4G', 'Tentatives de connexions HTTP')['Nombre'];
        $connEchu4g = $extractedData4g->firstwhere('HTTP WEB 4G', 'Connexions à internet échouées')['Nombre'];
        $connEtabli4g = max(0, $tentConnex4g - $connEchu4g);
        $connInterReu4g = $extractedData4g->firstwhere('HTTP WEB 4G', 'Connexions à internet réussies')['Nombre'];
        $dureMoyConnInter = $extractedData4g->firstwhere('HTTP WEB 4G', 'Durée moyenne d’établissement d’une connexion internet')['Nombre'];
        $debitMoyTransDonn = $extractedData4g->firstwhere('HTTP WEB 4G', 'Débit moyen de transmission de données')['Nombre'];
        $connIntCoup4g = max(0, $connEtabli4g - $connInterReu4g);

        $generatePercent4gData = function ($value, $total = null) {
            if ($value === '-' || $value === null || $value === '' || $total === 0) {
                return '-';
            }
            return number_format(($value / $total) * 100, 2, ',', '') . ' %';
        };


        $tauxTentConnex4g = $extractedData4g->firstwhere('HTTP WEB 4G', 'Tentatives de connexions HTTP')['Taux/Valeurs'];
        $tauxConnEchu4g = $connEchu4g > 0 ? $generatePercent4gData($connEchu4g, $tentConnex4g) : '';
        $tauxConnEtabli4g = $extractedData4g->firstwhere('HTTP WEB 4G', 'Connexions établies')['Taux/Valeurs'];
        $tauxConnInterReu4g = $connInterReu4g > 0 ? $generatePercent4gData($connInterReu4g, $tentConnex4g) : '';
        $tauxDureMoyConnInter = $extractedData4g->firstwhere('HTTP WEB 4G', 'Durée moyenne d’établissement d’une connexion internet')['Taux/Valeurs'];
        $tauxDebitMoyTransDonn = $extractedData4g->firstwhere('HTTP WEB 4G', 'Débit moyen de transmission de données')['Taux/Valeurs'];
        $tauxConnIntCoup4g = $connIntCoup4g > 0 ? $generatePercent4gData($connIntCoup4g, $tentConnex4g) : '';

        $servicesData4g = [
            "Tentatives de connexions HTTP" => [
                'nombre' => $tentConnex4g,
                'taux' => $tauxTentConnex4g,
                'seuil' => '-',
            ],
            "Connexions à internet échouées" => [
                'nombre' => $connEchu4g,
                'taux' => $tauxConnEchu4g,
                'seuil' => $seuil4g["Taux d'échec de connexion"],
            ],
            "Connexions établies" => [
                'nombre' => $connEtabli4g,
                'taux' => $tauxConnEtabli4g,
                'seuil' => '-',
            ],
            "Connexions à internet réussies" => [
                'nombre' => $connInterReu4g,
                'taux' => $tauxConnInterReu4g,
                'seuil' => '-',
            ],
            "Durée moyenne d’établissement d’une connexion internet" => [
                'nombre' => $dureMoyConnInter,
                'taux' => $tauxDureMoyConnInter,
                'seuil' => '-',
            ],
            "Débit moyen de transmission de données" => [
                'nombre' => $debitMoyTransDonn,
                'taux' => $tauxDebitMoyTransDonn,
                'seuil' => '-',
            ],
            "Connexions à internet coupées" => [
                'nombre' => $connIntCoup4g,
                'taux' => $tauxConnIntCoup4g,
                'seuil' => $seuil4g["Taux de coupure de connexion"],
            ]
        ];

        // 🔸 En-têtes du tableau
        $tableHttpWeb4G->addRow();
        $tableHttpWeb4G->addCell(2500)->addText('HTTP WEB 4G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        // Boucle sur les services 4G
        foreach ($servicesData4g as $service => $data) {

            // Nettoyer les valeurs avant utilisation
            $tauxAffiche = htmlspecialchars(trim((string) $data['taux']), ENT_QUOTES, 'UTF-8');
            $seuilAffiche = htmlspecialchars(trim((string) $data['seuil']), ENT_QUOTES, 'UTF-8');

            if ($seuilAffiche === '') {
                $seuilAffiche = '-';
            }
            if ($tauxAffiche === '') {
                $tauxAffiche = '-';
            }

            // Appel sûr de la fonction de conformité
            $conformite = $this->verifierConformite($tauxAffiche, $seuilAffiche);

            // Génération du tableau
            $tableHttpWeb4G->addRow();
            $tableHttpWeb4G->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableHttpWeb4G->addCell(2000)->addText($data['nombre'], ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableHttpWeb4G->addCell(2000)->addText($tauxAffiche, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableHttpWeb4G->addCell(2000)->addText($seuilAffiche, ['size' => 10], ['alignment' => Jc::CENTER]);

            $color = match ($conformite) {
                'Conforme' => '008000',
                'Non conforme' => 'FF0000',
                default => '000000'
            };

            $tableHttpWeb4G->addCell(2000)->addText(
                $conformite,
                ['size' => 10, 'color' => $color],
                ['alignment' => Jc::CENTER]
            );
        }


        // Graphique pour le taux d'échec de connexion 4G
        $this->addDataChart(
            $section,
            str_replace(['%', ' '], '', $tauxConnEchu4g),
            'taux_echec',
            "- Histogramme du taux de connexion à internet échouées en 4G ",
            [
                "Taux d'échec de connexion" => $seuil4g["Taux d'échec de connexion"] ?? "< 3%"
            ]
        );
        $section->addTextBreak(2);

        // Graphique pour le taux de connexions réussies 4G
        // Note: Pour 4G, on compare avec le taux de coupure (le complémentaire du taux d'échec)
        // Mais ici on veut afficher le seuil de coupure comme référence
        $this->addDataChart(
            $section,
            str_replace(['%', ' '], '', $tauxConnInterReu4g),
            'taux_reussite',
            "- Histogramme du taux de connexion à internet réussies en 4G ",
            [
                "Taux de connexions réussies" => "≥ " . (100 - (float) preg_replace('/[^0-9.,]/', '', str_replace(',', '.', $seuil4g["Taux d'échec de connexion"] ?? "3%"))) . "%"
            ]
        );

        // Afficher la note pour le tableau HTTP WEB 4G si elle existe
        if (!empty($imagePaths['note_tableau_http_web_4g']) && trim($imagePaths['note_tableau_http_web_4g']) !== '') {
            $section->addTextBreak(2);
            $noteText = trim($imagePaths['note_tableau_http_web_4g']);
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]);
            }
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

        // Définition des seuils ARCEP pour les SMS
        $seuilsftp4g = [
            "Débit de téléchargement de données DL-4G" => "> 5 Mbps",
            "Débit de chargement de données UL-4G" => "> 1 Mbps",
        ];
        $extractedftp4gData = collect($ftp4GData['data']);
        

        $tenTelDl4g = $extractedftp4gData->firstwhere('FTP 4G', 'Tentatives de téléchargement (DL-4G)')['Nombre'];
        $debitTelDl4g = $extractedftp4gData->firstwhere('FTP 4G', 'Débit de téléchargement de données DL-4G')['Nombre'];
        $ftpDl4gEchu = $extractedftp4gData->firstwhere('FTP 4G', 'Connexion FTP DL-4G échouées')['Nombre'];
        $tenCharUl4g = $extractedftp4gData->firstwhere('FTP 4G', 'Tentatives de chargement (UL-4G)')['Nombre'];
        $debitCharUl4g = $extractedftp4gData->firstwhere('FTP 4G', 'Débit de chargement de données UL-4G')['Nombre'];
        $ftpUl4gEchu = $extractedftp4gData->firstwhere('FTP 4G', 'Connexion FTP UL-4G échouées')['Nombre'];

        $generatePercentftp4g = function ($value, $total = null) {
            if ($value === '-' || $value === null || $value === '' || $total === 0) {
                return '-';
            }
            return number_format(($value / $total) * 100, 2, ',', '') . ' %';
        };

        $tauxTenTelDl4g = $extractedftp4gData->firstwhere('FTP 4G', 'Tentatives de téléchargement (DL-4G)')['Taux/Valeur'];
        $tauxDebitTelDl4g = $extractedftp4gData->firstwhere('FTP 4G', 'Débit de téléchargement de données DL-4G')['Taux/Valeur'];
        $tauxFtpDl4gEchu = $ftpDl4gEchu > 0 ? $generatePercentftp4g($ftpDl4gEchu, $tenTelDl4g) : '';
        $tauxTenCharUl4g = $extractedftp4gData->firstwhere('FTP 4G', 'Tentatives de chargement (UL-4G)')['Taux/Valeur'];
        $tauxDebitCharUl4g = $extractedftp4gData->firstwhere('FTP 4G', 'Débit de chargement de données UL-4G')['Taux/Valeur'];
        $tauxFtpUl4gEchu = $ftpUl4gEchu > 0 ? $generatePercentftp4g($ftpUl4gEchu, $tenCharUl4g) : '';

        $servicesftp4g = [
            "Tentatives de téléchargement (DL-4G)" => [
                'nombre' => $tenTelDl4g,
                'taux' => $tauxTenTelDl4g,
                'seuil' => '-',
            ],
            "Débit de téléchargement de données DL-4G" => [
                'nombre' => $debitTelDl4g,
                'taux' => $tauxDebitTelDl4g,
                'seuil' => $seuilsftp4g["Débit de téléchargement de données DL-4G"],
            ],
            "Connexion FTP DL-4G échouées" => [
                'nombre' => $ftpDl4gEchu,
                'taux' => $tauxFtpDl4gEchu,
                'seuil' => '-',
            ],
            "Tentatives de chargement (UL-4G)" => [
                'nombre' => $tenCharUl4g,
                'taux' => $tauxTenCharUl4g,
                'seuil' => '-',
            ],
            "Débit de chargement de données UL-4G" => [
                'nombre' => $debitCharUl4g,
                'taux' => $tauxDebitCharUl4g,
                'seuil' => $seuilsftp4g["Débit de chargement de données UL-4G"],
            ],
            "Connexion FTP UL-4G échouées" => [
                'nombre' => $ftpUl4gEchu,
                'taux' => $tauxFtpUl4gEchu,
                'seuil' => '-',
            ]

        ];


        // 🔸 En-têtes du tableau
        $tableFtp4G->addRow();
        $tableFtp4G->addCell(2500)->addText('FTP 4G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        // Boucle sur les services FTP 4G
        foreach ($servicesftp4g as $service => $data) {
            // Nettoyer les valeurs pour l'affichage
            $tauxAffiche = $data['taux'];
            $seuilAffiche = $data['seuil'] !== '-' ? $data['seuil'] : '-';
            
            // Vérifier la conformité en utilisant la fonction existante
            $conformite = $this->verifierConformite($tauxAffiche, $seuilAffiche);
            
            // Ajouter la ligne au tableau
            $tableFtp4G->addRow();
            $tableFtp4G->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp4G->addCell(2000)->addText($data['nombre'], ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp4G->addCell(2000)->addText($tauxAffiche, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp4G->addCell(2000)->addText($seuilAffiche, ['size' => 10], ['alignment' => Jc::CENTER]);
            
            // Définir la couleur en fonction de la conformité
            $color = '000000';
            if ($conformite === 'Conforme') {
                $color = '008000';
            } elseif ($conformite === 'Non conforme') {
                $color = 'FF0000';
            }
            
            $tableFtp4G->addCell(2000)->addText(
                $conformite, 
                ['size' => 10, 'color' => $color], 
                ['alignment' => Jc::CENTER]
            );
        }

        // Afficher la note pour le tableau FTP 4G si elle existe
        if (!empty($imagePaths['note_tableau_ftp_4g']) && trim($imagePaths['note_tableau_ftp_4g']) !== '') {
            $section->addTextBreak(2);
            $noteText = trim($imagePaths['note_tableau_ftp_4g']);
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]);
            }
        }

        $section->addTextBreak(2);

        // Graphique en camembert pour le taux d'échec DL-4G
        if (!empty($tauxFtpDl4gEchu) && $tauxFtpDl4gEchu !== '-') {
            $titreDl4g = "- Histogramme du taux d'échec de connexion FTP DL-4G";
            $this->addFtpPieChart(
                $section,
                str_replace(['%', ' '], '', $tauxFtpDl4gEchu),
                $titreDl4g,
                'FTP DL 4G'
            );
            $section->addTextBreak(2);
        }

        // Graphique en camembert pour le taux d'échec UL-4G
        if (!empty($tauxFtpUl4gEchu) && $tauxFtpUl4gEchu !== '-') {
            $titreUl4g = "- Histogramme du taux d'échec de connexion FTP UL-4G";
            $this->addFtpPieChart(
                $section,
                str_replace(['%', ' '], '', $tauxFtpUl4gEchu),
                $titreUl4g,
                'FTP UL 4G'
            );
            $section->addTextBreak(2);
        }
        $this->wordHelper->addFooter($section);
        $section->addPageBreak();
    }
}
