<?php

namespace App\Services;

use Exception;
use PhpOffice\PhpWord\PhpWord;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageVoixSmsService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Calcule et retourne les données de voix à partir des données extraites
     * 
     * @param array $voixData
     * @param array $data
     * @return array
     */
    public function getDonneesVoix($voixData, $data)
    {
        $seuilsArcepAppel = [
            "Zone 1" => [
                "Tentatives d'appels Voix" => "300",
                "Appels établis" => "-",
                "Taux de communications réussies" => "≥ 99 %",
                "Taux de blocage des appels" => "< 1 %",
                "Taux de coupure des appels" => "< 1 %",
                "MOS : Note requise" => "≥ 2,8",
            ],
            "Zone 2" => [
                "Tentatives d'appels Voix" => "150",
                "Appels établis" => "-",
                "Taux de communications réussies" => "≥ 99 %",
                "Taux de blocage des appels" => "< 1 %",
                "Taux de coupure des appels" => "< 1 %",
                "MOS : Note requise" => "≥ 2,8",
            ],
            "Zone 3" => [
                "Tentatives d'appels Voix" => "100",
                "Appels établis" => "-",
                "Taux de communications réussies" => "≥ 95 %",
                "Taux de blocage des appels" => "< 5 %",
                "Taux de coupure des appels" => "< 5 %",
                "MOS : Note requise" => "≥ 2,8",
            ],
        ];

        $typeZoneRaw = $data['data']['TYPE DE ZONE'] ?? '';
        $typeZone = ucfirst(strtolower(trim($typeZoneRaw)));
        $typeZone = str_replace('zone', 'Zone ', $typeZone);

        $seuils = $seuilsArcepAppel[$typeZone];

        $extractedVoixData = collect($voixData['data']);

        $mosTaux = $extractedVoixData->firstWhere('Service Voix', "MOS : Note requise")['Taux'] ?? '-';
        $nbrTentatives = (int) ($extractedVoixData->firstWhere('Service Voix', "Tentatives d’appels Voix")['Nombre']);
        $nbrEtablis = (int) ($extractedVoixData->firstWhere('Service Voix', "Appels établis")['Nombre']);
        $nbrCoupure = (int) ($extractedVoixData->firstWhere('Service Voix', "Taux de coupure des appels")['Nombre']);
        $nbrBlocage = max(0, $nbrTentatives - $nbrEtablis);
        $nbreReussie = max(0, $nbrEtablis - $nbrCoupure);


        $generatePercent = function ($value, $total = null) {
            if ($value === '-' || $value === null || $value === '' || $total === 0) {
                return '-';
            }
            return number_format(($value / $total) * 100, 2, ',', '') . ' %';
        };

        // Calcul des taux
        $tauxBlocage = $nbrTentatives > 0 ? $generatePercent($nbrBlocage, $nbrTentatives) : '';
        $tauxSucces = $nbrTentatives > 0 ? $generatePercent($nbreReussie, $nbrTentatives) : '';
        $tauxCoupure = $nbrCoupure > 0 ? $generatePercent($nbrCoupure, $nbrTentatives) : '';
        // dd($tauxBlocage, $tauxSucces,        $tauxCoupure);

        return [
            'Taux de communications réussies' => $tauxSucces,
            'Taux de blocage des appels' => $tauxBlocage,
            'Taux de coupure des appels' => $tauxCoupure,
            'MOS : Note requise' => $mosTaux,
        ];
    }

    /**
     * Calcule et retourne les données SMS à partir des données extraites
     * 
     * @param array $smsData
     * @param array $data
     * @return array
     */
    public function getDonneesSms($smsData, $data)
    {
        $extractedSmsData = collect($smsData['data'] ?? []);

        // Calcul des métriques SMS
        // Note: firstWhere cherche dans la clé "Tentatives d'envoi de SMS" pour trouver les valeurs
        $tentativesSmsItem = $extractedSmsData->firstWhere("Tentatives d'envoi de SMS", "Tentatives de SMS");
        $tentativesSms = $tentativesSmsItem ? (int) ($tentativesSmsItem['Nombre'] ?? 0) : 0;

        $smsReussisItem = $extractedSmsData->firstWhere("Tentatives d'envoi de SMS", "SMS envoyés et reçus avec succès dans un délai < 6 s");
        $smsReussis = $smsReussisItem ? (int) ($smsReussisItem['Nombre'] ?? 0) : 0;

        // Calcul du taux de réussite
        $tauxReussite = $tentativesSms > 0
            ? number_format(($smsReussis / $tentativesSms) * 100, 2, ',', '') . ' %'
            : '-';

        return [
            'Taux de succès d\'envoi et de réception des SMS dans un délai < 6 s' => $tauxReussite,
        ];
    }

    /**
     * Nettoie les fichiers temporaires des graphiques plus anciens qu'une heure
     */
    private function xmlSafe($text): string
    {
        return htmlspecialchars(
            strip_tags((string) $text),
            ENT_QUOTES | ENT_XML1,
            'UTF-8'
        );
    }

    public function cleanupTempCharts()
    {
        $tempDir = storage_path('app/temp_charts');
        if (file_exists($tempDir)) {
            $files = glob($tempDir . '/voice_chart_*.png');
            foreach ($files as $file) {
                // Supprimer uniquement les fichiers plus anciens que 1 heure
                if (filemtime($file) < time() - 3600) {
                    @unlink($file);
                }
            }
            Log::info("Nettoyage des fichiers temporaires des graphiques effectué");
        }
    }

    private function generateVoiceChart($numericValue, $metricType, $seuilsArcep = null)
    {
        try {
            Log::info("Génération du graphique pour $metricType avec la valeur: $numericValue");

            // Vérifier que la valeur est valide
            if (!is_numeric($numericValue)) {
                Log::error("Valeur non numérique pour $metricType: " . print_r($numericValue, true));
                return null;
            }

            // Mapper les types de métriques aux clés des seuils ARCEP
            $metricToSeuilMap = [
                'taux_reussite' => 'Taux de communications réussies',
                'taux_blocage' => 'Taux de blocage des appels',
                'taux_coupure' => 'Taux de coupure des appels',
                'mos' => 'MOS : Note requise',
                'sms_reussite' => 'Taux de SMS réussis < 6s'
            ];

            // Récupérer le libellé du seuil pour le titre
            $seuilLabel = null;
            $seuilValue = null;
            
            // Vérifier si c'est un SMS en cherchant la clé spécifique
            if ($seuilsArcep && is_array($seuilsArcep) && isset($seuilsArcep['Taux de SMS réussis < 6s'])) {
                $seuilLabel = 'Taux de SMS réussis < 6s';
                $seuilValue = $seuilsArcep[$seuilLabel];
                Log::info("Seuil SMS trouvé: {$seuilLabel} = " . print_r($seuilValue, true));
            } else {
                // Utiliser le mapping standard pour les autres types
                $seuilLabel = $metricToSeuilMap[$metricType] ?? null;
                if ($seuilLabel && isset($seuilsArcep[$seuilLabel])) {
            $seuilValue = $seuilsArcep[$seuilLabel];
                } elseif ($seuilsArcep && is_array($seuilsArcep) && !empty($seuilsArcep)) {
                    // Si la clé n'existe pas, prendre la première valeur disponible
                    $seuilValue = reset($seuilsArcep);
                    $seuilLabel = key($seuilsArcep);
                    $metricKey = isset($metricToSeuilMap[$metricType]) ? $metricToSeuilMap[$metricType] : 'N/A';
                    Log::warning("Clé {$metricKey} non trouvée, utilisation de la première valeur: {$seuilLabel}");
                }
            }
            
            if ($seuilValue === null) {
                $seuilsKeys = $seuilsArcep && is_array($seuilsArcep) ? array_keys($seuilsArcep) : [];
                Log::error("Seuil non trouvé pour {$metricType}. Seuils disponibles: " . print_r($seuilsKeys, true));
                return null;
            }
            
            // Convertir le seuil en valeur numérique
            if (is_string($seuilValue)) {
                // Nettoyer la valeur du seuil (supprimer les caractères non numériques sauf les opérateurs)
                $seuilClean = preg_replace('/[^0-9.,]/', '', str_replace(',', '.', $seuilValue));
                $seuilValue = (float) $seuilClean;
            } elseif (is_numeric($seuilValue)) {
                $seuilValue = (float) $seuilValue;
            } else {
                Log::error("Format de seuil invalide pour {$metricType}: " . print_r($seuilValue, true));
                return null;
            }
            
            Log::info("Seuil final pour {$metricType}: {$seuilValue} (depuis {$seuilLabel})");

            // Pour les taux de blocage et de coupure, on utilise la valeur absolue
            if (in_array($metricType, ['taux_blocage', 'taux_coupure'])) {
                $seuilValue = abs($seuilValue);
                $isGood = abs($numericValue) <= $seuilValue;
            } else {
                $isGood = $numericValue >= $seuilValue;
            }

            // Définir les couleurs uniformisées avec les graphiques de couverture
            $barColor = $isGood ? 'rgba(0, 176, 80, 0.8)' : 'rgba(255, 0, 0, 0.8)';
            $borderColor = $isGood ? 'rgba(0, 176, 80, 1)' : 'rgba(255, 0, 0, 1)';

            // Préparer les libellés pour le titre
            $labels = [
                'taux_reussite' => 'Taux de communications réussies',
                'taux_blocage' => 'Taux de blocage des appels',
                'taux_coupure' => 'Taux de coupure des appels',
                'mos' => 'MOS : Note requise',
                'sms_reussite' => 'Taux de succès d\'envoi et de réception des SMS'
            ][$metricType] ?? 'Valeur mesurée';

            // Préparer les datasets : une barre pour la valeur mesurée, une ligne pour le seuil
            // La barre a besoin d'un seul point, la ligne a besoin de deux points pour être horizontale
            $datasets = [
                [
                    'label' => $labels,
                    'type' => 'bar',
                    'data' => [$numericValue, null],  // Deux points : valeur mesurée, null pour le second
                    'backgroundColor' => [$barColor, 'rgba(0, 0, 0, 0)'],  // Transparent pour le second
                    'borderColor' => [$borderColor, 'rgba(0, 0, 0, 0)'],  // Transparent pour le second
                    'borderWidth' => 2
                ]
            ];

            // Ajouter la ligne de seuil ARCEP (ligne horizontale pointillée)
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

            // Déterminer les limites de l'axe Y
            $yAxisMax = $metricType === 'mos' ? 5 : 100;
            $yAxisStepSize = $metricType === 'mos' ? 0.5 : 25;
            $yAxisLabel = $metricType === 'mos' ? 'Score' : 'Pourcentage (%)';

            $chartConfig = [
                'type' => 'bar',
                'data' => [
                    'labels' => ['Valeur mesurée', ''],  // Deux labels : un pour la barre, un vide pour la ligne
                    'datasets' => $datasets
                ],
                'options' => [
                    'title' => [
                        'display' => true,
                        'text' => $labels,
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
                                    'max' => $yAxisMax,
                                    'min' => 0,
                                    'stepSize' => $yAxisStepSize,
                                    'fontSize' => 12
                                ],
                                'scaleLabel' => [
                                    'display' => true,
                                    'labelString' => $yAxisLabel,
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
                                    return value.toFixed(2) + "' . ($metricType === 'mos' ? '' : '%') . '"; 
                                } 
                                // Pas de label pour la ligne de seuil ou les valeurs null
                                return ""; 
                            }',
                            'filter' => 'function(context) {
                                // Afficher les labels uniquement pour les barres (datasetIndex === 0) et seulement si la valeur existe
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

            $chartConfigJson = json_encode($chartConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            // Réduire la largeur et la hauteur des graphiques voix
            $quickChartUrl = 'https://quickchart.io/chart?c=' . urlencode($chartConfigJson) . '&width=500&height=350&backgroundColor=white&f=png';

            // Création du répertoire s'il n'existe pas
            $tempDir = storage_path('app/temp_charts');
            if (!file_exists($tempDir)) {
                if (!mkdir($tempDir, 0755, true)) {
                    Log::error("Impossible de créer le répertoire: " . $tempDir);
                    return null;
                }
            }

            // Génération d'un nom de fichier unique
            $tempFile = $tempDir . '/voice_chart_' . $metricType . '_' . time() . '_' . rand(1000, 9999) . '.png';

            // Téléchargement de l'image avec un timeout plus long
            $context = stream_context_create([
                'http' => ['timeout' => 30], // 30 secondes de timeout
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
            ]);

            Log::info("Téléchargement du graphique depuis: " . $quickChartUrl);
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

            // Vérifier la taille de l'image
            if (strlen($imageData) < 100) { // Une image valide devrait faire plus de 100 octets
                Log::error("L'image générée est trop petite (seulement " . strlen($imageData) . " octets)");
                return null;
            }

            // Sauvegarder le fichier
            $bytesWritten = file_put_contents($tempFile, $imageData);
            if ($bytesWritten === false) {
                Log::error("Impossible d'écrire dans le fichier: " . $tempFile);
                return null;
            }

            // Vérifier que le fichier a bien été créé
            if (!file_exists($tempFile) || filesize($tempFile) === 0) {
                Log::error("Le fichier du graphique n'a pas été créé ou est vide: " . $tempFile);
                return null;
            }

            Log::info("Graphique généré avec succès pour {$metricType} : {$tempFile} (" . filesize($tempFile) . " octets)");
            return $tempFile;
        } catch (Exception $e) {
            Log::error("Erreur dans generateVoiceChart ({$metricType}): " . $e->getMessage());
            Log::error("StackTrace: " . $e->getTraceAsString());
            return null;
        }
    }
    private function addVoiceChart($section, $value, $metricType, $title, $seuilsArcep = null)
    {
        $section->addTextBreak(2);
        $section->addText(
            $title,
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::LEFT, 'spaceAfter' => 200]
        );

        // Nettoyer et convertir la valeur
        $numericValue = null;
        if (is_numeric($value)) {
            $numericValue = floatval($value);
        } elseif (is_string($value) && $value !== '-' && $value !== '') {
            // Nettoyer la chaîne : enlever espaces, virgules, % et convertir
            $cleanedValue = str_replace([' ', ',', '%'], ['', '.', ''], trim($value));
            if ($cleanedValue !== '' && is_numeric($cleanedValue)) {
                $numericValue = floatval($cleanedValue);
            }
        }

        // Vérifier que la valeur est valide
        if ($numericValue === null || !is_numeric($numericValue)) {
            Log::error("Valeur invalide pour le graphique {$metricType}: " . print_r($value, true));
            $section->addText(
                '(Erreur: valeur invalide pour le graphique)',
                ['name' => 'Arial', 'color' => 'FF0000'],
                ['alignment' => Jc::CENTER]
            );
            return;
        }

        // Générer le graphique avec les seuils ARCEP
        $chartFile = $this->generateVoiceChart($numericValue, $metricType, $seuilsArcep);

        if ($chartFile && file_exists($chartFile)) {
            try {
                
                usleep(500000); 

                $section->addImage($chartFile, [
                    'width' => 280,
                    'height' => 200,
                    'wrappingStyle' => 'inline',
                    'alignment' => Jc::CENTER,
                ]);
            } catch (Exception $e) {
                Log::error("Erreur lors de l'ajout du graphique: " . $e->getMessage());
                Log::error("StackTrace: " . $e->getTraceAsString());
                $section->addText(
                    '(Erreur de génération du graphique: ' . $e->getMessage() . ')',
                    ['name' => 'Arial', 'color' => 'FF0000'],
                    ['alignment' => Jc::CENTER]
                );
            }
        } else {
            Log::error("Le fichier du graphique n'a pas pu être généré ou n'existe pas: " . ($chartFile ?? 'null'));
            $section->addText(
                '(Erreur: impossible de générer le graphique)',
                ['name' => 'Arial', 'color' => 'FF0000'],
                ['alignment' => Jc::CENTER]
            );
        }
    }

    /**
     * Ajoute un graphique SMS avec deux barres (réussite et échec) et une ligne de seuil ARCEP
     */
    private function addSmsChart($section, $tauxReussite, $tauxEchec, $title, $seuilsArcep = null)
    {
        $section->addTextBreak(2);
        $section->addText(
            $title,
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::LEFT, 'spaceAfter' => 200]
        );

        // Vérifier que les valeurs sont valides
        if (!is_numeric($tauxReussite) || !is_numeric($tauxEchec)) {
            Log::error("Valeurs SMS invalides: réussite=" . print_r($tauxReussite, true) . ", échec=" . print_r($tauxEchec, true));
            $section->addText(
                '(Erreur: valeurs invalides pour le graphique SMS)',
                ['name' => 'Arial', 'color' => 'FF0000'],
                ['alignment' => Jc::CENTER]
            );
            return;
        }

        // Générer le graphique SMS
        $chartFile = $this->generateSmsChart($tauxReussite, $tauxEchec, $seuilsArcep);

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
                Log::error("Erreur lors de l'ajout du graphique SMS: " . $e->getMessage());
                Log::error("StackTrace: " . $e->getTraceAsString());
                $section->addText(
                    '(Erreur de génération du graphique SMS: ' . $e->getMessage() . ')',
                    ['name' => 'Arial', 'color' => 'FF0000'],
                    ['alignment' => Jc::CENTER]
                );
            }
        } else {
            Log::error("Le fichier du graphique SMS n'a pas pu être généré ou n'existe pas: " . ($chartFile ?? 'null'));
            $section->addText(
                '(Erreur: impossible de générer le graphique SMS)',
                ['name' => 'Arial', 'color' => 'FF0000'],
                ['alignment' => Jc::CENTER]
            );
        }
    }

    /**
     * Génère un graphique SMS avec deux barres (réussite et échec) et une ligne de seuil ARCEP
     */
    private function generateSmsChart($tauxReussite, $tauxEchec, $seuilsArcep = null)
    {
        try {
            Log::info("Génération du graphique SMS avec réussite: {$tauxReussite}%, échec: {$tauxEchec}%");

            // Vérifier que les valeurs sont valides
            if (!is_numeric($tauxReussite) || !is_numeric($tauxEchec)) {
                Log::error("Valeurs non numériques pour SMS: réussite=" . print_r($tauxReussite, true) . ", échec=" . print_r($tauxEchec, true));
                return null;
            }

            // Récupérer le seuil ARCEP pour SMS
            $seuilLabel = null;
            $seuilValue = null;
            
            if ($seuilsArcep && is_array($seuilsArcep) && isset($seuilsArcep['Taux de SMS réussis < 6s'])) {
                $seuilLabel = 'Taux de SMS réussis < 6s';
                $seuilValue = $seuilsArcep[$seuilLabel];
                Log::info("Seuil SMS trouvé: {$seuilLabel} = " . print_r($seuilValue, true));
            } else {
                Log::error("Seuil SMS non trouvé dans les seuils fournis");
                return null;
            }
            
            // Convertir le seuil en valeur numérique
            if (is_string($seuilValue)) {
                // Nettoyer la valeur du seuil (supprimer les caractères non numériques sauf les opérateurs)
                $seuilClean = preg_replace('/[^0-9.,]/', '', str_replace(',', '.', $seuilValue));
                $seuilValue = (float) $seuilClean;
            } elseif (is_numeric($seuilValue)) {
                $seuilValue = (float) $seuilValue;
            } else {
                Log::error("Format de seuil invalide pour SMS: " . print_r($seuilValue, true));
                return null;
            }
            
            Log::info("Seuil final pour SMS: {$seuilValue} (depuis {$seuilLabel})");

            // Couleurs pour les barres
            // Barre de réussite : toujours verte (peu importe la conformité)
            $barReussiteColor = 'rgba(0, 176, 80, 0.8)';
            $barReussiteBorder = 'rgba(0, 176, 80, 1)';
            
            // Barre d'échec : toujours rouge
            $barEchecColor = 'rgba(255, 0, 0, 0.8)';
            $barEchecBorder = 'rgba(255, 0, 0, 1)';

            // Préparer les datasets : deux barres (échec en premier, puis réussite) et une ligne pour le seuil
            // Ordre : Échec d'abord, puis Réussite
            $datasets = [
                [
                    'label' => 'Taux d\'échec',
                    'type' => 'bar',
                    'data' => [$tauxEchec, null],  // Échec pour le premier label, null pour le second
                    'backgroundColor' => [$barEchecColor, 'rgba(0, 0, 0, 0)'],  // Transparent pour le second
                    'borderColor' => [$barEchecBorder, 'rgba(0, 0, 0, 0)'],  // Transparent pour le second
                    'borderWidth' => 2
                ],
                [
                    'label' => 'Taux de réussite',
                    'type' => 'bar',
                    'data' => [null, $tauxReussite],  // null pour le premier, réussite pour le second
                    'backgroundColor' => ['rgba(0, 0, 0, 0)', $barReussiteColor],  // Transparent pour le premier
                    'borderColor' => ['rgba(0, 0, 0, 0)', $barReussiteBorder],  // Transparent pour le premier
                    'borderWidth' => 2
                ]
            ];

            // Ajouter la ligne de seuil ARCEP (ligne horizontale pointillée)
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

            $chartConfig = [
                'type' => 'bar',
                'data' => [
                    'labels' => ['Taux d\'échec', 'Taux de réussite'],  // Échec en premier, puis réussite
                    'datasets' => $datasets
                ],
                'options' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Taux de succès d\'envoi et de réception des SMS',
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
                            'formatter' => 'function(value, context) { 
                                // Afficher les labels uniquement pour les barres (datasetIndex 0 et 1) et seulement si la valeur existe
                                if ((context.datasetIndex === 0 || context.datasetIndex === 1) && value !== null && value !== undefined) { 
                                    return value.toFixed(2) + "%"; 
                                } 
                                // Pas de label pour la ligne de seuil ou les valeurs null
                                return ""; 
                            }',
                            'filter' => 'function(context) {
                                // Afficher les labels uniquement pour les barres (datasetIndex 0 et 1) et seulement si la valeur existe
                                if (context.datasetIndex === 0 || context.datasetIndex === 1) {
                                    var value = context.chart.data.datasets[context.datasetIndex].data[context.dataIndex];
                                    return value !== null && value !== undefined;
                                }
                                return false;
                            }'
                        ]
                    ]
                ]
            ];

            $chartConfigJson = json_encode($chartConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            // Dimensions réduites pour uniformiser avec les autres graphiques
            $quickChartUrl = 'https://quickchart.io/chart?c=' . urlencode($chartConfigJson) . '&width=500&height=350&backgroundColor=white&f=png';

            Log::info("URL QuickChart SMS: " . $quickChartUrl);

            // Création du répertoire s'il n'existe pas
            $tempDir = storage_path('app/temp_charts');
            if (!file_exists($tempDir)) {
                if (!mkdir($tempDir, 0755, true)) {
                    Log::error("Impossible de créer le répertoire: " . $tempDir);
                    return null;
                }
            }

            // Génération d'un nom de fichier unique
            $tempFile = $tempDir . '/sms_chart_' . time() . '_' . rand(1000, 9999) . '.png';

            // Téléchargement de l'image avec un timeout plus long
            $context = stream_context_create([
                'http' => ['timeout' => 30], // 30 secondes de timeout
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
            ]);

            Log::info("Téléchargement du graphique SMS depuis: " . $quickChartUrl);
            $imageData = @file_get_contents($quickChartUrl, false, $context);

            if ($imageData === false) {
                $error = error_get_last();
                Log::error("Erreur HTTP QuickChart pour SMS: " . print_r($error, true));
                return null;
            }

            // Vérifier que c'est bien une image
            if (strpos($imageData, '{') === 0 || strpos($imageData, '<!DOCTYPE html>') === 0) {
                Log::error("Réponse non-image reçue de QuickChart pour SMS: " . substr($imageData, 0, 500));
                return null;
            }

            // Vérifier la taille de l'image
            if (strlen($imageData) < 100) { // Une image valide devrait faire plus de 100 octets
                Log::error("L'image générée est trop petite (seulement " . strlen($imageData) . " octets)");
                return null;
            }

            // Sauvegarder le fichier
            $bytesWritten = file_put_contents($tempFile, $imageData);
            if ($bytesWritten === false) {
                Log::error("Impossible d'écrire dans le fichier: " . $tempFile);
                return null;
            }

            // Vérifier que le fichier a bien été créé
            if (!file_exists($tempFile) || filesize($tempFile) === 0) {
                Log::error("Le fichier du graphique SMS n'a pas été créé ou est vide: " . $tempFile);
                return null;
            }

            Log::info("Graphique SMS généré avec succès : {$tempFile} (" . filesize($tempFile) . " octets)");
            return $tempFile;
        } catch (Exception $e) {
            Log::error("Erreur dans generateSmsChart: " . $e->getMessage());
            Log::error("StackTrace: " . $e->getTraceAsString());
            return null;
        }
    }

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

    public function pageResultatsServicesVoixSms($phpWord, $voixData, $smsData, $data, $imagePaths = [])
    {

        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);
        $this->wordHelper->addStandardHeader($section);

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
            '- Tableau des résultats du service Voix',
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

        $seuilsArcepAppel = [
            "Zone 1" => [
                "Tentatives d’appels Voix" => "300",
                "Appels établis" => "-",
                "Taux de communications réussies" => "≥ 99 %",
                "Taux de blocage des appels" => "< 1 %",
                "Taux de coupure des appels" => "< 1 %",
                "MOS : Note requise" => "≥ 2,8",
            ],
            "Zone 2" => [
                "Tentatives d’appels Voix" => "150",
                "Appels établis" => "-",
                "Taux de communications réussies" => "≥ 99 %",
                "Taux de blocage des appels" => "< 1 %",
                "Taux de coupure des appels" => "< 1 %",
                "MOS : Note requise" => "≥ 2,8",
            ],
            "Zone 3" => [
                "Tentatives d’appels Voix" => "100",
                "Appels établis" => "-",
                "Taux de communications réussies" => "≥ 95 %",
                "Taux de blocage des appels" => "< 5 %",
                "Taux de coupure des appels" => "< 5 %",
                "MOS : Note requise" => "≥ 2,8",
            ],
        ];

        $typeZoneRaw = $data['data']['TYPE DE ZONE'] ?? '';
        $typeZone = ucfirst(strtolower(trim($typeZoneRaw)));
        $typeZone = str_replace('zone', 'Zone ', $typeZone);

        $seuils = $seuilsArcepAppel[$typeZone];

        $extractedVoixData = collect($voixData['data']);
        $mosTaux = $extractedVoixData->firstWhere('Service Voix', "MOS : Note requise")['Taux'] ?? '-';
        $nbrTentatives = (int) ($extractedVoixData->firstWhere('Service Voix', "Tentatives d’appels Voix")['Nombre']);
        $nbrEtablis = (int) ($extractedVoixData->firstWhere('Service Voix', "Appels établis")['Nombre']);
        $nbrCoupure = (int) ($extractedVoixData->firstWhere('Service Voix', "Taux de coupure des appels")['Nombre']);
        $nbrBlocage = max(0, $nbrTentatives - $nbrEtablis);
        $nbreReussie = max(0, $nbrEtablis - $nbrCoupure);


        $generatePercent = function ($value, $total = null) {
            if ($value === '-' || $value === null || $value === '' || $total === 0) {
                return '-';
            }
            return number_format(($value / $total) * 100, 2, ',', '') . ' %';
        };

        // Calcul des taux
        $tauxBlocage = $nbrTentatives > 0 ? $generatePercent($nbrBlocage, $nbrTentatives) : '-';
        $tauxSucces = $nbrTentatives > 0 ? $generatePercent($nbreReussie, $nbrTentatives) : '-';
        $tauxCoupure = $nbrCoupure > 0 ? $generatePercent($nbrCoupure, $nbrTentatives) : '-';

        // Tableau final avec Nombre et Taux/Valeur
        $servicesVoix = [
            "Tentatives d’appels Voix" => [
                'nombre' => $nbrTentatives,
                'taux' => '-',
                'seuil' => $seuils["Tentatives d’appels Voix"] ?? '-',
            ],
            "Taux de blocage des appels" => [
                'nombre' => $nbrBlocage,
                'taux' => $tauxBlocage,
                'seuil' => $seuils["Taux de blocage des appels"] ?? '-',
            ],
            "Appels établis" => [
                'nombre' => $nbrEtablis,
                'taux' => '-',
                'seuil' => $seuils["Appels établis"] ?? '-',
            ],
            "Taux de communications réussies" => [
                'nombre' => $nbreReussie,
                'taux' => $tauxSucces,
                'seuil' => $seuils["Taux de communications réussies"] ?? '-',
            ],
            "Taux de coupure des appels" => [
                'nombre' => $nbrCoupure,
                'taux' => $tauxCoupure,
                'seuil' => $seuils["Taux de coupure des appels"] ?? '-',
            ],
            "MOS : Note requise" => [
                'nombre' => '-',
                'taux' => $mosTaux,
                'seuil' => $seuils["MOS : Note requise"] ?? '-',
            ],
        ];

        // En-têtes
        $table->addRow();
        $table->addCell(2500)->addText('Service Voix', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);


        foreach ($servicesVoix as $label => $values) {
            try {
                $row = $table->addRow();
                $nombre = is_numeric($values['nombre']) ? (string) $values['nombre'] : (string) $values['nombre'];
                $taux = (string) $values['taux'];
                $seuil = htmlspecialchars((string) ($values['seuil'] ?? '-'), ENT_QUOTES | ENT_HTML5);
                $conformite = $this->verifierConformite($taux === '-' ? $nombre : $taux, $seuil);
                $styleConformite = ['size' => 10, 'color' => ($conformite === "Conforme" ? '00AA00' : 'FF0000')];

                // Ajouter les cellules une par une avec gestion d'erreur
                $row->addCell(2500)->addText(htmlspecialchars($label, ENT_QUOTES | ENT_HTML5), ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($taux, $styleConformite, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($conformite, $styleConformite, ['size' => 10], ['alignment' => Jc::CENTER]);
            } catch (Exception $e) {
                Log::error('Erreur lors de l\'ajout d\'une ligne au tableau', [
                    'label' => $label,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                continue;
            }
        }
        $section->addTextBreak(1);
      
        $this->addVoiceChart($section, $tauxSucces, 'taux_reussite', '- Taux de communications réussies (appels réussis)', $seuils);
        $this->addVoiceChart($section, $tauxBlocage, 'taux_blocage', '- Taux de blocage des appels', $seuils);
        $this->addVoiceChart($section, $tauxCoupure, 'taux_coupure', '- Taux de coupure des appels', $seuils);
        $this->addVoiceChart($section, $mosTaux, 'mos', '- Note moyenne de MOS', $seuils);

       
        if (!empty($imagePaths['note_tableau_voix']) && trim($imagePaths['note_tableau_voix']) !== '') {
            $section->addTextBreak(2);
            $noteText = trim($imagePaths['note_tableau_voix']);
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT]);
            }
        }

        $section->addTextBreak(3);


        //SERVICE SMS
        $section->addText(
            '5.2.2 Service SMS',
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 720]]
        );
        $section->addTextBreak(1);


        $section->addText(
            '- Tableau des résultats du service SMS',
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
        // Définition des seuils ARCEP pour les SMS
        $seuilsArcepSms = [
            "Zone 1" => [
                "Tentatives d'envoi de SMS" => "300",
                "Taux de SMS réussis < 6s" => "99%",
            ],
            "Zone 2" => [
                "Tentatives d'envoi de SMS" => "150",
                "Taux de SMS réussis < 6s" => "99%",
            ],
            "Zone 3" => [
                "Tentatives d'envoi de SMS" => "100",
                "Taux de SMS réussis < 6s" => "99%",
            ],
        ];

        // Récupération du type de zone
        $typeZoneRawSms = $data['data']['TYPE DE ZONE'] ?? '';
        $typeZoneSms = ucfirst(strtolower(trim($typeZoneRawSms)));
        $typeZoneSms = str_replace('zone', 'Zone ', $typeZoneSms);
        $seuilsSms = $seuilsArcepSms[$typeZoneSms];

        // Récupération des données SMS
        $extractedSmsData = collect($smsData['data']);


        // Calcul des métriques SMS
        $tentativesSms = (int) ($extractedSmsData
            ->firstWhere("Tentatives d'envoi de SMS", "Tentatives de SMS")['Nombre']);

        $smsReussis = (int) ($extractedSmsData
            ->firstWhere("Tentatives d'envoi de SMS", "SMS envoyés et reçus avec succès dans un délai < 6 s")['Nombre']);

        $smsEchoues = max(0, $tentativesSms - $smsReussis);

        // Calcul des taux
        $tauxReussite = $tentativesSms > 0 ? number_format(($smsReussis / $tentativesSms) * 100, 2, ',', '') . ' %' : '-';
        $tauxEchec = $tentativesSms > 0 ? number_format(($smsEchoues / $tentativesSms) * 100, 2, ',', '') . ' %' : '-';


        // Préparation des données pour le tableau
        $servicesSms = [
            "Tentatives d'envoi de SMS" => [
                'nombre' => $tentativesSms,
                'taux' => '-',
                'seuil' => $seuilsSms["Tentatives d'envoi de SMS"] ?? '-',
            ],
            "SMS reçus avec succès < 6s" => [
                'nombre' => $smsReussis,
                'taux' => $tauxReussite,
                'seuil' => $seuilsSms["Taux de SMS réussis < 6s"] ?? '-',
            ],
            "SMS échoués" => [
                'nombre' => $smsEchoues,
                'taux' => $tauxEchec,
                'seuil' => '-',
            ],
        ];

        // En-têtes du tableau
        $tableSms->addRow();
        $tableSms->addCell(2500)->addText('Service SMS', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableSms->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableSms->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableSms->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableSms->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        // Remplissage des données du tableau
        foreach ($servicesSms as $label => $values) {
            try {
                $row = $tableSms->addRow();
                $nombre = is_numeric($values['nombre']) ? (string) $values['nombre'] : (string) $values['nombre'];
                $taux = (string) $values['taux'];
                $seuil = htmlspecialchars((string) ($values['seuil'] ?? '-'), ENT_QUOTES | ENT_HTML5);


                if ($label === "SMS reçus avec succès < 6s") {

                    $conformite = $this->verifierConformite($taux, $seuil);
                } else {
                    $conformite = '-';
                }

                $styleConformite = ['size' => 10, 'color' => ($conformite === "Conforme" ? '00AA00' : ($conformite === "Non conforme" ? 'FF0000' : '000000'))];

                // Ajout des cellules
                $row->addCell(2500)->addText(htmlspecialchars($label, ENT_QUOTES | ENT_HTML5), ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($taux, $styleConformite, ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($conformite, $styleConformite, ['alignment' => Jc::CENTER]);
            } catch (Exception $e) {
                Log::error('Erreur lors de l\'ajout d\'une ligne au tableau SMS', [
                    'label' => $label,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                continue;
            }
        }

        $section->addTextBreak(2);

        // Afficher la note pour le tableau SMS si elle existe
        if (!empty($imagePaths['note_tableau_sms']) && trim($imagePaths['note_tableau_sms']) !== '') {
            $section->addTextBreak(1);
            $noteText = trim($imagePaths['note_tableau_sms']);
            $noteLines = explode("\n", $noteText);
            foreach ($noteLines as $index => $line) {
                if ($index > 0) {
                    $section->addTextBreak(1);
                }
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 10, 'italic' => true], ['alignment' => Jc::LEFT]);
            }
            $section->addTextBreak(1);
        }

      
        $tauxReussiteNumeric = null;
        $tauxEchecNumeric = null;
        
        if ($tauxReussite !== '-' && $tauxReussite !== '' && $tauxReussite !== null) {
            // Nettoyer la valeur : enlever les espaces, virgules, % et convertir
            $cleanedValue = str_replace([' ', ',', '%'], ['', '.', ''], trim($tauxReussite));
            if ($cleanedValue !== '' && is_numeric($cleanedValue)) {
                $tauxReussiteNumeric = floatval($cleanedValue);
                Log::info("Valeur SMS réussite nettoyée: {$tauxReussite} -> {$tauxReussiteNumeric}");
            }
        }
        
        if ($tauxEchec !== '-' && $tauxEchec !== '' && $tauxEchec !== null) {
            // Nettoyer la valeur : enlever les espaces, virgules, % et convertir
            $cleanedValue = str_replace([' ', ',', '%'], ['', '.', ''], trim($tauxEchec));
            if ($cleanedValue !== '' && is_numeric($cleanedValue)) {
                $tauxEchecNumeric = floatval($cleanedValue);
                Log::info("Valeur SMS échec nettoyée: {$tauxEchec} -> {$tauxEchecNumeric}");
            }
        }

        // Vérifier que les valeurs sont valides avant de générer le graphique
        if ($tauxReussiteNumeric !== null && is_numeric($tauxReussiteNumeric) && $tauxReussiteNumeric >= 0) {
            // Générer le graphique SMS avec réussite et échec
            $this->addSmsChart(
                $section,
                $tauxReussiteNumeric,
                $tauxEchecNumeric ?? 0,
                $this->xmlSafe('- Taux de SMS reçus avec succès et échecs dans un délai < 6 secondes'),
                $seuilsSms  // Passer les seuils SMS de la zone
            );
        } else {
            Log::warning("Impossible de générer le graphique SMS : valeur invalide ou manquante (réussite: {$tauxReussite})");
            $section->addText(
                '(Graphique SMS non disponible: données manquantes)',
                ['name' => 'Arial', 'color' => 'FF0000', 'italic' => true],
                ['alignment' => Jc::CENTER]
        );
        }

        // Pied de page
        $this->wordHelper->addFooter($section);
    }
}
