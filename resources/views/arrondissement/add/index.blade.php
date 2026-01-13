<div class="modal fade" id="modalAddArrondissement" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <h2 class="fw-bold">Ajouter un arrondissement</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <!-- Body -->
            <div class="modal-body py-10 px-lg-17">

                <form action="{{ route('arrondissements.store') }}" method="POST">
                    @csrf

                    <!-- Département -->
                    <div class="mb-5">
                        <label class="required fs-6 fw-semibold mb-2">Département</label>
                        <select id="departementSelect" name="departement_id"
                            class="form-select form-control-solid form-select-lg @error('departement_id') is-invalid @enderror"
                            data-control="select2" data-placeholder="Sélectionnez un département" >
                            <option value=""></option>
                            @foreach($departements as $departement)
                                <option value="{{ $departement->id }}" {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Commune -->
                    <div class="mb-5">
                        <label class="required fs-6 fw-semibold mb-2">Commune</label>
                        <input id="communeInput" name="commune"
                            class="form-control form-control-solid @error('commune') is-invalid @enderror"
                            placeholder="Commune..." value="{{ old('commune') }}" >
                    </div>

                    <!-- Arrondissement -->
                    <div class="mb-5">
                        <label class="required fs-6 fw-semibold mb-2">Arrondissement</label>
                        <input list="arrondissementsList" id="arrondissementInput" name="arrondissement"
                            class="form-control form-control-solid @error('arrondissement') is-invalid @enderror"
                            placeholder="Arrondissement..." value="{{ old('arrondissement') }}" >
                    </div>

                    <!-- Actions -->
                    <div class="text-center pt-10">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>