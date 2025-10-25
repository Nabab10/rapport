<?php

namespace App\Services;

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
            "Tentatives d’appels Voix" => ['nombre' => $nbrTentatives, 'taux' => '-'],
            "Taux de blocage des appels" => ['nombre' => $nbrBlocage, 'taux' => $tauxBlocage],
            "Appels établis" => ['nombre' => $nbrEtablis, 'taux' => '-'],
            "Taux de communications réussies" => ['nombre' => $nbreReussie, 'taux' => $tauxSucces],
            "Taux de coupure des appels" => ['nombre' => $nbrCoupure, 'taux' => $tauxCoupure],
            "MOS : Note requise" => ['nombre' => '-', 'taux' => $mosTaux],
        ];

        // En-têtes
        $table->addRow();
        $table->addCell(2500)->addText('Service Voix', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        $table->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);


        foreach ($servicesVoix as $label => $values) {
            $seuil = $seuils[$label] ?? '-';
            $nombre = $values['nombre'];
            $taux = $values['taux'];
            $table->addRow();
            $table->addCell(2500)->addText($label, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText('-', ['size' => 10], ['alignment' => Jc::CENTER]);
        }



        // $section->addTextBreak(2);
        // $section->addText(
        //     "Histogramme du taux de communications réussies (appels réussis)",
        //     ['bold' => true, 'size' => 12],
        //     ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        // );

        // // --- Vérification et insertion de l'image uploadée ---
        // if (!empty($imagePaths['histo_voix_reussi']) && file_exists($imagePaths['histo_voix_reussi'])) {
        //     $section->addImage($imagePaths['histo_voix_reussi'], [
        //         'width' => 200,
        //         'wrappingStyle' => 'inline',
        //         'alignment' => Jc::CENTER,
        //     ]);
        // } else {
        //     $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        // }

        // $section->addTextBreak(2);
        // // --- Histogramme du taux de blocage des appels ---
        // $section->addText(
        //     "Histogramme du taux de blocage des appels ",
        //     ['bold' => true, 'size' => 12],
        //     ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        // );
        // // --- Vérification et insertion de l'image uploadée ---
        // if (!empty($imagePaths['histo_voix_blocage']) && file_exists($imagePaths['histo_voix_blocage'])) {
        //     $section->addImage($imagePaths['histo_voix_blocage'], [
        //         'width' => 200,
        //         'wrappingStyle' => 'inline',
        //         'alignment' => Jc::CENTER,
        //     ]);
        // } else {
        //     $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        // }

        // $section->addTextBreak(2);
        // // --- Histogramme du taux de coupure des appels  ---
        // $section->addText(
        //     "Histogramme du taux de coupure des appels  ",
        //     ['bold' => true, 'size' => 12],
        //     ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        // );
        // // --- Vérification et insertion de l'image uploadée ---
        // if (!empty($imagePaths['histo_voix_coupure']) && file_exists($imagePaths['histo_voix_coupure'])) {
        //     $section->addImage($imagePaths['histo_voix_coupure'], [
        //         'width' => 200,
        //         'wrappingStyle' => 'inline',
        //         'alignment' => Jc::CENTER,
        //     ]);
        // } else {
        //     $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        // }
        // $section->addTextBreak(2);
        // // --- Histogramme du taux de coupure MOS  ---
        // $section->addText(
        //     "Histogramme de la note moyenne de MOS  ",
        //     ['bold' => true, 'size' => 12],
        //     ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        // );
        // // --- Vérification et insertion de l'image uploadée ---
        // if (!empty($imagePaths['histo_voix_mos']) && file_exists($imagePaths['histo_voix_mos'])) {
        //     $section->addImage($imagePaths['histo_voix_mos'], [
        //         'width' => 200,
        //         'wrappingStyle' => 'inline',
        //         'alignment' => Jc::CENTER,
        //     ]);
        // } else {
        //     $section->addText('(Image manquante)', ['name' => 'Arial'], ['alignment' => Jc::CENTER]);
        // }

        // $section->addTextBreak(3);

        // // Sous-titre (Niveau 3) - Indentation 720 twips
        // $section->addText(
        //     '5.2.2 Service SMS',
        //     ['bold' => true, 'size' => 12, 'name' => 'Arial'],
        //     ['alignment' => Jc::LEFT, 'indentation' => ['left' => 720]]
        // );
        // $section->addTextBreak(1);

        // // Titre du tableau (Niveau 4) - Indentation 1080 twips
        // $section->addText(
        //     'Tableau des résultats du service SMS',
        //     ['bold' => true, 'size' => 11, 'name' => 'Arial'],
        //     ['alignment' => Jc::LEFT, 'indentation' => ['left' => 1080]]
        // );
        // $section->addTextBreak(1);

        // //   🔹 Tableau SMS
        // $tableSms = $section->addTable([
        //     'borderSize' => 12,
        //     'borderColor' => '000000',
        //     'cellMargin' => 80,
        // ]);

        // //   En-têtes
        // $tableSms->addRow();
        // $tableSms->addCell(2500)->addText('Service SMS', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        // $tableSms->addCell(2000)->addText('Nombre', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        // $tableSms->addCell(2000)->addText('Taux/Valeur', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        // $tableSms->addCell(2000)->addText('Seuil ARCEP', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);
        // $tableSms->addCell(2000)->addText('Conformité', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER]);

        // foreach ($smsData as $row) {
        //     $service = htmlspecialchars(strip_tags((string) $row['Service SMS']));
        //     $nombre = htmlspecialchars(strip_tags((string) $row['Nombre']));
        //     $taux = htmlspecialchars(strip_tags((string) $row['Taux/Valeur']));
        //     $seuil = htmlspecialchars(strip_tags((string) $row['Seuil ARCEP']));
        //     $conf = htmlspecialchars(strip_tags((string) $row['Conformité']));

        //     $color = match (strtolower($conf)) {
        //         'conforme' => '008000',
        //         'non conforme' => 'FF0000',
        //         default => '000000'
        //     };

        //     $tableSms->addRow();
        //     $tableSms->addCell(2500)->addText($service, ['size' => 10], ['alignment' => Jc::CENTER]);
        //     $tableSms->addCell(2000)->addText($nombre, ['size' => 10], ['alignment' => Jc::CENTER]);
        //     $tableSms->addCell(2000)->addText($taux, ['size' => 10], ['alignment' => Jc::CENTER]);
        //     $tableSms->addCell(2000)->addText($seuil, ['size' => 10], ['alignment' => Jc::CENTER]);
        //     $tableSms->addCell(2000)->addText($conf, ['size' => 10, 'color' => $color], ['alignment' => Jc::CENTER]);
        // }

        // $section->addTextBreak(2);

        // // --- Ajout du titre pour l'histogramme ---
        // $section->addText(
        //     "Histogramme du taux de succès d’envoi et de réception des SMS dans un délai inférieur à 6 s",
        //     ['bold' => true, 'size' => 12],
        //     ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
        // );


        // // $section->addTextBreak(2);

        // if (!empty($imagePaths['histo_sms_succes']) && file_exists($imagePaths['histo_sms_succes'])) {


        //     $section->addImage(
        //         $imagePaths['histo_sms_succes'],
        //         [
        //             'width' => 200,
        //             'alignment' => Jc::CENTER,
        //             'wrappingStyle' => 'inline'
        //         ]
        //     );
        // } else {

        //     $section->addText(
        //         '(Histogramme SMS non disponible)',
        //         ['italic' => true, 'color' => '808080', 'size' => 10],
        //         ['alignment' => Jc::CENTER]
        //     );
        // }

        // Pied de page
        $this->wordHelper->addFooter($section);
    }
}
