<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    /**
     * Upload toutes les images et retourne les chemins
     */
    public function uploadImages(Request $request): array
    {
        $imageFields = [
            'cartographie_zone',
            'cartographie_points',
            'niveau_champ_2g',
            'niveau_champ_3g',
            'niveau_champ_4g',
            'niveau_champ_4g_800',
        ];

        $imagePaths = [];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $path = $request->file($field)->store('images', 'public');
                $imagePaths[$field] = storage_path('app/public/' . $path);
            }
        }

        // Récupérer les notes pour les niveaux de champ
        $noteFields = [
            'note_niveau_champ_2g',
            'note_niveau_champ_3g',
            'note_niveau_champ_4g',
            'note_niveau_champ_4g_800',
        ];

        foreach ($noteFields as $noteField) {
            if ($request->has($noteField) && !empty($request->input($noteField))) {
                $imagePaths[$noteField] = $request->input($noteField);
            }
        }

        // Récupérer les notes pour les tableaux de résultats
        $tableNotesFields = [
            'note_tableau_voix',
            'note_tableau_sms',
            'note_tableau_http_web_3g',
            'note_tableau_ftp_3g',
            'note_tableau_http_web_4g',
            'note_tableau_ftp_4g',
        ];

        foreach ($tableNotesFields as $noteField) {
            if ($request->has($noteField) && !empty(trim($request->input($noteField, '')))) {
                $imagePaths[$noteField] = $request->input($noteField);
            }
        }

        return $imagePaths;
    }

    /**
     * Supprime une image
     */
    public function deleteImage(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }

    /**
     * Supprime plusieurs images
     */
    public function deleteImages(array $paths): void
    {
        foreach ($paths as $path) {
            $this->deleteImage($path);
        }
    }
}
