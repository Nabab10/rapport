<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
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


        $taux2GStr = $couvertureData['data']['2G']['Taux de couverture'] ?? '---';
        $taux2G = is_string($taux2GStr) ? floatval(str_replace('%', '', $taux2GStr)) : 0;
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

        $section->addTextBreak(2);
        $section->addText('- Tableau du taux de couverture 3G', ['bold' => true, 'size' => 11, 'name' => 'Arial']);
        $section->addTextBreak(1);

        $table3G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        $taux3GStr = $couvertureData['data']['3G']['Taux de couverture'] ?? '---';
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

        $section->addTextBreak(2);
        $section->addText('- Tableau du taux de couverture 4G', ['bold' => true, 'size' => 11, 'name' => 'Arial']);
        $section->addTextBreak(1);


        $table4G = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        $taux4GStr = $couvertureData['data']['4G']['Taux de couverture'] ?? '---';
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

        $section->addTextBreak(2);
        $section->addText('- Tableau du taux de couverture 4G (800 MHz)', ['bold' => true, 'size' => 11, 'name' => 'Arial']);
        $section->addTextBreak(1);

        $table4G_800 = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);
      

        $taux4G_800Str = $couvertureData['data']['4G 800']['Taux de couverture'] ?? '---';
    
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
        $section->addTextBreak(3);;

       
        $this->wordHelper->addFooter($section);
    }

}
