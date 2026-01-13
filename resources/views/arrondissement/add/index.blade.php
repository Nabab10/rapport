<div class="modal fade" id="modalAddArrondissement" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <h2 class="fw-bold">Ajouter un arrondissement</h2>
                <div class="btn btn-icon btn-sm btn-active-light-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"></i>
                </div>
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
                                data-control="select2" 
                                data-placeholder="Sélectionnez un département" 
                                required>
                            <option value=""></option>
                            @foreach($departements as $departement)
                                <option value="{{ $departement->id }}" 
                                    {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('departement_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Commune -->
                    <div class="mb-5">
                        <label class="required fs-6 fw-semibold mb-2">Commune</label>
                        <input id="communeInput" name="commune" 
                               class="form-control form-control-solid @error('commune') is-invalid @enderror" 
                               placeholder="Commune..." 
                               value="{{ old('commune') }}" required>
                        @error('commune')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Arrondissement -->
                    <div class="mb-5">
                        <label class="required fs-6 fw-semibold mb-2">Nom de l'arrondissement</label>
                        <input list="arrondissementsList" id="arrondissementInput" name="arrondissement" 
                               class="form-control form-control-solid @error('arrondissement') is-invalid @enderror" 
                               placeholder="Arrondissement..." 
                               value="{{ old('arrondissement') }}" required>
                        @error('arrondissement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="text-center pt-10">
                        <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // 🔹 Select2 pour le département
    $('#departementSelect').select2({
        minimumResultsForSearch: Infinity,
        placeholder: "Sélectionnez un département",
    });

    // 🔹 Ouvrir le modal si erreurs de validation ou doublon
    @if(session('showAddModal') || $errors->any())
        var modalEl = document.getElementById('modalAddArrondissement');
        var modal = new bootstrap.Modal(modalEl);
        modal.show();
    @endif

    // 🔹 SweetAlert pour succès
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Succès',
            text: "{{ session('success') }}",
            confirmButtonText: 'OK'
        });
    @endif

    // 🔹 SweetAlert pour alert (ex. doublon)
    @if(session('alert'))
        Swal.fire({
            icon: "{{ session('alert.type') }}",
            title: "{{ session('alert.type') === 'success' ? 'Succès' : 'Erreur' }}",
            text: "{{ session('alert.message') }}",
            confirmButtonText: 'OK'
        });
    @endif

});
</script>
@endpush
