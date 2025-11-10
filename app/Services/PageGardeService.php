<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class PageGardeService
{
    protected $wordHelper;

    public function __construct(WordHelperService $wordHelper)
    {
        $this->wordHelper = $wordHelper;
    }

    /**
     * Génère la page de garde
     */
    public function pageGarde($phpWord, $data)
    
    {
        // Section pour la page de garde uniquement
        $section = $phpWord->addSection([
            'marginTop' => 0,
            'marginBottom' => 0,
            'marginLeft' => 0,
            'marginRight' => 0,
            'differentFirstPageHeaderFooter' => true,
        ]);

        // IMAGE DE FOND
        $section->addImage(
            storage_path('app/public/garde.png'),
            [
                'width' => 595,
                'height' => 842,
                'positioning' => 'absolute',
                'posHorizontal' => \PhpOffice\PhpWord\Style\Image::POSITION_HORIZONTAL_LEFT,
                'posVertical' => \PhpOffice\PhpWord\Style\Image::POSITION_VERTICAL_TOP,
                'wrappingStyle' => 'behind',
                'keepAspectRatio' => true,
            ]
        );

        // Contenu
        $section->addTextBreak(20);
        $arrondissement = $data['data']['ARRONDISSEMENT'] ?? '';
        $commune = $data['data']['COMMUNE'] ?? '';
        $departement = $data['data']['DEPARTEMENT'] ?? '';
        $client = $data['data']['CLIENT'] ?? '';
        $dateDebut = $data['data']['DATE DEBUT'] ?? date('d/m/Y');

        // Titre complet
        $titre = 'RAPPORT DE CAMPAGNE DE MESURES DE CONTRÔLES DE COUVERTURE ' .
            'ET DE LA QUALITÉ DE SERVICE DE RÉSEAUX MOBILES POUR ' .
            "$arrondissement - $commune ($departement)";

        // Tableau du titre qui prend 100% de la largeur
        $titleTable = $section->addTable([
            'width' => 100 * 50, // 100%
            'unit' => TblWidth::PERCENT,
            'alignment' => JcTable::CENTER,
        ]);

        $titleTable->addRow(1200);

        // Cellule du titre qui prend aussi 100%
        $titleCell = $titleTable->addCell(100 * 50, [
            'bgColor' => '1F2C56',
            'valign' => 'center',
        ]);

        $titleCell->addText(
            strtoupper($titre),
            ['bold' => true, 'size' => 18, 'name' => 'Calibri', 'color' => 'FFD700'],
            ['alignment' => Jc::CENTER]
        );

        $section->addTextBreak(8);
        $section->addText(
            strtoupper($client),
            ['bold' => true, 'size' => 22, 'name' => 'Calibri', 'color' => '0000FF'],
            ['alignment' => Jc::CENTER]
        );
        $section->addTextBreak(10);

        $dateObj = \DateTime::createFromFormat('d/m/Y', $dateDebut);
        setlocale(LC_TIME, 'fr_FR.UTF-8', 'fra');
        $moisAnnee = $dateObj ? strftime('%B %Y', $dateObj->getTimestamp()) : '';
        $section->addText(
            strtoupper($moisAnnee),
            ['bold' => true, 'size' => 16, 'name' => 'Calibri'],
            ['alignment' => Jc::CENTER]
        );
    }
}
