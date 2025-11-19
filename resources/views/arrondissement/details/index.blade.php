@extends('layouts.index')

@section('title', 'Delcom Group')
@section('toolbar')
    <!--begin::Page title-->
    <div class="flex-grow-1 flex-shrink-0 me-5">
        <!--begin::Page title-->
        <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
            data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
            class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
            <!--begin::Title-->
            <h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Tableau de bord - Arronddissement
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
        <!--begin::Card-->
        <div class="card">
            <!--begin::Card header-->
            <div class="card-header border-0 pt-6">
                <div class="card-title">
                    <div class="d-flex align-items-center position-relative my-1">

                    </div>
                </div>

            </div>
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body pt-0">
                <form action="{{ route('arrondissement.upload') }}" method="POST" enctype="multipart/form-data"
                    id="kt_form">
                    @csrf
                    <!--begin::Accordion-->
                    <div class="accordion" id="kt_accordion_sections">
                        <!--begin::Section: Informations Générales-->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="kt_accordion_infos_generales_header">
                                <button class="accordion-button fs-4 fw-semibold" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#kt_accordion_infos_generales_body" aria-expanded="true"
                                    aria-controls="kt_accordion_infos_generales_body">
                                    <span class="svg-icon svg-icon-2 me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none">
                                            <path opacity="0.3"
                                                d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                fill="black" />
                                            <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                        </svg>
                                    </span>
                                    Informations Générales
                                    <span class="badge badge-circle badge-success ms-2" id="badge_infos_generales"
                                        style="display: none;">
                                        <span class="svg-icon svg-icon-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M10 20C15 20 20 15 20 10C20 5 15 0 10 0C5 0 0 5 0 10C0 15 5 20 10 20ZM10 18C6 18 2 14 2 10C2 6 6 2 10 2C14 2 18 6 18 10C18 14 14 18 10 18Z"
                                                    fill="black" />
                                                <path d="M7 10L9 12L13 8" stroke="black" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </span>
                                </button>
                            </h2>
                            @include('arrondissement.general.general')
                        </div>
                        <!--end::Section: Informations Générales-->

                        <!--begin::Section: Points Statique-->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="kt_accordion_points_statique_header">
                                <button class="accordion-button collapsed fs-4 fw-semibold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#kt_accordion_points_statique_body"
                                    aria-expanded="false" aria-controls="kt_accordion_points_statique_body">
                                    <span class="svg-icon svg-icon-2 me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none">
                                            <path opacity="0.3"
                                                d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                fill="black" />
                                            <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                        </svg>
                                    </span>
                                    Points Statique
                                    <span class="badge badge-circle badge-success ms-2" id="badge_points_statique"
                                        style="display: none;">
                                        <span class="svg-icon svg-icon-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M10 20C15 20 20 15 20 10C20 5 15 0 10 0C5 0 0 5 0 10C0 15 5 20 10 20ZM10 18C6 18 2 14 2 10C2 6 6 2 10 2C14 2 18 6 18 10C18 14 14 18 10 18Z"
                                                    fill="black" />
                                                <path d="M7 10L9 12L13 8" stroke="black" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </span>
                                </button>
                            </h2>
                            @include('arrondissement.point.points_statique')
                        </div>
                        <!--end::Section: Points Statique-->

                        <!--begin::Section: Cartographie-->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="kt_accordion_cartographie_header">
                                <button class="accordion-button collapsed fs-4 fw-semibold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#kt_accordion_cartographie_body"
                                    aria-expanded="false" aria-controls="kt_accordion_cartographie_body">
                                    <span class="svg-icon svg-icon-2 me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none">
                                            <path opacity="0.3"
                                                d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                fill="black" />
                                            <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                        </svg>
                                    </span>
                                    Cartographie de la zone
                                    <span class="badge badge-circle badge-success ms-2" id="badge_cartographie"
                                        style="display: none;">
                                        <span class="svg-icon svg-icon-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M10 20C15 20 20 15 20 10C20 5 15 0 10 0C5 0 0 5 0 10C0 15 5 20 10 20ZM10 18C6 18 2 14 2 10C2 6 6 2 10 2C14 2 18 6 18 10C18 14 14 18 10 18Z"
                                                    fill="black" />
                                                <path d="M7 10L9 12L13 8" stroke="black" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </span>
                                </button>
                            </h2>
                            @include('arrondissement.catographie.catographie_zone')
                        </div>
                        <!--end::Section: Cartographie-->
                        {{--
                        <!--begin::Section: Niveaux de champ-->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="kt_accordion_niveaux_champ_header">
                                <button class="accordion-button collapsed fs-4 fw-semibold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#kt_accordion_niveaux_champ_body"
                                    aria-expanded="false" aria-controls="kt_accordion_niveaux_champ_body">
                                    <span class="svg-icon svg-icon-2 me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none">
                                            <path opacity="0.3"
                                                d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                fill="black" />
                                            <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                        </svg>
                                    </span>
                                    Niveaux de champ
                                    <span class="badge badge-circle badge-success ms-2" id="badge_niveaux_champ"
                                        style="display: none;">
                                        <span class="svg-icon svg-icon-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M10 20C15 20 20 15 20 10C20 5 15 0 10 0C5 0 0 5 0 10C0 15 5 20 10 20ZM10 18C6 18 2 14 2 10C2 6 6 2 10 2C14 2 18 6 18 10C18 14 14 18 10 18Z"
                                                    fill="black" />
                                                <path d="M7 10L9 12L13 8" stroke="black" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </span>
                                </button>
                            </h2>
                            <div id="kt_accordion_niveaux_champ_body" class="accordion-collapse collapse"
                                aria-labelledby="kt_accordion_niveaux_champ_header" data-bs-parent="#kt_accordion_sections">
                                <div class="accordion-body">
                                    <p class="text-gray-600 mb-7">Téléchargez les images des niveaux de signal</p>

                                    <div class="row g-5">
                                        <!--begin::2G-->
                                        <div class="col-md-6">
                                            <div class="fv-row mb-5">
                                                <label class="form-label fw-bold">Niveau du champ 2G</label>
                                                <div class="group">
                                                    <label
                                                        class="position-relative d-flex flex-column align-items-center justify-content-center w-100 border border-dashed border-gray-300 rounded cursor-pointer bg-light p-10 overflow-hidden"
                                                        style="min-height: 200px;">
                                                        <div
                                                            class="upload-placeholder d-flex flex-column align-items-center justify-content-center transition-opacity">
                                                            <span class="svg-icon svg-icon-3x text-gray-400 mb-5">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none">
                                                                    <path opacity="0.3"
                                                                        d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                                        fill="black" />
                                                                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z"
                                                                        fill="black" />
                                                                </svg>
                                                            </span>
                                                            <span class="text-gray-600 fw-semibold">Cliquez pour
                                                                choisir</span>
                                                            <span class="text-gray-500 fs-7 mt-1">PNG, JPG (MAX.
                                                                10MB)</span>
                                                        </div>
                                                        <img class="image-preview position-absolute top-0 start-0 w-100 h-100 object-cover opacity-0 pointer-events-none transition-opacity"
                                                            style="object-fit: cover;" />
                                                        <div
                                                            class="file-name-display position-absolute bottom-0 start-0 end-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity">
                                                            <span
                                                                class="text-gray-800 fs-7 fw-semibold d-flex align-items-center">
                                                                <span class="svg-icon svg-icon-2 text-success me-2">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none">
                                                                        <path
                                                                            d="M10 20C15 20 20 15 20 10C20 5 15 0 10 0C5 0 0 5 0 10C0 15 5 20 10 20ZM10 18C6 18 2 14 2 10C2 6 6 2 10 2C14 2 18 6 18 10C18 14 14 18 10 18Z"
                                                                            fill="black" />
                                                                        <path d="M7 10L9 12L13 8" stroke="black"
                                                                            stroke-width="2" stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </span>
                                                                <span class="file-name-text"></span>
                                                            </span>
                                                        </div>
                                                        <input type="file" name="niveau_champ_2g"
                                                            accept="image/png, image/jpeg, image/jpg"
                                                            class="file-input d-none" />
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="fv-row">
                                                <textarea name="note_niveau_champ_2g"
                                                    class="form-control form-control-solid" rows="3"
                                                    placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::2G-->


                                        <!--begin::3G-->
                                        <div class="col-md-6">
                                            <div class="fv-row mb-5">
                                                <label class="form-label fw-bold">Niveau du champ 3G</label>
                                                <div class="group">
                                                    <label
                                                        class="position-relative d-flex flex-column align-items-center justify-content-center w-100 border border-dashed border-gray-300 rounded cursor-pointer bg-light p-10 overflow-hidden"
                                                        style="min-height: 200px;">
                                                        <div
                                                            class="upload-placeholder d-flex flex-column align-items-center justify-content-center transition-opacity">
                                                            <span class="svg-icon svg-icon-3x text-gray-400 mb-5">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none">
                                                                    <path opacity="0.3"
                                                                        d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                                        fill="black" />
                                                                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z"
                                                                        fill="black" />
                                                                </svg>
                                                            </span>
                                                            <span class="text-gray-600 fw-semibold">Cliquez pour
                                                                choisir</span>
                                                            <span class="text-gray-500 fs-7 mt-1">PNG, JPG (MAX.
                                                                10MB)</span>
                                                        </div>
                                                        <img class="image-preview position-absolute top-0 start-0 w-100 h-100 object-cover opacity-0 pointer-events-none transition-opacity"
                                                            style="object-fit: cover;" />
                                                        <div
                                                            class="file-name-display position-absolute bottom-0 start-0 end-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity">
                                                            <span
                                                                class="text-gray-800 fs-7 fw-semibold d-flex align-items-center">
                                                                <span class="svg-icon svg-icon-2 text-success me-2">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none">
                                                                        <path
                                                                            d="M10 20C15 20 20 15 20 10C20 5 15 0 10 0C5 0 0 5 0 10C0 15 5 20 10 20ZM10 18C6 18 2 14 2 10C2 6 6 2 10 2C14 2 18 6 18 10C18 14 14 18 10 18Z"
                                                                            fill="black" />
                                                                        <path d="M7 10L9 12L13 8" stroke="black"
                                                                            stroke-width="2" stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </span>
                                                                <span class="file-name-text"></span>
                                                            </span>
                                                        </div>
                                                        <input type="file" name="niveau_champ_3g"
                                                            accept="image/png, image/jpeg, image/jpg"
                                                            class="file-input d-none" />
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="fv-row">
                                                <textarea name="note_niveau_champ_3g"
                                                    class="form-control form-control-solid" rows="3"
                                                    placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::3G-->

                                        <!--begin::4G-->
                                        <div class="col-md-6">
                                            <div class="fv-row mb-5">
                                                <label class="form-label fw-bold">Niveau du champ 4G</label>
                                                <div class="group">
                                                    <label
                                                        class="position-relative d-flex flex-column align-items-center justify-content-center w-100 border border-dashed border-gray-300 rounded cursor-pointer bg-light p-10 overflow-hidden"
                                                        style="min-height: 200px;">
                                                        <div
                                                            class="upload-placeholder d-flex flex-column align-items-center justify-content-center transition-opacity">
                                                            <span class="svg-icon svg-icon-3x text-gray-400 mb-5">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none">
                                                                    <path opacity="0.3"
                                                                        d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                                        fill="black" />
                                                                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z"
                                                                        fill="black" />
                                                                </svg>
                                                            </span>
                                                            <span class="text-gray-600 fw-semibold">Cliquez pour
                                                                choisir</span>
                                                            <span class="text-gray-500 fs-7 mt-1">PNG, JPG (MAX.
                                                                10MB)</span>
                                                        </div>
                                                        <img class="image-preview position-absolute top-0 start-0 w-100 h-100 object-cover opacity-0 pointer-events-none transition-opacity"
                                                            style="object-fit: cover;" />
                                                        <div
                                                            class="file-name-display position-absolute bottom-0 start-0 end-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity">
                                                            <span
                                                                class="text-gray-800 fs-7 fw-semibold d-flex align-items-center">
                                                                <span class="svg-icon svg-icon-2 text-success me-2">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none">
                                                                        <path
                                                                            d="M10 20C15 20 20 15 20 10C20 5 15 0 10 0C5 0 0 5 0 10C0 15 5 20 10 20ZM10 18C6 18 2 14 2 10C2 6 6 2 10 2C14 2 18 6 18 10C18 14 14 18 10 18Z"
                                                                            fill="black" />
                                                                        <path d="M7 10L9 12L13 8" stroke="black"
                                                                            stroke-width="2" stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </span>
                                                                <span class="file-name-text"></span>
                                                            </span>
                                                        </div>
                                                        <input type="file" name="niveau_champ_4g"
                                                            accept="image/png, image/jpeg, image/jpg"
                                                            class="file-input d-none" />
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="fv-row">
                                                <textarea name="note_niveau_champ_4g"
                                                    class="form-control form-control-solid" rows="3"
                                                    placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::4G-->

                                        <!--begin::4G 800MHz-->
                                        <div class="col-md-6">
                                            <div class="fv-row mb-5">
                                                <label class="form-label fw-bold">Niveau du champ 4G (800 MHz)</label>
                                                <div class="group">
                                                    <label
                                                        class="position-relative d-flex flex-column align-items-center justify-content-center w-100 border border-dashed border-gray-300 rounded cursor-pointer bg-light p-10 overflow-hidden"
                                                        style="min-height: 200px;">
                                                        <div
                                                            class="upload-placeholder d-flex flex-column align-items-center justify-content-center transition-opacity">
                                                            <span class="svg-icon svg-icon-3x text-gray-400 mb-5">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none">
                                                                    <path opacity="0.3"
                                                                        d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                                        fill="black" />
                                                                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z"
                                                                        fill="black" />
                                                                </svg>
                                                            </span>
                                                            <span class="text-gray-600 fw-semibold">Cliquez pour
                                                                choisir</span>
                                                            <span class="text-gray-500 fs-7 mt-1">PNG, JPG (MAX.
                                                                10MB)</span>
                                                        </div>
                                                        <img class="image-preview position-absolute top-0 start-0 w-100 h-100 object-cover opacity-0 pointer-events-none transition-opacity"
                                                            style="object-fit: cover;" />
                                                        <div
                                                            class="file-name-display position-absolute bottom-0 start-0 end-0 bg-white bg-opacity-95 px-3 py-2 opacity-0 pointer-events-none transition-opacity">
                                                            <span
                                                                class="text-gray-800 fs-7 fw-semibold d-flex align-items-center">
                                                                <span class="svg-icon svg-icon-2 text-success me-2">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none">
                                                                        <path
                                                                            d="M10 20C15 20 20 15 20 10C20 5 15 0 10 0C5 0 0 5 0 10C0 15 5 20 10 20ZM10 18C6 18 2 14 2 10C2 6 6 2 10 2C14 2 18 6 18 10C18 14 14 18 10 18Z"
                                                                            fill="black" />
                                                                        <path d="M7 10L9 12L13 8" stroke="black"
                                                                            stroke-width="2" stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>
                                                                </span>
                                                                <span class="file-name-text"></span>
                                                            </span>
                                                        </div>
                                                        <input type="file" name="niveau_champ_4g_800"
                                                            accept="image/png, image/jpeg, image/jpg"
                                                            class="file-input d-none" />
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="fv-row">
                                                <textarea name="note_niveau_champ_4g_800"
                                                    class="form-control form-control-solid" rows="3"
                                                    placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::4G 800MHz-->
                                    </div>

                                    <!--begin::Actions pour Niveaux de champ-->
                                    <div class="d-flex justify-content-end mt-5">
                                        <button type="button" class="btn btn-success" id="btn_save_niveaux_champ">
                                            <span class="indicator-label">
                                                <span class="svg-icon svg-icon-2 me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <path opacity="0.3"
                                                            d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                            fill="black" />
                                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                                    </svg>
                                                </span>
                                                Enregistrer cette section
                                            </span>
                                            <span class="indicator-progress d-none">Veuillez patienter...
                                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                            </span>
                                        </button>
                                    </div>
                                    <!--end::Actions pour Niveaux de champ-->
                                </div>
                            </div>
                        </div>
                        <!--end::Section: Niveaux de champ-->

                        <!--begin::Section: Notes pour les tableaux-->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="kt_accordion_notes_tableaux_header">
                                <button class="accordion-button collapsed fs-4 fw-semibold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#kt_accordion_notes_tableaux_body"
                                    aria-expanded="false" aria-controls="kt_accordion_notes_tableaux_body">
                                    <span class="svg-icon svg-icon-2 me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none">
                                            <path opacity="0.3"
                                                d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                fill="black" />
                                            <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                        </svg>
                                    </span>
                                    Notes pour les tableaux de résultats
                                    <span class="badge badge-circle badge-success ms-2" id="badge_notes_tableaux"
                                        style="display: none;">
                                        <span class="svg-icon svg-icon-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M10 20C15 20 20 15 20 10C20 5 15 0 10 0C5 0 0 5 0 10C0 15 5 20 10 20ZM10 18C6 18 2 14 2 10C2 6 6 2 10 2C14 2 18 6 18 10C18 14 14 18 10 18Z"
                                                    fill="black" />
                                                <path d="M7 10L9 12L13 8" stroke="black" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </span>
                                </button>
                            </h2>
                            <div id="kt_accordion_notes_tableaux_body" class="accordion-collapse collapse"
                                aria-labelledby="kt_accordion_notes_tableaux_header"
                                data-bs-parent="#kt_accordion_sections">
                                <div class="accordion-body">
                                    <p class="text-gray-600 mb-7">Ajoutez des notes optionnelles pour chaque tableau de
                                        résultats</p>

                                    <div class="row g-5">
                                        <!--begin::Note pour Tableau Voix-->
                                        <div class="col-md-6">
                                            <div class="fv-row">
                                                <label class="form-label fw-bold">Note pour le tableau des résultats du
                                                    service
                                                    Voix</label>
                                                <textarea name="note_tableau_voix" class="form-control form-control-solid"
                                                    rows="3" placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::Note pour Tableau Voix-->

                                        <!--begin::Note pour Tableau SMS-->
                                        <div class="col-md-6">
                                            <div class="fv-row">
                                                <label class="form-label fw-bold">Note pour le tableau des résultats du
                                                    service
                                                    SMS</label>
                                                <textarea name="note_tableau_sms" class="form-control form-control-solid"
                                                    rows="3" placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::Note pour Tableau SMS-->

                                        <!--begin::Note pour Tableau HTTP WEB 3G-->
                                        <div class="col-md-6">
                                            <div class="fv-row">
                                                <label class="form-label fw-bold">Note pour le tableau des résultats de HTTP
                                                    WEB
                                                    3G</label>
                                                <textarea name="note_tableau_http_web_3g"
                                                    class="form-control form-control-solid" rows="3"
                                                    placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::Note pour Tableau HTTP WEB 3G-->

                                        <!--begin::Note pour Tableau FTP 3G-->
                                        <div class="col-md-6">
                                            <div class="fv-row">
                                                <label class="form-label fw-bold">Note pour le tableau des résultats de FTP
                                                    3G</label>
                                                <textarea name="note_tableau_ftp_3g" class="form-control form-control-solid"
                                                    rows="3" placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::Note pour Tableau FTP 3G-->

                                        <!--begin::Note pour Tableau HTTP WEB 4G-->
                                        <div class="col-md-6">
                                            <div class="fv-row">
                                                <label class="form-label fw-bold">Note pour le tableau des résultats de HTTP
                                                    WEB
                                                    4G</label>
                                                <textarea name="note_tableau_http_web_4g"
                                                    class="form-control form-control-solid" rows="3"
                                                    placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::Note pour Tableau HTTP WEB 4G-->

                                        <!--begin::Note pour Tableau FTP 4G-->
                                        <div class="col-md-6">
                                            <div class="fv-row">
                                                <label class="form-label fw-bold">Note pour le tableau des résultats de FTP
                                                    4G</label>
                                                <textarea name="note_tableau_ftp_4g" class="form-control form-control-solid"
                                                    rows="3" placeholder="Note (optionnel)"></textarea>
                                            </div>
                                        </div>
                                        <!--end::Note pour Tableau FTP 4G-->
                                    </div>

                                    <!--begin::Actions pour Notes pour les tableaux-->
                                    <div class="d-flex justify-content-end mt-5">
                                        <button type="button" class="btn btn-success" id="btn_save_notes_tableaux">
                                            <span class="indicator-label">
                                                <span class="svg-icon svg-icon-2 me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <path opacity="0.3"
                                                            d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM16 13H13V10C13 9.4 12.6 9 12 9C11.4 9 11 9.4 11 10V13H8C7.4 13 7 13.4 7 14C7 14.6 7.4 15 8 15H11V18C11 18.6 11.4 19 12 19C12.6 19 13 18.6 13 18V15H16C16.6 15 17 14.6 17 14C17 13.4 16.6 13 16 13Z"
                                                            fill="black" />
                                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                                    </svg>
                                                </span>
                                                Enregistrer cette section
                                            </span>
                                            <span class="indicator-progress d-none">Veuillez patienter...
                                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                            </span>
                                        </button>
                                    </div>
                                    <!--end::Actions pour Notes pour les tableaux-->
                                </div>
                            </div>
                        </div>
                        <!--end::Section: Notes pour les tableaux--> --}}

                    </div>
                    <!--end::Accordion-->

                    <!--begin::Actions-->
                    <div class="d-flex justify-content-end">
                        <button type="submit" id="submitBtn" class="btn btn-primary">
                            <span id="btnText" class="indicator-label">Générer</span>
                            <span id="btnSpinner" class="indicator-progress d-none">Veuillez patienter...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                    <!--end::Actions-->
                </form>
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Container-->
@endsection

@push('scripts')
    @include('arrondissement.common.js')
    @include('arrondissement.general.js')
    @include('arrondissement.point.js')
    @include('arrondissement.catographie.js')
@endpush