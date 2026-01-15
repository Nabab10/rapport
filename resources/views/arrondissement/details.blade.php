@extends('layouts.index')

@section('title', 'Arrondissement')

@section('toolbar')
<div class="flex-grow-1 flex-shrink-0 me-5">
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">
            Liste des rapports
            <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        </h1>
    </div>
</div>

<div class="d-flex align-items-center gap-2 gap-lg-3">
    <a href="#" class="btn btn-sm btn-primary">
        <span class="svg-icon svg-icon-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z" fill="black" />
                <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
            </svg>
        </span>
        Générer un rapport
    </a>
</div>
@endsection

@section('content')
<div class="card px-3">
    <div class="card-body py-4 px-3">

        <!-- Table -->
        <div id="users-datapart" class="table-responsive px-5"> <!-- px-3 ajoute un espace gauche/droite -->
            <table class="table align-middle table-row-dashed table-hover fs-6 gy-5">
                <thead>
                    <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                        <th>Nom</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-600">
                    <tr>
                        <td>Le fichier...</td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light dropdown-toggle" type="button">
                                    Télecharger
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
