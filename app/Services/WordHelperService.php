<?php

namespace App\Services;

use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class WordHelperService
{
    /**
     * Crée une section standard avec marges
     */
    public function createStandardSection($phpWord)
    {
        return $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);
    }

    /**
     * Ajoute un en-tête standard avec logo et pagination
     */
    public function addStandardHeader($section): void
    {
        $header = $section->addHeader();
        $headerTable = $header->addTable([
            'width' => 9500,
            'unit' => TblWidth::TWIP,
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
        ]);
        $headerTable->addRow();

        // Logo
        $cellLogo = $headerTable->addCell(7000, [
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
        ]);

        $logoPath = storage_path('app/public/delcom.png');
        if (file_exists($logoPath)) {
            $cellLogo->addImage($logoPath, [
                'width' => 110,
                'alignment' => Jc::LEFT,
                'wrappingStyle' => 'inline',
                'ratio' => true,
            ]);
        }

        // Pagination
        $cellPage = $headerTable->addCell(2500, [
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
        ]);
        $cellPage->addPreserveText(
            '{PAGE}',
            ['size' => 12, 'name' => 'Calibri'],
            ['alignment' => Jc::RIGHT]
        );
    }

    /**
     * Ajoute un pied de page standard
     */
    public function addFooter($section): void
    {
        $footer = $section->addFooter();

        // Bordure supérieure
        $footer->addText('', [], [
            'borderTopSize' => 12,
            'borderTopColor' => '000000',
        ]);

        $footer->addTextBreak(1);

        $footer->addText(
            'DELCOM GROUP TECHNOLOGY SARL / RC : RB/COT/22 B 5018 / IFU : 3202204357894',
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => Jc::CENTER]
        );

        $footer->addText(
            'https://delcomgroup-tech.com / E-mail : infos@delcomgroup-tech.com',
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => Jc::CENTER]
        );

        $footer->addText(
            'AGREMENT N°2022-254/ARCEP/PT/SE/DJPC/DAR/DCT/GU',
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => Jc::CENTER]
        );
    }


    /**
     * Crée un tableau standard avec en-têtes
     */
    public function createTable($section, array $headers, array $widths = [])
    {
        $table = $section->addTable([
            'borderSize' => 12,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        $table->addRow();
        foreach ($headers as $index => $header) {
            $width = $widths[$index] ?? 2000;
            $table->addCell($width)->addText(
                $header,
                ['bold' => true, 'size' => 10],
                ['alignment' => Jc::CENTER]
            );
        }

        return $table;
    }

    /**
     * Nettoie les données pour affichage
     */
    public function cleanData($data): string
    {
        if (is_array($data)) {
            $data = implode(', ', $data);
        }
        return htmlspecialchars(strip_tags((string) $data));
    }

    /**
     * Retourne la couleur selon la conformité
     */
    public function getConformityColor(string $conformity): string
    {
        return match (strtolower($conformity)) {
            'conforme' => '008000',
            'non conforme' => 'FF0000',
            default => '000000'
        };
    }

    /**
     * Ajoute une image ou un placeholder
     */
    public function addImageOrPlaceholder($section, ?string $imagePath, int $width = 200): void
    {
        if (!empty($imagePath) && file_exists($imagePath)) {
            $section->addImage($imagePath, [
                'width' => $width,
                'wrappingStyle' => 'inline',
                'alignment' => Jc::CENTER,
            ]);
        } else {
            $section->addText(
                '(Image manquante)',
                ['name' => 'Arial', 'italic' => true, 'color' => '808080'],
                ['alignment' => Jc::CENTER]
            );
        }
    }

    /**
     * Ajoute un titre avec indentation
     */
    public function addTitle($section, string $text, int $indent, int $size = 12): void
    {
        $section->addText(
            $text,
            ['bold' => true, 'size' => $size, 'name' => 'Arial'],
            ['alignment' => Jc::LEFT, 'indentation' => ['left' => $indent]]
        );
    }
}
