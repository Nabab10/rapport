@extends('layouts.index')

@section('title', 'Arrondissement')
@section('toolbar')
    <!--begin::Page title-->
    <div class="flex-grow-1 flex-shrink-0 me-5">
        <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
            data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
            class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
            <h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">Liste des arrondissements
                <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
            </h1>
        </div>
    </div>
    <!--begin::Actions-->
    <div class="d-flex align-items-center gap-2 gap-lg-3">
        <a href="#" class="btn btn-sm btn-primary" id="kt_toolbar_primary_button">
            <span class="svg-icon svg-icon-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z"
                        fill="black" />
                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                </svg>
            </span>
            Ajouter un arrondissement
        </a>
    </div>
    <!--end::Actions-->
@endsection
@section('content')
    <div id="kt_content_container" class="container-xxl">
        @if($arrondissements->count() > 0)
            <!--begin::Row-->
            <div class="row g-6 g-xl-9">
                @foreach($arrondissements as $arrondissement)
                    <!--begin::Col-->
                    <div class="col-md-6 col-xxl-4">
                        <!--begin::Card-->
                        <div class="card">
                            <!--begin::Card body-->
                            <div class="card-body d-flex flex-center flex-column pt-12 p-9">
                                <!--begin::Name-->
                                <a href="#" class="fs-4 text-gray-800 text-hover-primary fw-bold mb-3">
                                    {{ $arrondissement->nom }}
                                </a>
                                <!--end::Name-->

                                <!--begin::Commune-->
                                <div class="fw-semibold text-gray-500 mb-2">
                                    <span class="text-gray-700 fw-bold">Commune:</span> {{ $arrondissement->commune }}
                                </div>
                                <!--end::Commune-->

                                <!--begin::Département-->
                                <div class="fw-semibold text-gray-500 mb-6">
                                    <span class="text-gray-700 fw-bold">Département:</span> {{ $arrondissement->departement }}
                                </div>
                                <!--end::Département-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Col-->
                @endforeach
            </div>
            <!--end::Row-->
            <!--begin::Pagination-->
            <div class="mt-5">
                {{ $chauffeurs->links('pagination.custom') }}

            </div>
            <!--end::Pagination-->
        @else
            <!--begin::Empty State-->
            <div class="">
                <div class="card-body d-flex flex-center flex-column pt-20 p-9">
                    <!--begin::Message-->
                    <div class="text-center mb-5">
                        <h3 class="text-gray-800 fw-bold mb-2">Aucun arrondissement disponible</h3>
                        <p class="text-gray-500 fs-6">Commencez par ajouter votre premier arrondissement</p>
                    </div>
                    <!--end::Message-->

                    <!--begin::Action-->
                    <a href="#" class="btn btn-primary" id="kt_toolbar_primary_button_empty">
                        <span class="svg-icon svg-icon-2 me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3"
                                    d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z"
                                    fill="black" />
                                <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                            </svg>
                        </span>
                        Ajouter un arrondissement
                    </a>
                    <!--end::Action-->
                </div>
            </div>
            <!--end::Empty State-->
        @endif
    </div>
@endsection
@push('scripts')

@endpush