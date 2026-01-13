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
            <div class="d-flex align-items-center position-relative my-1">
                <span class="svg-icon svg-icon-1 position-absolute ms-4">
                    <i class="bi bi-search fs-4"></i>
                </span>
                <input type="text"
                    class="form-control form-control-solid w-250px ps-14"
                    placeholder="Search Reports" />
            </div>

            <!-- Actions -->
            <div class="d-flex gap-3">
                <button class="btn btn-light-primary">
                    <i class="bi bi-funnel"></i> Filter
                </button>

                <button class="btn btn-light-primary">
                    <i class="bi bi-box-arrow-up"></i> Export
                </button>

                <a href="{{ route('arrondissement.create-rapport', $arrondissement->id) }}" class="btn btn-primary">
                    Générer un rapport
                </a>
            </div>
        </div>

     
        <div class="table-responsive px-5">
            <table class="table align-middle table-row-dashed fs-6 gy-5">
                <thead>
                    <tr class="text-gray-400 fw-bold fs-7 text-uppercase">
                        <th>Nom Original</th>
                        <th>Nom du rapport</th>
                        <th>Date de création</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody class="fw-semibold text-gray-700">
                    @forelse ($arrondissement->rapports as $rapport)
                        <tr>
                            </td>

                            <td>
                                <span class="text-dark fw-bold">
                                    {{ $rapport->original_name }}
                                </span>
                            </td>

                            <td>
                                <span class="text-dark fw-bold">
                                    {{ $rapport->file_word }}
                                </span>
                            </td>

                            <td>
                                {{ $rapport->created_at->format('d M Y, H:i') }}
                            </td>

                            <td class="text-end">
                                <a href="#" class="btn btn-light btn-sm" data-bs-toggle="dropdown">
                                    Actions
                                    <i class="bi bi-chevron-down ms-1"></i>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end">
                                    <a href="{{ $rapport->download_url_word }}"
                                        class="dropdown-item"
                                        target="_blank">
                                        Télécharger
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                Aucun rapport disponible
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
