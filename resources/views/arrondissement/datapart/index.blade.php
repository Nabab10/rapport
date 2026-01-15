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
                                <button type="button" class="btn btn-sm btn-icon btn-light" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots fs-4"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionMenu">
                                    <li>
                                        <a href="{{ route('arrondissement.details', $arrondissement->id) }}" class="dropdown-item">
                                            <i class="bi bi-eye me-2"></i> Details
                                        </a>
                                    </li>



                                    </li>
                                </ul>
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
                        </div>
                    </div>
                </div>
            @endforelse
        </div>