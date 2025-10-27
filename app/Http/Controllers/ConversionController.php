<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Rapport;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use App\Services\ExcelDataService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\ImageUploadService;
use App\Services\RapportWordService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Calculation\Calculation;

class ConversionController extends Controller
{
    protected $excelDataService;
    protected $imageUploadService;
    protected $rapportWordService;

    public function __construct(
        ExcelDataService $excelDataService,
        ImageUploadService $imageUploadService,
        RapportWordService $rapportWordService
    ) {
        $this->excelDataService = $excelDataService;
        $this->imageUploadService = $imageUploadService;
        $this->rapportWordService = $rapportWordService;
    }

    public function index()
    {
        return view('arrondissement.index');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xls,xlsx',
            'cartographie_zone' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'cartographie_points' => 'required|image|mimes:jpg,jpeg,png|max:10240',

            'niveau_champ_2g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'niveau_champ_3g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'niveau_champ_4g' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'niveau_champ_4g_800' => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ], [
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

            'niveau_champ_2g.image' => 'Le niveau de champ 2G doit être une image.',
            'niveau_champ_2g.mimes' => 'Le niveau de champ 2G doit être au format JPG, JPEG ou PNG.',
            'niveau_champ_2g.max' => 'Le niveau de champ 2G ne doit pas dépasser 10 Mo.',
            'niveau_champ_2g.required' => "L'image du niveau de champ 2G est obligatoire.",

            'niveau_champ_3g.image' => 'Le niveau de champ 3G doit être une image.',
            'niveau_champ_3g.mimes' => 'Le niveau de champ 3G doit être au format JPG, JPEG ou PNG.',
            'niveau_champ_3g.max' => 'Le niveau de champ 3G ne doit pas dépasser 10 Mo.',
            'niveau_champ_3g.required' => "L'image du niveau de champ 3G est obligatoire.",

            'niveau_champ_4g.image' => 'Le niveau de champ 4G doit être une image.',
            'niveau_champ_4g.mimes' => 'Le niveau de champ 4G doit être au format JPG, JPEG ou PNG.',
            'niveau_champ_4g.max' => 'Le niveau de champ 4G ne doit pas dépasser 10 Mo.',
            'niveau_champ_4g.required' => "L'image du niveau de champ 4G est obligatoire.",

            'niveau_champ_4g_800.image' => 'Le niveau de champ 4G (800 MHz) doit être une image.',
            'niveau_champ_4g_800.mimes' => 'Le niveau de champ 4G (800 MHz) doit être au format JPG, JPEG ou PNG.',
            'niveau_champ_4g_800.max' => 'Le niveau de champ 4G (800 MHz) ne doit pas dépasser 10 Mo.',
            'niveau_champ_4g_800.required' => "L'image du niveau de champ 4G (800 MHz) est obligatoire.",
        ]);

        DB::beginTransaction();
        try {

            $imagePaths = $this->imageUploadService->uploadImages($request);
            $extractedData = $this->excelDataService->loadAndExtractData($request->file('excel_file')->getPathname());
          
        
            if (!empty($extractedData['general']['errors'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Des erreurs ont été détectées dans le fichier Excel.',
                    'errors' => $extractedData['general']['errors'],
                ], 422);
            }
            $phpWord = new PhpWord();
            $this->rapportWordService->generateDocument($phpWord, $extractedData['general'], $imagePaths, $extractedData);

            // Génération du nom du fichier 
            $client = strtoupper($extractedData['general']['data']['CLIENT']);
            $arr = strtoupper($extractedData['general']['data']['ARRONDISSEMENT']);
            $comm = strtoupper($extractedData['general']['data']['COMMUNE']);
            $dep = strtoupper($extractedData['general']['data']['DEPARTEMENT']);
            $clean = fn($string) => preg_replace('/[\/\\\:\*\?"<>\|]/', '', $string);
            $fileName = "RAPPORT {$clean($client)} {$clean($arr)} {$clean($comm)} {$clean($dep)}.docx";
            $filePath = storage_path("app/public/$fileName");

            $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($filePath);

            DB::commit();

            $downloadUrl = asset('storage/' . rawurlencode($fileName));

            return response()->json([
                'download_url' => $downloadUrl,
                'file_name' => $fileName,
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la génération du rapport', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(), 
            ]);

            return response()->json([
                'message' => 'Une erreur est survenue lors de la génération du rapport.',
            ], 500);
        }
    }
}
