<div id="kt_accordion_infos_generales_body" class="accordion-collapse collapse show"
aria-labelledby="kt_accordion_infos_generales_header"
data-bs-parent="#kt_accordion_sections">
<div class="accordion-body">
    <p class="text-gray-600 mb-7">Saisissez les informations générales de la campagne</p>

    
    <form id="form_general" action="{{ route('general.store') }}" method="POST">
        @csrf
        <input type="hidden" name="arrondissement_id" value="{{ $arrondissement->id ?? '' }}">
        <input type="hidden" name="commune" value="{{ $arrondissement->commune->nom ?? '' }}">
        <input type="hidden" name="departement" value="{{ $arrondissement->commune->departement->nom ?? '' }}">
        
        <div class="row g-5">
            <!--begin::Arrondissement (lecture seule)-->
            <div class="col-md-6">
                <div class="fv-row mb-5">
                    <label class="form-label fw-bold required">Arrondissement</label>
                    <input type="text" 
                        class="form-control form-control-solid" 
                        value="{{ $arrondissement->nom ?? '' }}"
                        readonly />
                </div>
            </div>
            <!--end::Arrondissement-->

            <!--begin::Commune (lecture seule)-->
            <div class="col-md-6">
                <div class="fv-row mb-5">
                    <label class="form-label fw-bold required">Commune</label>
                    <input type="text" 
                        class="form-control form-control-solid"
                        value="{{ $arrondissement->commune->nom ?? '' }}"
                        readonly />
                </div>
            </div>
            <!--end::Commune-->

            <!--begin::Département (lecture seule)-->
            <div class="col-md-6">
                <div class="fv-row mb-5">
                    <label class="form-label fw-bold required">Département</label>
                    <input type="text"
                        class="form-control form-control-solid"
                        value="{{ $arrondissement->commune->departement->nom ?? '' }}"
                        readonly />
                </div>
            </div>
            <!--end::Département-->

            <!--begin::Client-->
            <div class="col-md-6">
                <div class="fv-row mb-5">
                    <label class="form-label fw-bold required">Client</label>
                    <input type="text" name="client" class="form-control form-control-solid"
                        placeholder="Ex: MOOV AFRICA BENIN (MAB)"
                        value="{{ $general->client ?? '' }}"
                        required />
                </div>
            </div>
            <!--end::Client-->

        <!--begin::Pays-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Pays</label>
                <input type="text" name="pays" class="form-control form-control-solid"
                    value="{{ $general->pays ?? 'BENIN' }}" 
                    required />
            </div>
        </div>
        <!--end::Pays-->

        <!--begin::Type de Zone-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Type de Zone</label>
                <select name="type_zone" class="form-select form-select-solid"
                    data-control="select2" data-placeholder="Sélectionnez un type" required>
                    <option value="">Sélectionnez un type</option>
                    <option value="ZONE 1" {{ ($general->type_zone ?? 'ZONE 3') == 'ZONE 1' ? 'selected' : '' }}>ZONE 1</option>
                    <option value="ZONE 2" {{ ($general->type_zone ?? 'ZONE 3') == 'ZONE 2' ? 'selected' : '' }}>ZONE 2</option>
                    <option value="ZONE 3" {{ ($general->type_zone ?? 'ZONE 3') == 'ZONE 3' ? 'selected' : '' }}>ZONE 3</option>
                </select>
            </div>
        </div>
        <!--end::Type de Zone-->

        <!--begin::Date Début-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Date Début</label>
                <input type="date" name="date_debut" class="form-control form-control-solid"
                    value="{{ $general->date_debut ?? '' }}"
                    required />
            </div>
        </div>
        <!--end::Date Début-->

        <!--begin::Date Fin-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Date Fin</label>
                <input type="date" name="date_fin" class="form-control form-control-solid"
                    value="{{ $general->date_fin ?? '' }}"
                    required />
            </div>
        </div>
        <!--end::Date Fin-->

        <!--begin::Heure Début Matinée-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Heure Début Matinée</label>
                <input type="time" name="heure_debut_matine"
                    class="form-control form-control-solid"
                    value="{{ $general->heure_debut_matine ?? '' }}"
                    required />
            </div>
        </div>
        <!--end::Heure Début Matinée-->

        <!--begin::Heure Fin Matinée-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Heure Fin Matinée</label>
                <input type="time" name="heure_fin_matine"
                    class="form-control form-control-solid"
                    value="{{ $general->heure_fin_matine ?? '' }}"
                    required />
            </div>
        </div>
        <!--end::Heure Fin Matinée-->

        <!--begin::Heure Début Soirée-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Heure Début Soirée</label>
                <input type="time" name="heure_debut_soiree"
                    class="form-control form-control-solid"
                    value="{{ $general->heure_debut_soiree ?? '' }}"
                    required />
            </div>
        </div>
        <!--end::Heure Début Soirée-->

        <!--begin::Heure Fin Soirée-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Heure Fin Soirée</label>
                <input type="time" name="heure_fin_soiree"
                    class="form-control form-control-solid"
                    value="{{ $general->heure_fin_soiree ?? '' }}"
                    required />
            </div>
        </div>
        <!--end::Heure Fin Soirée-->

        <!--begin::Objet de la Campagne-->
        <div class="col-12">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Objet de la Campagne</label>
                <textarea name="objet_campagne" class="form-control form-control-solid"
                    rows="3"
                    required>{{ $general->objet_campagne ?? '' }}</textarea>
            </div>
        </div>
        <!--end::Objet de la Campagne-->

        <!--begin::Opérateur Concerné-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Opérateur Concerné</label>
                <input type="text" name="operateur_concerne"
                    class="form-control form-control-solid"
                    placeholder="Ex: MOOV AFRICA BENIN (MAB)"
                    value="{{ $general->operateur_concerne ?? '' }}"
                    required />
            </div>
        </div>
        <!--end::Opérateur Concerné-->

        <!--begin::Date des Mesures-->
        <div class="col-md-6">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Date des Mesures</label>
                <input type="date" name="date_mesures"
                    class="form-control form-control-solid"
                    value="{{ $general->date_mesures ?? '' }}"
                    required />
            </div>
        </div>
        <!--end::Date des Mesures-->

        <!--begin::Tranche Horaire des Mesures-->
        <div class="col-12">
            <div class="fv-row mb-5">
                <label class="form-label fw-bold required">Tranche Horaire des
                    Mesures</label>
                <textarea name="tranche_horaire_mesures"
                    class="form-control form-control-solid" rows="2"
                    required>{{ $general->tranche_horaire_mesures ?? '' }}</textarea>
            </div>
        </div>
    </div>

        <!--begin::Actions pour Informations Générales-->
        <div class="d-flex justify-content-end mt-5">
            <button type="button" class="btn btn-success" id="btn_submit_general">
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
    </form>
</div>
</div>
@push('scripts')
    @include('arrondissement.general.js')
@endpush