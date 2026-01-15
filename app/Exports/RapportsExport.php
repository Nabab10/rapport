<?php


namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RapportsExport implements FromCollection, WithHeadings
{
    protected $rapports;

    public function __construct($rapports)
    {
        $this->rapports = $rapports;
    }

    public function collection()
    {
        return $this->rapports->map(function($rapport) {
            return [
                'Nom Original' => $rapport->original_name,
                'Fichier Word' => $rapport->file_word,
                'Créé le' => $rapport->created_at->format('d/m/Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return ['Nom Original', 'Fichier Word', 'Date de Création'];
    }
}
