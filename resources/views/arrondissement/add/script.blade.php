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
        if (modalEl) {
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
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