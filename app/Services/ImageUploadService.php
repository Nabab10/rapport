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
            'graphique_2g',
            'graphique_3g',
            'graphique_4g',
            'graphique_4g_800',
            'histo_voix_reussi',
            'histo_voix_blocage',
            'histo_voix_coupure',
            'histo_voix_mos',
            'histo_sms_succes',
            'histo_3g_reussi',
            'histo_3g_echec',
            'histo_3g_ftp_dl',
            'histo_3g_ftp_ul',
            'histo_4g_reussi',
            'histo_4g_echec',
            'histo_4g_ftp_dl',
            'histo_4g_ftp_ul',
        ];

        $imagePaths = [];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $path = $request->file($field)->store('images', 'public');
                $imagePaths[$field] = storage_path('app/public/' . $path);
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
