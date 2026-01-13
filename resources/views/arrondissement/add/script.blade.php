<script>
    $(function () {
        $('#departementSelect').select2({
            minimumResultsForSearch: Infinity,
            placeholder: "Sélectionnez un département",
        });

        var $modal = $('#modalAddArrondissement');
        var $form = $modal.find('form');
        var $btn = $form.find('button[type=submit]');
        var originalBtnHtml = $btn.html();

        // Fonction pour réinitialiser le formulaire et le bouton
        function resetForm() {
            $form[0].reset();
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback.dynamic-error').remove();
            $btn.prop('disabled', false).html(originalBtnHtml);
            $('#departementSelect').val(null).trigger('change');
        }

        // Supprimer les anciens événements pour éviter les doublons
        $modal.off('hidden.bs.modal show.bs.modal');
        
        // Réinitialiser quand la modal se ferme
        $modal.on('hidden.bs.modal', function () {
            resetForm();
        });

        // Réinitialiser quand la modal s'ouvre (au cas où)
        $modal.on('show.bs.modal', function () {
            $btn.prop('disabled', false).html(originalBtnHtml);
        });

        @if(session('showAddModal') || $errors->any())
            $modal.modal({ backdrop: 'static', keyboard: false });
            $modal.modal('show');
        @endif

        @if($errors->any() && !request()->ajax())
            Toastify({
                text: "Veuillez remplir tous les champs",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "#ef4444"
            }).showToast();
        @endif

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Succès',
                text: "{{ session('success') }}",
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('alert'))
            Swal.fire({
                icon: "{{ session('alert.type') }}",
                title: "{{ session('alert.type') === 'success' ? 'Succès' : 'Erreur' }}",
                text: "{{ session('alert.message') }}",
                confirmButtonText: 'OK'
            });
        @endif

        // Supprimer les anciens événements pour éviter les doublons
        $form.off('submit');
        
        $form.on('submit', function (e) {
            e.preventDefault();

            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback.dynamic-error').remove();

            $btn.prop('disabled', true).html('Enregistrement...');

            $.ajax({
                url: $form.attr('action'),
                method: $form.attr('method') || 'POST',
                data: $form.serialize(),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                success: function (response) {
                    if (response && response.success) {
                        Toastify({
                            text: response.message || 'Enregistré',
                            duration: 3000,
                            gravity: 'top',
                            position: 'right',
                            backgroundColor: '#16a34a'
                        }).showToast();

                        // Actualiser le datapart au lieu de recharger la page
                        $.ajax({
                            url: "{{ route('arrondissements.datapart') }}",
                            type: 'GET',
                            success: function(html) {
                                $('#kt_content_container').html(html);
                                $modal.modal('hide');
                            },
                            error: function() {
                                console.error('Erreur lors de l\'actualisation du datapart');
                                $modal.modal('hide');
                            }
                        });
                    } else {
                        Toastify({
                            text: (response && response.message) ? response.message : 'Erreur lors de l\'enregistrement',
                            duration: 3000,
                            gravity: 'top',
                            position: 'right',
                            backgroundColor: '#ef4444'
                        }).showToast();
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = xhr.responseJSON.errors;
                        var firstMsg = Object.values(errors)[0][0];
                        Toastify({
                            text: firstMsg || 'Veuillez remplir tous les champs',
                            duration: 4000,
                            gravity: 'top',
                            position: 'right',
                            backgroundColor: '#ef4444'
                        }).showToast();

                        Object.keys(errors).forEach(function (key) {
                            var $field = $form.find('[name="' + key + '"]');
                            if ($field.length) {
                                $field.addClass('is-invalid');
                            }
                        });
                    } else if (xhr.status === 409 && xhr.responseJSON && xhr.responseJSON.message) {
                        Toastify({
                            text: xhr.responseJSON.message,
                            duration: 4000,
                            gravity: 'top',
                            position: 'right',
                            backgroundColor: '#ef4444'
                        }).showToast();
                    } else {
                        Toastify({
                            text: 'Une erreur est survenue',
                            duration: 3000,
                            gravity: 'top',
                            position: 'right',
                            backgroundColor: '#ef4444'
                        }).showToast();
                    }
                },
                complete: function () {
                    $btn.prop('disabled', false).html(originalBtnHtml);
                }
            });
        });
    });
</script>