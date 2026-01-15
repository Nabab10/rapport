@extends('layouts.index')

@section('title', 'Dashbord')

@section('toolbar')
    <!--begin::Page title-->
    <div class="flex-grow-1 flex-shrink-0 me-5">
        <!--begin::Page title-->
        <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
            data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
            class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
            <!--begin::Title-->
            <h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Tableau de bord
                <!--begin::Separator-->
                <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                <!--end::Separator-->

            </h1>
            <!--end::Title-->
        </div>
        <!--end::Page title-->
    </div>
    <!--end::Page title-->
@endsection

@section('content')
      <!--begin::Container-->
      <div id="kt_content_container" class="container-xxl">
        <!--begin::Row - Première ligne (2 cartes en haut)-->
        <div class="row g-5 g-xl-8 mb-5">
            <div class="col-xl-6">
                <!--begin::Statistics Widget 5 - Arrondissement-->
                <a href="{{ route('arrondissement.index') }}" class="card bg-danger hoverable card-xl-stretch mb-xl-8" style="min-height: 250px;">
                    <!--begin::Body-->
                    <div class="card-body d-flex flex-column justify-content-center">
                        <!--begin::Svg Icon-->
                        <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="white"/>
                                <path d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z" fill="white"/>
                                <path d="M12 9C12.5523 9 13 8.55228 13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8C11 8.55228 11.4477 9 12 9Z" fill="white"/>
                                <path d="M12 17C12.5523 17 13 16.5523 13 16C13 15.4477 12.5523 15 12 15C11.4477 15 11 15.4477 11 16C11 16.5523 11.4477 17 12 17Z" fill="white"/>
                                <path d="M16 12C16.5523 12 17 11.5523 17 11C17 10.4477 16.5523 10 16 10C15.4477 10 15 10.4477 15 11C15 11.5523 15.4477 12 16 12Z" fill="white"/>
                                <path d="M8 12C8.55228 12 9 11.5523 9 11C9 10.4477 8.55228 10 8 10C7.44772 10 7 10.4477 7 11C7 11.5523 7.44772 12 8 12Z" fill="white"/>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <div class="text-white fw-bolder fs-2 mb-2 mt-5">Arrondissement</div>
                        <div class="fw-bold text-white opacity-75">Créer et gérer les rapports d'arrondissement</div>

                        <!-- Nombre total de rapports -->
                        <div class="fw-bolder text-white fs-3 mt-4" style="margin-left: 500px;">
    {{ $totalRapports }}
</div>

                    </div>
                    <!--end::Body-->
                </a>
                <!--end::Statistics Widget 5-->
            </div>
            <div class="col-xl-6">
                <!--begin::Statistics Widget 5 - Commune-->
                <a href="#" class="card bg-primary hoverable card-xl-stretch mb-xl-8" style="min-height: 250px;">
                    <!--begin::Body-->
                    <div class="card-body d-flex flex-column justify-content-center">
                        <!--begin::Svg Icon-->
                        <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="white"/>
                                <path d="M12 8C13.1046 8 14 7.10457 14 6C14 4.89543 13.1046 4 12 4C10.8954 4 10 4.89543 10 6C10 7.10457 10.8954 8 12 8Z" fill="white"/>
                                <path d="M12 14C13.1046 14 14 13.1046 14 12C14 10.8954 13.1046 10 12 10C10.8954 10 10 10.8954 10 12C10 13.1046 10.8954 14 12 14Z" fill="white"/>
                                <path d="M12 20C13.1046 20 14 19.1046 14 18C14 16.8954 13.1046 16 12 16C10.8954 16 10 16.8954 10 18C10 19.1046 10.8954 20 12 20Z" fill="white"/>
                                <path d="M18 12C19.1046 12 20 11.1046 20 10C20 8.89543 19.1046 8 18 8C16.8954 8 16 8.89543 16 10C16 11.1046 16.8954 12 18 12Z" fill="white"/>
                                <path d="M6 12C7.10457 12 8 11.1046 8 10C8 8.89543 7.10457 8 6 8C4.89543 8 4 8.89543 4 10C4 11.1046 4.89543 12 6 12Z" fill="white"/>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <div class="text-white fw-bolder fs-2 mb-2 mt-5">Commune</div>
                        <div class="fw-bold text-white opacity-75">Administration et suivi des communes</div>
                    </div>
                    <!--end::Body-->
                </a>
                <!--end::Statistics Widget 5-->
            </div>
        </div>
        <!--end::Row - Première ligne-->
        
        <!--begin::Row - Deuxième ligne (2 cartes en bas)-->
        <div class="row g-5 g-xl-8">
            <div class="col-xl-6">
                <!--begin::Statistics Widget 5 - Axe routier-->
                <a href="#" class="card bg-warning hoverable card-xl-stretch mb-5 mb-xl-8" style="min-height: 250px;">
                    <!--begin::Body-->
                    <div class="card-body d-flex flex-column justify-content-center">
                        <!--begin::Svg Icon-->
                        <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="white"/>
                                <path d="M8 12L10.5 9.5L12 11L16 7L20 11V16H18V12.5L15.5 10L13.5 12L11.5 10L9.5 12L8 10.5V12Z" fill="white"/>
                                <path d="M8 16H16V18H8V16Z" fill="white"/>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <div class="text-white fw-bolder fs-2 mb-2 mt-5">Axe routier</div>
                        <div class="fw-bold text-white opacity-75">Suivi et analyse des axes routiers</div>
                    </div>
                    <!--end::Body-->
                </a>
                <!--end::Statistics Widget 5-->
            </div>
            <div class="col-xl-6">
                <!--begin::Statistics Widget 5 - Rapport-->
                <a href="{{ route('rapport.index') }}" class="card bg-success hoverable card-xl-stretch mb-5 mb-xl-8" style="min-height: 250px;">
                    <!--begin::Body-->
                    <div class="card-body d-flex flex-column justify-content-center">
                        <!--begin::Svg Icon-->
                        <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z" fill="white"/>
                                <path d="M14 2V8H20L14 2Z" fill="white"/>
                                <path d="M7 10H17C17.6 10 18 10.4 18 11C18 11.6 17.6 12 17 12H7C6.4 12 6 11.6 6 11C6 10.4 6.4 10 7 10Z" fill="white"/>
                                <path d="M7 15H17C17.6 15 18 15.4 18 16C18 16.6 17.6 17 17 17H7C6.4 17 6 16.6 6 16C6 15.4 6.4 15 7 15Z" fill="white"/>
                                <path d="M7 20H12C12.6 20 13 19.6 13 19C13 18.4 12.6 18 12 18H7C6.4 18 6 18.4 6 19C6 19.6 6.4 20 7 20Z" fill="white"/>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <div class="text-white fw-bolder fs-2 mb-2 mt-5">Rapport</div>
                        <div class="fw-bold text-white opacity-75">Consulter et télécharger les rapports générés</div>

                         <!-- Nombre total de rapports -->
                        <div class="fw-bolder text-white fs-3 mt-4" style="margin-left: 500px;">
                            {{ $totalRapports }}
                        </div>
                    </div>
                    <!--end::Body-->
                </a>
                <!--end::Statistics Widget 5-->
            </div>
        </div>
        <!--end::Row - Deuxième ligne-->
    </div>
    <!--end::Container-->
@endsection

