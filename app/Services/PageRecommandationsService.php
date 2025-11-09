<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageRecommandationsService
{
    protected $wordHelper;
    protected $pageKpis;

    public function __construct(WordHelperService $wordHelper, PageKpisService $pageKpis)
    {
        $this->wordHelper = $wordHelper;
        $this->pageKpis = $pageKpis;
    }

    /**
     * Génère les recommandations
     */
    public function pageRecommandations($phpWord, $recommandationsData, $couvertureData, $voixData, $smsData, $data3G, $ftp3GData, $data4G, $ftp4GData, $data)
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

        // Titre principal
        $section->addText(
            "VI. Recommandations",
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT]
        );
        $section->addTextBreak(2);

        // Création du tableau avec largeur totale définie (9000 comme les autres tableaux)
        $table = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'width' => 9000,
            'unit' => TblWidth::TWIP,
            'alignment' => JcTable::CENTER,
        ]);

        // Calculer les conformités par service
        $conformitesParService = $this->pageKpis->getConformitesParService(
            $couvertureData, $voixData, $smsData, $data3G, $ftp3GData, $data4G, $ftp4GData, $data
        );

        // En-têtes
        $table->addRow();
        $headerStyle = ['bold' => true, 'name' => 'Arial', 'size' => 10];
        $cellCenter = ['valign' => 'center'];
        $center = ['alignment' => Jc::CENTER];
        
        $table->addCell(1600, $cellCenter)->addText("Services", $headerStyle, $center);
        $table->addCell(1300, $cellCenter)->addText("Nombre de KPIs ARCEP", $headerStyle, $center);
        $table->addCell(1300, $cellCenter)->addText("Nombre de KPIs conformes", $headerStyle, $center);
        $table->addCell(4800, ['valign' => 'top'])->addText("Recommandations", $headerStyle, $center);

        // Contenu - boucler sur les données
        foreach ($recommandationsData as $row) {
            $table->addRow();
            
            // Service
            $service = htmlspecialchars($row['service'] ?? '-', ENT_QUOTES, 'UTF-8');
            $table->addCell(1600, $cellCenter)->addText($service, ['name' => 'Arial', 'size' => 10], ['alignment' => Jc::LEFT]);
            
            // Nombre de KPIs ARCEP
            $kpisArcep = htmlspecialchars((string)($row['kpis_arcep'] ?? '-'), ENT_QUOTES, 'UTF-8');
            $table->addCell(1300, $cellCenter)->addText($kpisArcep, ['name' => 'Arial', 'size' => 10], $center);
            
            // Nombre de KPIs conformes (calculé depuis les données KPI)
            $serviceKey = $row['service'] ?? '';
            $nbConformes = $conformitesParService[$serviceKey]['conformes'] ?? 0;
            $nbConformesFormatted = str_pad((string)$nbConformes, 2, '0', STR_PAD_LEFT); // Format "03" au lieu de "3"
            $table->addCell(1300, $cellCenter)->addText($nbConformesFormatted, ['name' => 'Arial', 'size' => 10], $center);
            
            // Recommandations (gérer les sauts de ligne)
            $recommandation = $row['recommandation'] ?? $row['recommandations'] ?? '-';
            $cellRecommandation = $table->addCell(4800, ['valign' => 'top']);
            
            if ($recommandation !== '-' && !empty(trim($recommandation))) {
                // Nettoyer et diviser par lignes (avant htmlspecialchars pour préserver les \n)
                $recommandation = trim($recommandation);
                $lines = explode("\n", $recommandation);
                
                // Ajouter chaque ligne avec un saut de ligne si nécessaire
                foreach ($lines as $index => $line) { 
                    $line = trim($line);
                    if (!empty($line)) {
                        if ($index > 0) {
                            $cellRecommandation->addTextBreak(1);
                        }
                        // Nettoyer chaque ligne individuellement
                        $lineClean = htmlspecialchars($line, ENT_QUOTES, 'UTF-8');
                        $cellRecommandation->addText($lineClean, ['name' => 'Arial', 'size' => 10], ['alignment' => Jc::LEFT]);
                    }
                }
            } else {
                $cellRecommandation->addText("-", ['name' => 'Arial', 'size' => 10], ['alignment' => Jc::LEFT]);
            }
        }
        
        $section->addTextBreak(2);
        $this->wordHelper->addFooter($section);
    }
}
