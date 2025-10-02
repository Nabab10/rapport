<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Style\Table;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ConversionController extends Controller
{
    public function index()
    {
        return view('conversion.index');
    }

    public function upload(Request $request)
    {
        // Validation du fichier Excel
        $request->validate([
            'excel_file' => 'required|file|mimes:xls,xlsx',
        ]);

        $file = $request->file('excel_file');


        // Lire le fichier Excel
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $data = [];

        // Parcours des lignes du fichier Excel
        foreach ($sheet->getRowIterator() as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(true);

            $cells = [];
            foreach ($cellIterator as $cell) {
                $cells[] = $cell->getValue();
            }

            // Vérifie qu’on a au moins 2 colonnes
            if (count($cells) >= 2) {
                $key = trim(strtoupper($cells[0]));
                $value = $cells[1];
                $data[$key] = $value;
            }
        }
        // dd($data);

        // Conversion des dates Excel
        if (!empty($data['DATE DEBUT'])) {
            $data['DATE DEBUT'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($data['DATE DEBUT'])->format('d/m/Y');
        }
        if (!empty($data['DATE FIN'])) {
            $data['DATE FIN'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($data['DATE FIN'])->format('d/m/Y');
        }

        // Créer le document Word
        $phpWord = new PhpWord();
        $this->pageGarde($phpWord, $data);


        // Générer nom de fichier dynamique
        $client = strtoupper($data['CLIENT'] ?? 'Client');
        $arr = strtoupper($data['ARRONDISSEMENT'] ?? 'Arrondissement');
        $comm = strtoupper($data['COMMUNE'] ?? 'Commune');
        $dep = strtoupper($data['DEPARTEMENT'] ?? 'Département');

        // Supprimer caractères interdits dans un nom de fichier
        $clean = fn($string) => preg_replace('/[\/\\\:\*\?"<>\|]/', '', $string);
        $fileName = "RAPPORT {$clean($client)} {$clean($arr)} {$clean($comm)} {$clean($dep)}.docx";
        $filePath = storage_path("app/public/$fileName");

        // Sauvegarde du fichier Word
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filePath);

        return response()->download($filePath);
    }

    /**
     * Page de garde
     */
    private function pageGarde($phpWord, $data)
    {
        // Section pleine page
        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1200,
            'marginRight' => 1200,
        ]);

        // Logo
        $section->addImage(storage_path('app/public/delcom.png'), [
            'width' => 120,
            'height' => 60,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT,
        ]);

        $section->addTextBreak(10);

        // Titre principal
        $titre = "RAPPORT DE CAMPAGNE DE MESURES DE CONTRÔLES DE COUVERTURE 
ET DE LA QUALITÉ DE SERVICE DE RÉSEAUX MOBILES POUR";
        $section->addText(
            strtoupper($titre),
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(2);

        // Arrondissement, Commune et Département
        $arrondissement = $data['ARRONDISSEMENT'] ?? '';
        $commune = $data['COMMUNE'] ?? '';
        $departement = $data['DEPARTEMENT'] ?? '';
        $section->addText(
            strtoupper("$arrondissement - $commune ($departement)"),
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(8);

        // Client en bleu
        $client = $data['CLIENT'] ?? '';
        $section->addText(
            strtoupper($client),
            ['bold' => true, 'size' => 18, 'name' => 'Arial', 'color' => '0000FF'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(10);

        $dateDebut = $data['DATE DEBUT'] ?? date('d/m/Y');

        // Créer un objet DateTime en précisant le format
        $dateObj = \DateTime::createFromFormat('d/m/Y', $dateDebut);
        if ($dateObj) {
            setlocale(LC_TIME, 'fr_FR.UTF-8', 'fra');
            $moisAnnee = strftime('%B %Y', $dateObj->getTimestamp()); // "juillet 2025"
        } else {
            $moisAnnee = '';
        }


        $section->addText(
            strtoupper($moisAnnee),
            ['bold' => true, 'size' => 12, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        // Footer fixe
        $this->addFooter($section);
    }


    /**
     * Pied de page
     */
    private function addFooter($section)
    {
        $footer = $section->addFooter();

        // Ligne 1 : adresse
        $footer->addText(
            "Ouèdo, Cité Béthel, Villa 24K – Abomey-Calavi / Tél. : (00229) 01 94 69 45 55",
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        // Ligne 2 : site web + email
        $footer->addText(
            "https://delcomgroup-tech.com / E-mail : infos@delcomgroup-tech.com",
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        // Ligne 3 : agrément
        $footer->addText(
            "AGREMENT N°2022-254/ARCEP/PT/SE/DJPC/DAR/DCT/GU",
            ['size' => 9, 'name' => 'Arial', 'bold' => true],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );
    }
}
