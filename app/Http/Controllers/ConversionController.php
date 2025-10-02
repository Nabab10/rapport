<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Table;

class ConversionController extends Controller
{
    public function index()
    {
        return view('conversion.index');
    }

    public function upload(Request $request)
    {
        // Valider le fichier Excel
        $request->validate([
            'excel_file' => 'required|file|mimes:xls,xlsx',
        ]);

        $file = $request->file('excel_file');

        // Créer le document Word
        $phpWord = new PhpWord();

        // --- PAGE DE GARDE ---
        $this->addCoverPage($phpWord);

        // --- CONTENU DU RAPPORT ---
        $this->addReportContent($phpWord, $file);

        // --- SAUVEGARDE ET TELECHARGEMENT ---
        $fileName = 'Rapport_Campagne.docx';
        $filePath = storage_path("app/public/$fileName");
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filePath);

        return response()->download($filePath);
    }

    /**
     * Page de garde
     */
    private function addCoverPage($phpWord)
    {
        $section = $phpWord->addSection();

        // Logo en haut à gauche
        $section->addImage(storage_path('app/public/delcom.png'), [
            'width' => 120,
            'height' => 60,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT,
            'marginTop' => 0,
            'marginLeft' => 0,
        ]);

        $section->addTextBreak(5);

        // Titre principal
        $section->addText(
            "RAPPORT DE CAMPAGNE DE MESURES DE CONTRÔLES DE LA COUVERTURE ET DE LA QUALITÉ DE SERVICE DE RÉSEAUX MOBILES POUR LE TOGBA DE ABOMEY-CALAVI",
            ['bold' => true, 'size' => 16, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(2);

        // Sous-titre (opérateur)
        $section->addText(
            "MOOV AFRICA BENIN (MAB)",
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(5);

        // Date
        $section->addText(
            "JUILLET 2025",
            ['size' => 12, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );
    }

    /**
     * Contenu principal du rapport
     */
    private function addReportContent($phpWord, $excelFile)
    {
        $section = $phpWord->addSection();

        // Exemple : titre de section
        $section->addText(
            "Détails des mesures et contrôles",
            ['bold' => true, 'size' => 14, 'name' => 'Arial'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT]
        );

        $section->addTextBreak(1);

        // Exemple de tableau simple
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '999999',
            'cellMargin' => 50
        ]);

        // En-tête du tableau
        $table->addRow();
        $table->addCell(4000)->addText("Station");
        $table->addCell(3000)->addText("Paramètre");
        $table->addCell(3000)->addText("Valeur");

        // Exemple de données (tu peux les récupérer depuis Excel)
        $table->addRow();
        $table->addCell(4000)->addText("Abomey-Calavi");
        $table->addCell(3000)->addText("Couverture");
        $table->addCell(3000)->addText("95%");

        $table->addRow();
        $table->addCell(4000)->addText("Abomey-Calavi");
        $table->addCell(3000)->addText("Qualité de service");
        $table->addCell(3000)->addText("Bonne");

        // Ici tu peux ajouter d'autres fonctions pour générer plus de sections
        // $this->addGraphs($phpWord);
        // $this->addSummary($phpWord);
    }

 
}
