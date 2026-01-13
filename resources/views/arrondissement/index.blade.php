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

    @if($arrondissements->total() > 0)
        <form class="d-flex align-items-center position-relative my-1 me-3">
            <span class="position-absolute ms-3">
                <i class="ki-outline ki-magnifier fs-3"></i>
            </span>
            <input type="text" id="arrondissementSearch" name="search" class="form-control form-control-solid ps-5 w-250px"
                placeholder="Recherche ..." value="">
        </form>
    @endif


    <!--begin::Actions-->
    <div class="d-flex align-items-center gap-2 gap-lg-3">
        <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddArrondissement">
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
@endsection

@section('content')
    <div id="kt_content_container" class="container-xxl">
        @include('arrondissement.datapart.index')
    </div>
    @include('arrondissement.add.index')

    @if ($arrondissements->hasPages())
        <div class="d-flex justify-content-end mt-5">
            {{ $arrondissements->links('pagination.custom') }}
        </div>
    @endif
@endsection

@push('scripts')
    @include('arrondissement.add.script')
    @include('arrondissement.search.js')
@endpush