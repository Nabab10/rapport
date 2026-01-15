<script>
    var currentErrorIndex = 0;
    var currentErrors = [];
    
    $(document).ready(function() {
        @if(isset($general) && $general)
            $('#badge_infos_generales').show();
        @endif
        
        function showError(message) {
            Toastify({
                text: message,
                duration: 4000,
                gravity: 'top',
                position: 'right',
                backgroundColor: '#ef4444',
                close: true
            }).showToast();
        }
        
        function scrollToError($form, index) {
            var $errorFields = $form.find('.is-invalid');
            if ($errorFields.length > index) {
                var $errorField = $errorFields.eq(index);
                $('html, body').animate({
                    scrollTop: $errorField.offset().top - 100
                }, 500);
            }
        }
        
        // Gérer le clic sur le bouton
        $(document).on('click', '#btn_submit_general', function(e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            var $form = $('#form_general');
            if ($form.length === 0) {
                showError('Erreur : formulaire non trouvé');
                return false;
            }
            
            // Si on a des erreurs backend en attente, afficher la suivante
            if (currentErrors.length > 0 && currentErrorIndex < currentErrors.length) {
                showError(currentErrors[currentErrorIndex]);
                scrollToError($form, currentErrorIndex % $form.find('.is-invalid').length);
                currentErrorIndex++;
                if (currentErrorIndex >= currentErrors.length) {
                    currentErrorIndex = 0;
                }
                return false;
            }
            
            // Vérifier la validation HTML5 native sur les champs du formulaire
            var frontendErrors = [];
            var firstInvalidField = null;
            var fieldValues = {};
            
            console.log('=== Vérification des champs ===');
            $form.find('[required]').each(function() {
                var $field = $(this);
                var fieldName = $field.attr('name');
                var fieldValue = $field.val();
                var fieldType = $field.attr('type') || $field.prop('tagName').toLowerCase();
                
                // Pour les textarea, trimmer
                if ($field.is('textarea')) {
                    fieldValue = fieldValue ? fieldValue.trim() : '';
                }
                
                fieldValues[fieldName] = {
                    value: fieldValue,
                    type: fieldType,
                    isEmpty: !fieldValue || fieldValue === ''
                };
                
                console.log('Champ:', fieldName, '| Valeur:', fieldValue, '| Type:', fieldType, '| Vide:', !fieldValue || fieldValue === '');
                
                if (!this.checkValidity()) {
                    var label = $form.find('label[for="' + $field.attr('id') + '"]').text() || 
                               $field.closest('.fv-row').find('label').text() || 
                               fieldName;
                    frontendErrors.push(label.trim() || fieldName);
                    console.log('❌ Champ invalide:', fieldName, '| Valeur:', fieldValue, '| Raison:', this.validationMessage || 'Non valide');
                    if (!firstInvalidField) {
                        firstInvalidField = this;
                    }
                } else {
                    console.log('✓ Champ valide:', fieldName, '| Valeur:', fieldValue);
                }
            });
            
            console.log('=== Résumé ===');
            console.log('Champs remplis:', Object.keys(fieldValues).filter(function(k) { return !fieldValues[k].isEmpty; }).length);
            console.log('Champs vides:', Object.keys(fieldValues).filter(function(k) { return fieldValues[k].isEmpty; }).length);
            console.log('Erreurs détectées:', frontendErrors.length);
            
            // Si erreurs frontend, les afficher une par une
            if (frontendErrors.length > 0) {
                if (currentErrors.length === 0 || JSON.stringify(currentErrors) !== JSON.stringify(frontendErrors)) {
                    currentErrors = frontendErrors;
                    currentErrorIndex = 0;
                }
                
                if (currentErrorIndex < currentErrors.length) {
                    showError('Champ obligatoire : ' + currentErrors[currentErrorIndex]);
                    if (firstInvalidField) {
                        $('html, body').animate({
                            scrollTop: $(firstInvalidField).offset().top - 100
                        }, 500);
                    }
                    currentErrorIndex++;
                    if (currentErrorIndex >= currentErrors.length) {
                        currentErrorIndex = 0;
                    }
                }
                return false;
            }
            
          
            currentErrors = [];
            currentErrorIndex = 0;
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').remove();
            
            // Déclencher le submit
            $form.trigger('submit');
        });
        
        // Gérer le submit du formulaire
        $(document).on('submit', '#form_general', function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            let $form = $(this);
            let $btn = $('#btn_submit_general');
            let $indicatorLabel = $btn.find('.indicator-label');
            let $indicatorProgress = $btn.find('.indicator-progress');

            // Nettoyer anciennes erreurs
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').remove();

            // Afficher le spinner
            $indicatorLabel.addClass('d-none');
            $indicatorProgress.removeClass('d-none');
            $btn.prop('disabled', true);

            $.ajax({
                url: $form.attr('action'),
                method: $form.attr('method'),
                data: $form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                success: function (response) {
                    Toastify({
                        text: response.message || 'Enregistrement réussi',
                        duration: 3000,
                        gravity: 'top',
                        position: 'right',
                        backgroundColor: '#16a34a'
                    }).showToast();

                    $('#badge_infos_generales').show();
                    currentErrors = [];
                    currentErrorIndex = 0;
                },
                error: function (xhr) {
                    console.log('=== Erreur AJAX ===');
                    console.log('Status:', xhr.status);
                    console.log('Response:', xhr.responseJSON);
                    
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        console.log('Erreurs backend (422):', errors);
                        
                        // Logger les valeurs envoyées
                        var formData = $form.serializeArray();
                        console.log('=== Données envoyées ===');
                        formData.forEach(function(item) {
                            console.log(item.name + ':', item.value);
                        });
                        
                        var fieldLabels = {
                            'arrondissement_id': 'Arrondissement',
                            'commune': 'Commune',
                            'departement': 'Département',
                            'client': 'Client',
                            'pays': 'Pays',
                            'type_zone': 'Type de Zone',
                            'date_debut': 'Date Début',
                            'date_fin': 'Date Fin',
                            'heure_debut_matine': 'Heure Début Matinée',
                            'heure_fin_matine': 'Heure Fin Matinée',
                            'heure_debut_soiree': 'Heure Début Soirée',
                            'heure_fin_soiree': 'Heure Fin Soirée',
                            'objet_campagne': 'Objet de la Campagne',
                            'operateur_concerne': 'Opérateur Concerné',
                            'date_mesures': 'Date des Mesures',
                            'tranche_horaire_mesures': 'Tranche Horaire des Mesures'
                        };
                        
                        var backendErrorMessages = [];

                        Object.keys(errors).forEach(function (field) {
                            var fieldLabel = fieldLabels[field] || field;
                            errors[field].forEach(function(message) {
                                backendErrorMessages.push(fieldLabel + ' : ' + message);
                            });
                            
                            let $input = $form.find('[name="' + field + '"]');
                            if ($input.length) {
                                $input.addClass('is-invalid');
                                $input.after(
                                    '<div class="invalid-feedback">' + errors[field][0] + '</div>'
                                );
                            }
                        });
                        
                        // Stocker les erreurs backend pour affichage une par une
                        currentErrors = backendErrorMessages;
                        currentErrorIndex = 0;
                        
                        // Afficher la première erreur
                        if (currentErrors.length > 0) {
                            showError(currentErrors[0]);
                            scrollToError($form, 0);
                            currentErrorIndex = 1;
                        }
                    } else {
                        currentErrors = [];
                        currentErrorIndex = 0;
                        var message = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Une erreur est survenue';
                        showError(message);
                    }
                },
                complete: function () {
                    $indicatorLabel.removeClass('d-none');
                    $indicatorProgress.addClass('d-none');
                    $btn.prop('disabled', false);
                }
            });
        });
    });
</script>
