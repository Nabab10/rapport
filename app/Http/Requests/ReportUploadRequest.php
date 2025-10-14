<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportUploadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'excel_file' => 'required|file|mimes:xls,xlsx',
            'cartographie_zone' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'cartographie_points' => 'required|image|mimes:jpg,jpeg,png|max:10240',

            'niveau_champ_2g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'niveau_champ_3g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'niveau_champ_4g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'niveau_champ_4g_800' => 'required|image|mimes:jpg,jpeg,png|max:10240',

            'graphique_2g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'graphique_3g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'graphique_4g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'graphique_4g_800' => 'required|image|mimes:jpg,jpeg,png|max:10240',

            // Histogrammes Service Voix
            'histo_voix_reussi' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'histo_voix_blocage' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'histo_voix_coupure' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'histo_voix_mos' => 'required|image|mimes:jpg,jpeg,png|max:10240',

            // Histogramme Service SMS
            'histo_sms_succes' => 'required|image|mimes:jpg,jpeg,png|max:10240',

            // Histogrammes HTTP WEB 3G
            'histo_3g_reussi' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'histo_3g_echec' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'histo_3g_ftp_dl' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'histo_3g_ftp_ul' => 'required|image|mimes:jpg,jpeg,png|max:10240',

            // Histogrammes HTTP WEB 4G
            'histo_4g_echec' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'histo_4g_reussi' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'histo_4g_ftp_dl' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'histo_4g_ftp_ul' => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'excel_file.required' => 'Le fichier Excel est requis.',
            'excel_file.file' => 'Le fichier Excel doit être un fichier valide.',
            'excel_file.mimes' => 'Le fichier Excel doit être au format .xls ou .xlsx.',

            'cartographie_zone.image' => 'La cartographie de la zone doit être une image.',
            'cartographie_zone.required' => "L'image de cartographie de la zone est obligatoire.",
            'cartographie_zone.mimes' => 'La cartographie de la zone doit être au format JPG, JPEG ou PNG.',
            'cartographie_zone.max' => "L'image de la cartographie de la zone ne doit pas dépasser 10 Mo.",

            'cartographie_points.required' => "L'image de cartographie avec les points est obligatoire",
            'cartographie_points.image' => 'La cartographie avec points statiques doit être une image.',
            'cartographie_points.mimes' => 'La cartographie avec points statiques doit être au format JPG, JPEG ou PNG.',
            'cartographie_points.max' => 'La cartographie avec points statiques ne doit pas dépasser 10 Mo.',

            '*.image' => 'Le fichier doit être une image.',
            '*.mimes' => 'Le fichier doit être au format JPG, JPEG ou PNG.',
            '*.max' => 'Le fichier ne doit pas dépasser 10 Mo.',
            '*.required' => 'Ce fichier est obligatoire.',
        ];
    }
}
