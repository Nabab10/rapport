<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageDataService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère les résultats Data
     */
    public function pageResultatsServiceData($phpWord, $data3G, $ftp3GData, $data4G, $ftp4GData, $imagePaths)
    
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

        // 🔹 Création du tableau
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


        foreach ($data3G as $row) {

            $serviceKey = null;
            foreach ($row as $key => $value) {
                if (stripos($key, '3G') !== false) {
                    $serviceKey = $key;
                    break;
                }
            }

            $service = htmlspecialchars(strip_tags((string) ($row[$serviceKey] ?? '-')));
            $nombre = htmlspecialchars(strip_tags((string) ($row['Nombre'] ?? '-')));
            $taux = htmlspecialchars(strip_tags((string) ($row['Taux/Valeur'] ?? '-')));
            $seuil = htmlspecialchars(strip_tags((string) ($row['Seuil ARCEP'] ?? '-')));

            // Gestion conformité (array ou string)
            $confRaw = $row['Conformité'] ?? '-';
            if (is_array($confRaw)) {
                $confRaw = implode(', ', $confRaw);
            }
            $conf = htmlspecialchars(strip_tags((string) $confRaw));

            // Couleur
            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };

            // Ajout de la ligne dans le tableau
            $table->addRow();
            $table->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }
        $section->addTextBreak(2);
        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux de connexions à internet réussies en 3G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_3g_reussi']) && file_exists($imagePaths['histo_3g_reussi'])) {
            $section->addImage($imagePaths['histo_3g_reussi'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);
        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux de connexions à internet échouées en 3G",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_3g_echec']) && file_exists($imagePaths['histo_3g_echec'])) {
            $section->addImage($imagePaths['histo_3g_echec'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        // Sous-sous-titre (Niveau 4) - Indentation 1080 twips
        $section->addText(
            '5.3.1.2 FTP 3G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1080]]
        );
        $section->addTextBreak(1);

        // --------------------------------------------------------------
        // 🔸 Tableau des résultats de FTP 3G
        // --------------------------------------------------------------
        // Titre du tableau (Niveau 5) - Indentation 1440 twips
        $section->addText(
            'Tableau des résultats de FTP 3G',
            ['bold' => true, 'size' => 11, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1440]]
        );
        $section->addTextBreak(1);

        // 🔹 Création du tableau
        $tableFtp3G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        // 🔸 En-têtes du tableau FTP 3G
        $tableFtp3G->addRow();
        $tableFtp3G->addCell(2500)->addText('FTP 3G ', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp3G->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);


        foreach ($ftp3GData as $row) {

            $serviceKey = null;
            foreach ($row as $key => $value) {
                if (stripos($key, 'ftp') !== false && stripos($key, '3g') !== false) {
                    $serviceKey = $key;
                    break;
                }
            }

            $service = htmlspecialchars(strip_tags((string) ($row[$serviceKey] ?? '-')));
            $nombre = htmlspecialchars(strip_tags((string) ($row['Nombre'] ?? '-')));
            $taux = htmlspecialchars(strip_tags((string) ($row['Taux/Valeur'] ?? '-')));
            $seuil = htmlspecialchars(strip_tags((string) ($row['Seuil ARCEP'] ?? '-')));


            $confRaw = $row['Conformité'] ?? '-';
            if (is_array($confRaw)) {
                $confRaw = implode(', ', $confRaw);
            }
            $conf = htmlspecialchars(strip_tags((string) $confRaw));

            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };


            $tableFtp3G->addRow();
            $tableFtp3G->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp3G->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp3G->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp3G->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp3G->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }


        $section->addTextBreak(2);

        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux d’échec de connexion FTP DL-3G",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_3g_ftp_dl']) && file_exists($imagePaths['histo_3g_ftp_dl'])) {
            $section->addImage($imagePaths['histo_3g_ftp_dl'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);

        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux d’échec de connexion FTP UL-3G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_3g_ftp_ul']) && file_exists($imagePaths['histo_3g_ftp_ul'])) {
            $section->addImage($imagePaths['histo_3g_ftp_ul'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);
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

        // 🔸 En-têtes du tableau
        $tableHttpWeb4G->addRow();
        $tableHttpWeb4G->addCell(2500)->addText('HTTP WEB 4G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableHttpWeb4G->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        // 🔸 Boucle sur données HTTP WEB 4G lues depuis Excel
        foreach ($data4G as $row) {
            $service = htmlspecialchars(strip_tags((string) ($row['HTTP WEB 4G '] ?? '-')));
            $nombre = htmlspecialchars(strip_tags((string) ($row['Nombre'] ?? '-')));
            $taux = htmlspecialchars(strip_tags((string) ($row['Taux/Valeur'] ?? '-')));
            $seuil = htmlspecialchars(strip_tags((string) ($row['Seuil ARCEP'] ?? '-')));

            $confRaw = $row['Conformité'] ?? '-';
            if (is_array($confRaw)) {
                $confRaw = implode(', ', $confRaw);
            }
            $conf = htmlspecialchars(strip_tags((string) $confRaw));

            $tableHttpWeb4G->addRow();
            $tableHttpWeb4G->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableHttpWeb4G->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableHttpWeb4G->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableHttpWeb4G->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);

            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };
            $tableHttpWeb4G->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);
        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux de connexion à internet échouées en 4G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_4g_echec']) && file_exists($imagePaths['histo_4g_echec'])) {
            $section->addImage($imagePaths['histo_4g_echec'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }


        $section->addTextBreak(2);
        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux de connexion à internet réussies en 4G",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_4g_reussi']) && file_exists($imagePaths['histo_4g_reussi'])) {
            $section->addImage($imagePaths['histo_4g_reussi'], [
                'width' => 200,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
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

        // 🔸 En-têtes du tableau
        $tableFtp4G->addRow();
        $tableFtp4G->addCell(2500)->addText('FTP 4G', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $tableFtp4G->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        // 🔸 Boucle sur les vraies données FTP 4G lues depuis Excel
        foreach ($ftp4GData as $row) {
            $service = htmlspecialchars(strip_tags((string) ($row['FTP 4G'] ?? '-')));
            $nombre = htmlspecialchars(strip_tags((string) ($row['Nombre'] ?? '-')));
            $taux = htmlspecialchars(strip_tags((string) ($row['Taux/Valeur'] ?? '-')));
            $seuil = htmlspecialchars(strip_tags((string) ($row['Seuil ARCEP'] ?? '-')));

            $confRaw = $row['Conformité'] ?? '-';
            if (is_array($confRaw)) {
                $confRaw = implode(', ', $confRaw);
            }
            $conf = htmlspecialchars(strip_tags((string) $confRaw));

            $tableFtp4G->addRow();
            $tableFtp4G->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp4G->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp4G->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $tableFtp4G->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);

            $color = match (strtolower($conf)) {
                'conforme' => '008000',
                'non conforme' => 'FF0000',
                default => '000000'
            };
            $tableFtp4G->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);

        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux d’échec de connexion FTP DL-4G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_4g_ftp_dl']) && file_exists($imagePaths['histo_4g_ftp_dl'])) {
            $section->addImage($imagePaths['histo_4g_ftp_dl'], [
                'width' => 200,

                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $section->addTextBreak(2);

        // --- Ajout du titre pour l'histogramme ---
        $section->addText(
            "Histogramme du taux d’échec de connexion FTP UL-4G ",
            ['bold' => true, 'size' => 12],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        );

        // --- Vérification et insertion de l'image uploadée ---
        if (!empty($imagePaths['histo_4g_ftp_ul']) && file_exists($imagePaths['histo_4g_ftp_ul'])) {
            $section->addImage($imagePaths['histo_4g_ftp_ul'], [
                'width' => 200,

                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        }

        $this->wordHelper->addFooter($section);
    }
}
