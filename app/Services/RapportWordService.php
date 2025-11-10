<?php

namespace App\Services;

use PhpOffice\PhpWord\PhpWord;

class RapportWordService
{
    protected $pageGarde;
    protected $pagePlan;
    protected $pageContexte;
    protected $pageMateriel;
    protected $pageMethodologie;
    protected $pageDescription;
    protected $pageIndicateurs;
    protected $pageCouverture;
    protected $pageVoixSms;
    protected $pageData;
    protected $pageKpis;
    protected $pageRecommandations;
    protected $pageConclusion;

    public function __construct(
        PageGardeService $pageGarde,
        PagePlanService $pagePlan,
        PageContexteService $pageContexte,
        PageMaterielService $pageMateriel,
        PageMethodologieService $pageMethodologie,
        PageDescriptionService $pageDescription,
        PageIndicateursService $pageIndicateurs,
        PageCouvertureService $pageCouverture,
        PageVoixSmsService $pageVoixSms,
        PageDataService $pageData,
        PageKpisService $pageKpis,
        PageRecommandationsService $pageRecommandations,
        PageConclusionService $pageConclusion
    ) {
        $this->pageGarde = $pageGarde;
        $this->pagePlan = $pagePlan;
        $this->pageContexte = $pageContexte;
        $this->pageMateriel = $pageMateriel;
        $this->pageMethodologie = $pageMethodologie;
        $this->pageDescription = $pageDescription;
        $this->pageIndicateurs = $pageIndicateurs;
        $this->pageCouverture = $pageCouverture;
        $this->pageVoixSms = $pageVoixSms;
        $this->pageData = $pageData;
        $this->pageKpis = $pageKpis;
        $this->pageRecommandations = $pageRecommandations;
        $this->pageConclusion = $pageConclusion;
    }

    /**
     * Génère le document Word complet - ORCHESTRATEUR
     */
    public function generateDocument(PhpWord $phpWord, array $data, array $imagePaths, array $extractedData): void
    {

        $this->pageGarde->pageGarde($phpWord, $data);
        $this->pagePlan->pagePlan($phpWord);
        $this->pageContexte->pageContexte($phpWord, $data);
        $this->pageMateriel->pageMateriel($phpWord);
        $this->pageMethodologie->pageMethodologie($phpWord, $data);
        $this->pageDescription->pageDescriptionMilieu($phpWord, $data, $imagePaths);
        $this->pageIndicateurs->pageIndicateursPerformance($phpWord, $data);
        $this->pageCouverture->pageResultatsCouverture($phpWord, $imagePaths, $extractedData['couverture']);
        $this->pageVoixSms->pageResultatsServicesVoixSms($phpWord, $extractedData['voix'], $extractedData['sms'], $data, $imagePaths);
        $this->pageData->pageResultatsServiceData($phpWord, $extractedData['data3G'], $extractedData['ftp3G'], $extractedData['data4G'], $extractedData['ftp4G'], $imagePaths, $data);
        $this->pageKpis->pageRecapKpis(
            $phpWord,
            $data,
            $extractedData['couverture'],
            $extractedData['voix'],
            $extractedData['sms'],
            $extractedData['data3G'],
            $extractedData['ftp3G'],
            $extractedData['data4G'],
            $extractedData['ftp4G']
        );
        $this->pageRecommandations->pageRecommandations(
            $phpWord, 
            $extractedData['recommandations'],
            $extractedData['couverture'],
            $extractedData['voix'],
            $extractedData['sms'],
            $extractedData['data3G'],
            $extractedData['ftp3G'],
            $extractedData['data4G'],
            $extractedData['ftp4G'],
            $data
        );
        $this->pageConclusion->pageConclusion($phpWord, $extractedData['conclusion']);
    }
}
