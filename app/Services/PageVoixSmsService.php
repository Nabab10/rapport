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
     * Génère les résultats Voix et SMS
     */

    private function verifierConformite($value, $seuil)
    {
        if ($seuil === "-" || $value === "-") {
            return "-";
        }

        $valueNumeric = floatval(str_replace([' ', ',', '%'], ['', '.', ''], $value));
        $seuilNumeric = floatval(str_replace([' ', ',', '%'], ['', '.', ''], $seuil));

        if (strpos($seuil, "≥") !== false) {
            return $valueNumeric >= $seuilNumeric ? "Conforme" : "Non conforme";
        }

        if (strpos($seuil, "<") !== false) {
            return $valueNumeric < $seuilNumeric ? "Conforme" : "Non conforme";
        }

        // Seuil numérique simple (ex: tentatives >= X)
        return $valueNumeric >= $seuilNumeric ? "Conforme" : "Non conforme";
    }

    public function pageResultatsServicesVoixSms($phpWord, $voixData, $smsData, $imagePaths, $data)
    {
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

        // Cellule gauche : logo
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


        $seuilsArcep = [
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
        $seuils = $seuilsArcep[$typeZone];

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

        // Remplacer la boucle foreach par ceci :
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
                $row->addCell(2000)->addText($taux,$styleConformite,  ['size' => 10], ['alignment' => Jc::CENTER]);
                $row->addCell(2000)->addText($seuil,  ['size' => 10], ['alignment' => Jc::CENTER]);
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
        // Generate and add charts for voice metrics with ARCEP thresholds
        $this->addVoiceChart($section, $tauxSucces, 'taux_reussite', '- Taux de communications réussies (appels réussis)', $seuils);
        $this->addVoiceChart($section, $tauxBlocage, 'taux_blocage', '- Taux de blocage des appels', $seuils);
        $this->addVoiceChart($section, $tauxCoupure, 'taux_coupure', '- Taux de coupure des appels', $seuils);
        $this->addVoiceChart($section, $mosTaux, 'mos', '- Note moyenne de MOS', $seuils);

        $section->addTextBreak(3);
        // Pied de page
        $this->wordHelper->addFooter($section);
    }

    /**
     * Generate and add a voice metric chart to the document
     */
    private function addVoiceChart($section, $value, $metricType, $title, $seuilsArcep = null)
    {
        $section->addTextBreak(2);
        $section->addText(
            $title,
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::LEFT, 'spaceAfter' => 200]
        );

        // Nettoyer et convertir la valeur
        $numericValue = is_numeric($value) 
            ? floatval($value) 
            : floatval(str_replace([' ', ',', '%'], ['', '.', ''], $value));
        
        // Générer le graphique avec les seuils ARCEP
        $chartFile = $this->generateVoiceChart($numericValue, $metricType, $seuilsArcep);

        if ($chartFile && file_exists($chartFile)) {
            try {
                // Ajouter un délai pour s'assurer que le fichier est complètement écrit
                usleep(500000); // 0.5 seconde de délai

                $section->addImage($chartFile, [
                    'width' => 300,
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
     * Nettoie les fichiers temporaires des graphiques plus anciens qu'une heure
     */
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
        }}

    /**
     * Generate a voice metric chart using QuickChart
     */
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
                'mos' => 'MOS : Note requise'
            ];
        
            // Définir les seuils par défaut (au cas où les seuils ARCEP ne sont pas fournis)
            $defaultThresholds = [
                'taux_reussite' => 95,
                'taux_blocage' => 2,
                'taux_coupure' => 2,
                'mos' => 3.6
            ];
        
            // Récupérer le libellé du seuil pour le titre
            $seuilLabel = $metricToSeuilMap[$metricType] ?? '';
        
            // Extraire la valeur numérique du seuil ARCEP
            $seuilValue = $seuilsArcep[$seuilLabel] ?? $defaultThresholds[$metricType] ?? 0;
            if (is_string($seuilValue)) {
                // Nettoyer la valeur du seuil (supprimer les caractères non numériques)
                $seuilValue = (float) preg_replace('/[^0-9.,]/', '', str_replace(',', '.', $seuilValue));
            }
        
            // Pour les taux de blocage et de coupure, on utilise la valeur absolue
            if (in_array($metricType, ['taux_blocage', 'taux_coupure'])) {
                $seuilValue = abs($seuilValue);
                $isGood = abs($numericValue) <= $seuilValue;
            } else {
                $isGood = $numericValue >= $seuilValue;
            }

            // Définir les couleurs en fonction de la conformité
            $barColor = $isGood ? 'rgba(0, 200, 0, 0.8)' : 'rgba(255, 0, 0, 0.8)';
            $borderColor = $isGood ? 'rgba(0, 150, 0, 0.8)' : 'rgba(200, 0, 0, 0.8)';
            $seuilBarColor = 'rgba(169, 169, 169, 0.8)';
            $seuilBorderColor = 'rgba(105, 105, 105, 0.8)';
            
            // Préparer le texte de conformité
            $conformiteTexte = $isGood ? 'Conforme' : 'Non conforme';
            $conformiteCouleur = $isGood ? '#00C800' : '#FF0000';

            // Préparer les libellés
            $labels = [
                'taux_reussite' => 'Taux de réussite (%)',
                'taux_blocage' => 'Taux de blocage (%)',
                'taux_coupure' => 'Taux de coupure (%)',
                'mos' => 'Score MOS'
            ][$metricType];

            // Formater le seuil pour l'affichage
            $seuilAffichage = '';
            if (in_array($metricType, ['taux_blocage', 'taux_coupure'])) {
                $seuilAffichage = "< " . number_format($seuilValue, 1) . "%";
            } elseif ($metricType === 'taux_reussite') {
                $seuilAffichage = "≥ " . number_format($seuilValue, 1) . "%";
            } else { // MOS
                $seuilAffichage = "≥ " . number_format($seuilValue, 1);
            }

            $chartConfig = [
                'type' => 'bar',
                'data' => [
                    'labels' => [
                        $seuilAffichage,
                        'Valeur mesurée\n(' . $conformiteTexte . ')'
                    ],
                    'datasets' => [
                        [
                            'label' => $conformiteTexte,
                            'data' => [$seuilValue, $numericValue],
                            'backgroundColor' => [$seuilBarColor, $barColor],
                            'borderColor' => [$seuilBorderColor, $borderColor],
                            'borderWidth' => 1
                        ]
                    ]
                ],
                'options' => [
                    'title' => [
                        'display' => true,
                        'text' => $labels . ' - Comparaison avec le seuil ARCEP',
                        'fontSize' => 16
                    ],
                    'legend' => [
                        'display' => true,
                        'labels' => [
                            'fontColor' => $conformiteCouleur,
                            'fontSize' => 12,
                            'usePointStyle' => true,
                            'generateLabels' => 'function(chart) {
                                return [{
                                    text: "' . $conformiteTexte . '",
                                    fillStyle: "' . $barColor . '",
                                    strokeStyle: "' . $borderColor . '",
                                    lineWidth: 1,
                                    hidden: false,
                                    lineCap: "butt"
                                }];
                            }'
                        ]
                    ],
                    'tooltips' => [
                        'callbacks' => [
                            'label' => 'function(tooltipItem, data) {
                                return data.datasets[tooltipItem.datasetIndex].label + ": " + tooltipItem.yLabel + 
                                       (data.labels[tooltipItem.index] === "Seuil ARCEP" ? " (Seuil)" : 
                                       (data.datasets[tooltipItem.datasetIndex].data[tooltipItem.index] >= ' . $seuilValue . ' ? 
                                       " (Conforme)" : " (Non conforme)"));
                            }'
                        ]
                    ],
                    'scales' => [
                        'yAxes' => [
                            [
                                'ticks' => [
                                    'beginAtZero' => true,
                                    'max' => $metricType === 'mos' ? 5 : 100,
                                    'stepSize' => $metricType === 'mos' ? 0.5 : 10,
                                    'fontSize' => 12
                                ],
                                'scaleLabel' => [
                                    'display' => true,
                                    'labelString' => $metricType === 'mos' ? 'Score' : 'Pourcentage (%)',
                                    'fontSize' => 12
                                ]
                            ]
                        ],
                        'xAxes' => [
                            [
                                'ticks' => [
                                    'fontSize' => 12
                                ]
                            ]
                        ]
                    ]
                ]
            ];

            $chartConfigJson = json_encode($chartConfig);
            $quickChartUrl = 'https://quickchart.io/chart?c=' . urlencode($chartConfigJson) . '&width=800&height=500&backgroundColor=white';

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
}
