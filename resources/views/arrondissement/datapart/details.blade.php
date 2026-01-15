@extends('layouts.index')

@section('title', 'Rapports de l’arrondissement')

@section('toolbar')
<div class="flex-grow-1 flex-shrink-0 me-5">
    <div data-kt-swapper="true"
         data-kt-swapper-mode="prepend"
         data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
         class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <h1 class="d-flex align-items-center text-dark fw-bolder my-1 fs-3">
            Liste des rapports
            <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
        </h1>
    </div>
</div>
@endsection


@section('content')
<div class="card">
    <div class="card-body py-4">

        <div class="d-flex flex-stack mb-5 px-5">
            <!-- Search -->
            <!-- Search -->
<div class="d-flex align-items-center position-relative my-1">
    <span class="svg-icon svg-icon-1 position-absolute ms-4">
        <i class="bi bi-search fs-4"></i>
    </span>
    <input type="text"
           id="searchReports"
           class="form-control form-control-solid w-250px ps-14"
           placeholder="Rechercher un rapport..." />
</div>


            <!-- Actions -->
            <div class="d-flex gap-3">
                <!-- Filter -->
                <button class="btn btn-light-primary"
                        data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                    <i class="bi bi-funnel"></i> Filter
                </button>

                <div class="menu menu-sub menu-sub-dropdown w-300px" data-kt-menu="true">
                    <form method="GET" class="px-7 py-5">
                        <div class="mb-5">
                            <label class="form-label fw-semibold">Date :</label>
                            <input type="date"
                                id="filterDate"
                                name="date"
                                value="{{ request('date') }}"
                                class="form-control form-control-solid">

                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ url()->current() }}" class="btn btn-light me-3">
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Appliquer
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Export -->
               
                <button class="btn btn-light-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#export_fermes">
                    <i class="bi bi-box-arrow-up"></i> Export
                </button>

                <!-- Générer -->
                <a href="{{ route('arrondissement.create-rapport', $arrondissement->id) }}"
                   class="btn btn-primary">
                    Générer un rapport
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive px-5">
    <div id="rapportsTable">
    @include('arrondissement.datapart.partials.rapports_table')
</div>

</div>

    </div>
</div>
@endsection


{{-- ================= MODAL EXPORT ================= --}}
@push('modals')

<div class="modal fade" id="export_fermes" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content">

            <div class="modal-header">
                <h2 class="fw-bold">Exporter les rapports</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body mx-5 my-7">
                <form method="POST" action="{{ route('arrondissement.rapports.export', $arrondissement->id) }}">
                    @csrf
                    <input type="hidden" name="search" id="exportSearch" value="">
                    <input type="hidden" name="date" id="exportDate" value="">
                    <div class="mb-10">
                        <label class="fw-semibold mb-2">Format</label>
                        <select name="format" class="form-select form-select-solid" required>
                            <option value="">Choisir un format</option>
                            <option value="excel">Excel</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Exporter</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

@endpush
@push('scripts')
    
@include('arrondissement.datapart.script')

@endpush

