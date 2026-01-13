@extends('layouts.index')

@section('title', 'Arrondissement')

@section('toolbar')
    <!--begin::Page title-->
    <div class="flex-grow-1 flex-shrink-0 me-5">
        <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
            data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
            class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
            <h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">
                Liste des arrondissements
                <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
            </h1>
        </div>
    </div>

            <form class="d-flex align-items-center position-relative my-1 me-3">
            <span class="position-absolute ms-3">
                <i class="ki-outline ki-magnifier fs-3"></i>
            </span>
            <input
                type="text"
                id="arrondissementSearch"
                name="search"
                class="form-control form-control-solid ps-5 w-250px"
                placeholder="Rechercher par arrondissement, commune ou département"
                value=""
            >
        </form>


    <!--begin::Actions-->
    <div class="d-flex align-items-center gap-2 gap-lg-3">
        <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddArrondissement">
            <span class="svg-icon svg-icon-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path opacity="0.3"
                        d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z"
                        fill="black" />
                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                </svg>
            </span>
            Ajouter un arrondissement
        </a>
    </div>
@endsection

@section('content')
<div id="kt_content_container" class="container-xxl">

    <div class="row g-5 mb-5">

        @forelse ($arrondissements as $arrondissement)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card card-flush h-100">

                    <!-- Header -->
                    <div class="card-header pt-4 pb-2">
                        <div class="card-title">
                            <span class="fs-4 fw-bold text-dark lh-1">
                                {{ $arrondissement->nom }}
                            </span>
                        </div>

                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-light">
                                <i class="bi bi-three-dots fs-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="card-body pt-3">

                        <!-- Département -->
                        <div class="d-flex align-items-center mb-4">
                            <span class="fw-semibold text-gray-700 fs-7 flex-grow-1">
                                Département
                            </span>
                            <span class="fw-bold text-dark fs-7">
                                {{ $arrondissement->commune->departement->nom }}
                            </span>
                        </div>

                        <div class="separator separator-dashed my-3"></div>

                        <!-- Commune -->
                        <div class="d-flex align-items-center mb-4">
                            <span class="fw-semibold text-gray-700 fs-7 flex-grow-1">
                                Commune
                            </span>
                            <span class="fw-bold text-dark fs-7">
                                {{ $arrondissement->commune->nom }}
                            </span>
                        </div>

                        <div class="separator separator-dashed my-3"></div>

                        <!-- Rapport -->
                        <div class="d-flex align-items-center">
                            <span class="fw-semibold text-gray-700 fs-7 flex-grow-1">
                                Nombre de rapports
                            </span>
                            <span class="fw-bold text-primary fs-7">
                                {{ $arrondissement->rapports_count }}
                            </span>

                        </div>

                    </div>
                </div>
            </div>

        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body d-flex flex-center flex-column py-15">
                        <h3 class="text-gray-800 fw-bold mb-2">
                            Aucun arrondissement disponible
                        </h3>
                        <p class="text-gray-500 fs-6 mb-5">
                            Commencez par ajouter votre premier arrondissement
                        </p>

                        <a href="#" class="btn btn-primary"
                           data-bs-toggle="modal"
                           data-bs-target="#modalAddArrondissement">
                            Ajouter un arrondissement
                        </a>
                    </div>
                </div>
            </div>
        @endforelse

    </div>

</div>

{{-- Pagination collée en bas --}}
@if ($arrondissements->hasPages())
    <div class="d-flex justify-content-end mt-5">
        {{ $arrondissements->links('pagination.custom') }}
    </div>
@endif


@include('arrondissement.add.index')
@endsection

@push('scripts')
    @include('arrondissement.add.script')

    <script>
$(document).ready(function() {
    $('#arrondissementSearch').on('keyup', function() {
        let query = $(this).val();

        $.ajax({
            url: "{{ route('arrondissements.search') }}",
            type: "GET",
            data: { query: query },
            success: function(data) {
                let html = '';

                if(data.length > 0) {
                    data.forEach(function(arr) {
                        html += `
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="card card-flush h-100">
                                <div class="card-header pt-4 pb-2">
                                    <div class="card-title">
                                        <span class="fs-4 fw-bold text-dark lh-1">${arr.nom}</span>
                                    </div>
                                    <div class="card-toolbar">
                                        <button type="button" class="btn btn-sm btn-icon btn-light">
                                            <i class="bi bi-three-dots fs-4"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body pt-3">
                                    <div class="d-flex align-items-center mb-4">
                                        <span class="fw-semibold text-gray-700 fs-7 flex-grow-1">Département</span>
                                        <span class="fw-bold text-dark fs-7">${arr.commune.departement.nom}</span>
                                    </div>
                                    <div class="separator separator-dashed my-3"></div>
                                    <div class="d-flex align-items-center mb-4">
                                        <span class="fw-semibold text-gray-700 fs-7 flex-grow-1">Commune</span>
                                        <span class="fw-bold text-dark fs-7">${arr.commune.nom}</span>
                                    </div>
                                    <div class="separator separator-dashed my-3"></div>
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold text-gray-700 fs-7 flex-grow-1">Nombre de rapports</span>
                                        <span class="fw-bold text-primary fs-7">${arr.rapports_count}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        `;
                    });
                } else {
                    html = `
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body d-flex flex-center flex-column py-15">
                                <h3 class="text-gray-800 fw-bold mb-2">Aucun arrondissement trouvé</h3>
                            </div>
                        </div>
                    </div>`;
                }

                $('.row.g-5.mb-5').html(html); 
            }
        });
    });
});
</script>

@endpush


